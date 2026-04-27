const express = require('express');
const router = express.Router();

// ─── Session Management ─────────────────────────────────────

/**
 * POST /api/session/start/:deviceId
 * Start a new WhatsApp session (generates QR code)
 */
router.post('/session/start/:deviceId', async (req, res) => {
    try {
        const { deviceId } = req.params;
        const waManager = req.app.get('waManager');
        const result = await waManager.startSession(deviceId);
        res.json({ success: true, ...result });
    } catch (err) {
        console.error('Start session error:', err.message);
        res.status(500).json({ success: false, message: err.message });
    }
});

/**
 * GET /api/session/status/:deviceId
 * Get current session status
 */
router.get('/session/status/:deviceId', (req, res) => {
    const { deviceId } = req.params;
    const waManager = req.app.get('waManager');
    const status = waManager.getStatus(deviceId);
    res.json({ success: true, ...status });
});

/**
 * GET /api/session/qr/:deviceId
 * Get current QR code as base64 data URL
 */
router.get('/session/qr/:deviceId', (req, res) => {
    const { deviceId } = req.params;
    const waManager = req.app.get('waManager');
    const qr = waManager.getQrCode(deviceId);

    if (qr) {
        res.json({ success: true, qr });
    } else {
        res.json({ success: false, message: 'QR code not available. Session may already be connected or not started.' });
    }
});

/**
 * POST /api/session/stop/:deviceId
 * Stop and disconnect a session
 */
router.post('/session/stop/:deviceId', async (req, res) => {
    try {
        const { deviceId } = req.params;
        const waManager = req.app.get('waManager');
        const result = await waManager.stopSession(deviceId);
        res.json({ success: true, ...result });
    } catch (err) {
        console.error('Stop session error:', err.message);
        res.status(500).json({ success: false, message: err.message });
    }
});

// ─── Messaging ─────────────────────────────────────────────

/**
 * POST /api/message/send
 * Send a WhatsApp message
 * Body: { deviceId, recipient, message, type?, mediaUrl? }
 */
router.post('/message/send', async (req, res) => {
    try {
        const { deviceId, recipient, message, type, mediaUrl } = req.body;

        if (!deviceId || !recipient || !message) {
            return res.status(400).json({
                success: false,
                message: 'deviceId, recipient, and message are required',
            });
        }

        const waManager = req.app.get('waManager');
        const result = await waManager.sendMessage(deviceId, recipient, message, type || 'text', mediaUrl);

        res.json({
            success: true,
            ...result,
        });
    } catch (err) {
        console.error('Send message error:', err.message);
        res.status(500).json({
            success: false,
            message: err.message,
            status: 'failed',
        });
    }
});

// ─── Info ─────────────────────────────────────────────────

/**
 * GET /api/sessions
 * List all active sessions
 */
router.get('/sessions', (req, res) => {
    const waManager = req.app.get('waManager');
    const sessions = waManager.getActiveSessions();
    res.json({ success: true, sessions });
});

module.exports = router;
