const { default: makeWASocket, useMultiFileAuthState, DisconnectReason, delay, makeCacheableSignalKeyStore, fetchLatestWaWebVersion, Browsers } = require('@whiskeysockets/baileys');
const NodeCache = require('node-cache');
const QRCode = require('qrcode');
const pino = require('pino');
const path = require('path');
const fs = require('fs');
const axios = require('axios');

const logger = pino({ level: 'silent' });

class WhatsAppManager {
    constructor() {
        this.sessions = new Map();
        this.qrCodes = new Map();
        this.retryCounts = new Map();
        this.maxRetries = 3;
        this.sessionsDir = path.join(__dirname, '..', 'sessions');
        this.laravelUrl = process.env.LARAVEL_URL || 'http://localhost:8000';
        this.webhookSecret = process.env.WEBHOOK_SECRET || 'wa-gateway-secret';

        // Status codes that should NOT auto-reconnect
        this.noReconnectCodes = [401, 403];

        // --- Bad MAC auto-recovery ---
        // Track consecutive Bad MAC errors per device
        this.badMacCounts = new Map();
        // If a device hits this many Bad MAC errors, auto-cleanup & reconnect
        this.badMacThreshold = 10;
        // Prevent infinite recovery loops
        this.recoveryInProgress = new Set();
        // Flag: console patch is applied once, shared across all sessions
        this._consolePatchApplied = false;

        // Message retry counter cache (helps Baileys retry failed decryptions)
        this.msgRetryCounterCache = new NodeCache({ stdTTL: 600, checkperiod: 60 });

        // Ensure sessions directory exists
        if (!fs.existsSync(this.sessionsDir)) {
            fs.mkdirSync(this.sessionsDir, { recursive: true });
        }
    }

    /**
     * Start a WhatsApp session for a device
     */
    async startSession(deviceId) {
        deviceId = String(deviceId);
        // If session already active, return status
        if (this.sessions.has(deviceId)) {
            const sock = this.sessions.get(deviceId);
            if (sock?.user) {
                return { status: 'connected', phone: sock.user.id.split(':')[0] };
            }
            return { status: 'connecting' };
        }

        // Reset Bad MAC counter on fresh session start
        this.badMacCounts.set(deviceId, 0);

        const sessionPath = path.join(this.sessionsDir, `device_${deviceId}`);
        const { state, saveCreds } = await useMultiFileAuthState(sessionPath);

        // Fetch latest WA Web version to avoid 405 errors
        let version;
        try {
            const result = await fetchLatestWaWebVersion({});
            version = result.version;
            console.log(`[Device ${deviceId}] Using WA Web version: ${version}`);
        } catch (err) {
            console.log(`[Device ${deviceId}] Could not fetch WA version, using default`);
            version = [2, 3000, 1015901307];
        }

        const sock = makeWASocket({
            version,
            auth: {
                creds: state.creds,
                keys: makeCacheableSignalKeyStore(state.keys, logger),
            },
            logger,
            browser: Browsers.ubuntu('Chrome'),
            connectTimeoutMs: 60000,
            defaultQueryTimeoutMs: 0,
            keepAliveIntervalMs: 30000,
            markOnlineOnConnect: false,
            generateHighQualityLinkPreview: false,
            // Message retry cache — Baileys will retry decryption automatically
            msgRetryCounterCache: this.msgRetryCounterCache,
        });

        this.sessions.set(deviceId, sock);

        // Handle connection updates
        sock.ev.on('connection.update', async (update) => {
            const { connection, lastDisconnect, qr } = update;

            if (qr) {
                // Convert QR to base64 data URL
                try {
                    const qrDataUrl = await QRCode.toDataURL(qr, {
                        width: 300,
                        margin: 2,
                        color: { dark: '#000000', light: '#ffffff' }
                    });
                    this.qrCodes.set(deviceId, qrDataUrl);

                    // Notify Laravel about QR code
                    this.notifyLaravel(deviceId, 'scanning', null, qrDataUrl);
                    console.log(`[Device ${deviceId}] QR code generated`);
                } catch (err) {
                    console.error(`[Device ${deviceId}] QR encode error:`, err.message);
                }
            }

            if (connection === 'close') {
                // Skip if auto-recovery is already handling this device
                if (this.recoveryInProgress.has(deviceId)) {
                    console.log(`[Device ${deviceId}] Connection closed (auto-recovery in progress, skipping reconnect).`);
                    this.sessions.delete(deviceId);
                    this.qrCodes.delete(deviceId);
                    return;
                }

                const statusCode = lastDisconnect?.error?.output?.statusCode;
                const retryCount = this.retryCounts.get(deviceId) || 0;

                // Don't reconnect for certain status codes or if max retries reached
                const isNoReconnectCode = this.noReconnectCodes.includes(statusCode) || statusCode === DisconnectReason.loggedOut;
                const isMaxRetries = retryCount >= this.maxRetries;

                console.log(`[Device ${deviceId}] Connection closed. Status: ${statusCode}. Retry: ${retryCount}/${this.maxRetries}`);

                this.sessions.delete(deviceId);
                this.qrCodes.delete(deviceId);

                if (isNoReconnectCode || isMaxRetries) {
                    // Stop trying — clean up
                    console.log(`[Device ${deviceId}] Not reconnecting. ${isNoReconnectCode ? 'Status code ' + statusCode + ' is non-recoverable.' : 'Max retries reached.'}`);
                    this.retryCounts.delete(deviceId);
                    this.deleteSessionFiles(deviceId);
                    this.notifyLaravel(deviceId, 'disconnected');
                } else {
                    // Retry with backoff
                    this.retryCounts.set(deviceId, retryCount + 1);
                    const waitTime = (retryCount + 1) * 5000;
                    console.log(`[Device ${deviceId}] Reconnecting in ${waitTime / 1000}s...`);
                    await delay(waitTime);
                    this.startSession(deviceId);
                }
            }

            if (connection === 'open') {
                const phoneNumber = sock.user?.id?.split(':')[0] || null;
                console.log(`[Device ${deviceId}] Connected! Phone: ${phoneNumber}`);
                this.qrCodes.delete(deviceId);
                this.retryCounts.delete(deviceId); // Reset retry counter on successful connect
                this.badMacCounts.set(deviceId, 0); // Reset Bad MAC counter
                this.recoveryInProgress.delete(deviceId);
                this.notifyLaravel(deviceId, 'connected', phoneNumber);
            }
        });

        // Save credentials on update
        sock.ev.on('creds.update', saveCreds);

        // Handle incoming messages (catch decryption errors gracefully)
        sock.ev.on('messages.upsert', async ({ messages }) => {
            for (const msg of messages) {
                // Skip status broadcast messages
                if (msg.key.remoteJid === 'status@broadcast') continue;

                // If message has messageStubType but no message content,
                // it could be a decryption failure placeholder — just ignore
                if (!msg.message && msg.messageStubType) continue;

                // Successfully decrypted — reset Bad MAC counter
                this.badMacCounts.set(deviceId, 0);
            }
        });

        // Listen for message retry / decryption failure events
        sock.ev.on('messages.update', (updates) => {
            for (const update of updates) {
                // Handle delivery status updates
                if (update.update?.status) {
                    const messageId = update.key.id;
                    const status = this.mapBaileysStatus(update.update.status);
                    
                    if (status) {
                        console.log(`[Device ${deviceId}] Message status update:`, messageId, status);
                        this.notifyLaravelMessageStatus(deviceId, messageId, status);
                    }
                }
            }
        });

        // --- Global error handler for Bad MAC / decryption errors ---
        // Baileys emits these on the process level; we intercept them here
        this._setupBadMacListener(deviceId, sock);

        return { status: 'connecting', message: 'Session starting, waiting for QR code...' };
    }

    /**
     * Monitor for Bad MAC errors, suppress noisy logs, and auto-recover when threshold is reached.
     * Patches console.error and console.log ONCE at the class level to intercept libsignal noise.
     */
    _setupBadMacListener(deviceId, sock) {
        const self = this;

        // --- Patch console.error & console.log once for the entire process ---
        if (!self._consolePatchApplied) {
            self._consolePatchApplied = true;

            const _origError = console.error;
            const _origLog   = console.log;

            const suppressIfBadMac = (args) => {
                const message = args.join(' ');
                if (!message.includes('Bad MAC') && !message.includes('Failed to decrypt')) {
                    return false; // not a Bad MAC message — don't suppress
                }

                // Attribute the error to every currently active device
                for (const [dId] of self.sessions) {
                    const count = (self.badMacCounts.get(dId) || 0) + 1;
                    self.badMacCounts.set(dId, count);

                    // Log a concise summary every 5 errors instead of raw stack traces
                    if (count % 5 === 1) {
                        _origError(`[Device ${dId}] ⚠️ Bad MAC error (${count}/${self.badMacThreshold})`);
                    }

                    // Trigger auto-recovery when threshold is exceeded
                    if (count >= self.badMacThreshold && !self.recoveryInProgress.has(dId)) {
                        self._autoRecoverSession(dId);
                    }
                }
                return true; // suppress the original noisy output
            };

            console.error = function (...args) {
                if (!suppressIfBadMac(args)) _origError.apply(console, args);
            };

            console.log = function (...args) {
                if (!suppressIfBadMac(args)) _origLog.apply(console, args);
            };
        }

        // --- Attach unhandledRejection as a safety-net for promise-based errors ---
        const badMacHandler = (reason) => {
            const msg = String(reason);
            if (msg.includes('Bad MAC') || msg.includes('Failed to decrypt')) {
                const count = (self.badMacCounts.get(deviceId) || 0) + 1;
                self.badMacCounts.set(deviceId, count);

                if (count >= self.badMacThreshold && !self.recoveryInProgress.has(deviceId)) {
                    self._autoRecoverSession(deviceId);
                }
            }
        };

        process.on('unhandledRejection', badMacHandler);

        // Store reference so we can remove this listener on session close
        sock._badMacHandler = badMacHandler;
    }

    /**
     * Auto-recover a session by deleting corrupted session files and reconnecting
     */
    async _autoRecoverSession(deviceId) {
        if (this.recoveryInProgress.has(deviceId)) return;
        this.recoveryInProgress.add(deviceId);

        console.log(`[Device ${deviceId}] 🔄 Auto-recovering: Bad MAC threshold (${this.badMacThreshold}) reached. Cleaning session...`);

        // 1. Close the current socket and clean up its listeners
        const sock = this.sessions.get(deviceId);
        if (sock) {
            if (sock._badMacHandler) {
                process.off('unhandledRejection', sock._badMacHandler);
            }
            try {
                sock.end();
            } catch (e) { /* ignore */ }
            this.sessions.delete(deviceId);
        }

        // 2. Delete corrupted session files
        this.deleteSessionFiles(deviceId);
        this.qrCodes.delete(deviceId);
        this.badMacCounts.set(deviceId, 0);
        this.retryCounts.delete(deviceId);

        // 3. Notify Laravel that device needs re-pairing
        this.notifyLaravel(deviceId, 'disconnected');

        console.log(`[Device ${deviceId}] ✅ Session cleaned. User needs to scan QR code again.`);

        // 4. Restart session (will generate a new QR code)
        await delay(3000);
        try {
            await this.startSession(deviceId);
        } catch (err) {
            console.error(`[Device ${deviceId}] Failed to restart after recovery:`, err.message);
            this.recoveryInProgress.delete(deviceId);
        }
    }

    /**
     * Stop a session
     */
    async stopSession(deviceId) {
        deviceId = String(deviceId);
        const sock = this.sessions.get(deviceId);
        if (sock) {
            // Remove unhandledRejection listener before closing
            if (sock._badMacHandler) {
                process.off('unhandledRejection', sock._badMacHandler);
            }
            try {
                await sock.logout();
            } catch (err) {
                // Force close if logout fails
                sock.end();
            }
            this.sessions.delete(deviceId);
            this.qrCodes.delete(deviceId);
            this.deleteSessionFiles(deviceId);
        }
        this.badMacCounts.delete(deviceId);
        this.recoveryInProgress.delete(deviceId);
        return { status: 'disconnected' };
    }

    /**
     * Get session status
     */
    getStatus(deviceId) {
        deviceId = String(deviceId);
        const sock = this.sessions.get(deviceId);
        if (!sock) {
            // Check if session files exist (persistent session)
            const sessionPath = path.join(this.sessionsDir, `device_${deviceId}`);
            if (fs.existsSync(sessionPath)) {
                return { status: 'disconnected', hasSession: true };
            }
            return { status: 'disconnected', hasSession: false };
        }

        if (sock.user) {
            return {
                status: 'connected',
                phone: sock.user.id.split(':')[0],
            };
        }

        return { status: 'connecting' };
    }

    /**
     * Get QR code for device
     */
    getQrCode(deviceId) {
        deviceId = String(deviceId);
        return this.qrCodes.get(deviceId) || null;
    }

    /**
     * Send a text message
     */
    async sendMessage(deviceId, recipient, message, type = 'text', mediaUrl = null) {
        deviceId = String(deviceId); // Ensure it's a string for Map lookup
        // Wait for device to be connected (handles reconnection gaps)
        let sock = null;
        const maxWait = 15;
        for (let i = 0; i < maxWait; i++) {
            sock = this.sessions.get(deviceId);
            if (sock && sock.user) break;
            sock = null;
            console.log('[Device ' + deviceId + '] Waiting for connection... (' + (i + 1) + '/' + maxWait + 's)');
            await delay(1000);
        }

        if (!sock) {
            throw new Error('Device not connected. Pastikan device sudah scan QR dan status Connected.');
        }

        // Format recipient JID
        const jid = `${recipient}@s.whatsapp.net`;

        let messageContent;

        switch (type) {
            case 'image':
                if (mediaUrl) {
                    messageContent = {
                        image: { url: mediaUrl },
                        caption: message || '',
                    };
                } else {
                    messageContent = { text: message };
                }
                break;

            case 'document':
                if (mediaUrl) {
                    messageContent = {
                        document: { url: mediaUrl },
                        caption: message || '',
                        fileName: path.basename(mediaUrl),
                    };
                } else {
                    messageContent = { text: message };
                }
                break;

            default:
                messageContent = { text: message };
        }

        try {
            const result = await sock.sendMessage(jid, messageContent);
            console.log(`[Device ${deviceId}] Message sent to ${recipient}`);
            return {
                success: true,
                messageId: result.key.id,
                status: 'sent',
            };
        } catch (err) {
            console.error(`[Device ${deviceId}] Send error:`, err.message);
            throw err;
        }
    }

    /**
     * Notify Laravel about status changes
     */
    async notifyLaravel(deviceId, status, phoneNumber = null, qrCode = null) {
        try {
            await axios.post(`${this.laravelUrl}/api/webhook/device-status`, {
                device_id: deviceId,
                status: status,
                phone_number: phoneNumber,
                qr_code: qrCode,
                secret: this.webhookSecret,
            }, {
                timeout: 5000,
                headers: { 'Content-Type': 'application/json' }
            });
        } catch (err) {
            // Don't crash if Laravel is unreachable
            console.error(`[Device ${deviceId}] Failed to notify Laravel:`, err.message);
        }
    }

    /**
     * Map Baileys status number to string
     */
    mapBaileysStatus(statusNumber) {
        // proto.WebMessageInfo.WebMessageInfoStatus
        switch (statusNumber) {
            case 1: return 'pending';
            case 2: return 'sent';          // Server received (single tick)
            case 3: return 'delivered';     // Device received (double tick)
            case 4: return 'read';          // User read (blue tick)
            case 5: return 'played';        // Audio played
            default: return null;
        }
    }

    /**
     * Notify Laravel about message delivery status changes
     */
    async notifyLaravelMessageStatus(deviceId, messageId, status) {
        try {
            await axios.post(`${this.laravelUrl}/api/webhook/message-status`, {
                device_id: deviceId,
                message_id: messageId,
                status: status,
                secret: this.webhookSecret,
            }, {
                timeout: 5000,
                headers: { 'Content-Type': 'application/json' }
            });
        } catch (err) {
            console.error(`[Device ${deviceId}] Failed to notify Laravel message status:`, err.message);
        }
    }

    /**
     * Delete session files
     */
    deleteSessionFiles(deviceId) {
        deviceId = String(deviceId);
        const sessionPath = path.join(this.sessionsDir, `device_${deviceId}`);
        if (fs.existsSync(sessionPath)) {
            fs.rmSync(sessionPath, { recursive: true, force: true });
            console.log(`[Device ${deviceId}] Session files deleted`);
        }
    }

    /**
     * Restore existing sessions on startup
     */
    async restoreSessions() {
        if (!fs.existsSync(this.sessionsDir)) return;

        const dirs = fs.readdirSync(this.sessionsDir).filter(d =>
            d.startsWith('device_') && fs.statSync(path.join(this.sessionsDir, d)).isDirectory()
        );

        for (const dir of dirs) {
            const deviceId = dir.replace('device_', '');
            console.log(`[Startup] Restoring session for device ${deviceId}...`);
            try {
                await this.startSession(deviceId);
                await delay(2000); // Stagger reconnections
            } catch (err) {
                console.error(`[Startup] Failed to restore device ${deviceId}:`, err.message);
            }
        }
    }

    /**
     * Get all active sessions
     */
    getActiveSessions() {
        const sessions = [];
        for (const [deviceId, sock] of this.sessions) {
            sessions.push({
                deviceId,
                status: sock?.user ? 'connected' : 'connecting',
                phone: sock?.user?.id?.split(':')[0] || null,
            });
        }
        return sessions;
    }
}

module.exports = WhatsAppManager;
