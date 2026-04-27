const express = require('express');
const apiRoutes = require('./routes/api');
const WhatsAppManager = require('./services/WhatsAppManager');

const app = express();
const PORT = process.env.PORT || 3001;

// Middleware
app.use(express.json());

// Initialize WhatsApp Manager
const waManager = new WhatsAppManager();

// Make waManager available to routes
app.set('waManager', waManager);

// Routes
app.use('/api', apiRoutes);

// Health check
app.get('/health', (req, res) => {
    res.json({
        status: 'ok',
        service: 'WA Gateway Baileys Service',
        activeSessions: waManager.getActiveSessions().length,
        uptime: process.uptime(),
    });
});

// Start server
app.listen(PORT, async () => {
    console.log('╔══════════════════════════════════════════╗');
    console.log('║   WA Gateway - Baileys Service           ║');
    console.log(`║   Running on port ${PORT}                    ║`);
    console.log('║   Laravel URL: ' + waManager.laravelUrl.padEnd(26) + '║');
    console.log('╚══════════════════════════════════════════╝');

    // Restore existing sessions
    console.log('\n[Startup] Checking for existing sessions...');
    await waManager.restoreSessions();
    console.log('[Startup] Session restoration complete.\n');
});

// Graceful shutdown
process.on('SIGINT', () => {
    console.log('\n[Shutdown] Closing all sessions...');
    for (const [deviceId, sock] of waManager.sessions) {
        try {
            sock.end();
        } catch (e) { /* ignore */ }
    }
    process.exit(0);
});
