<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected string $baseUrl;
    protected string $webhookSecret;

    public function __construct()
    {
        $this->baseUrl = config('services.whatsapp.url', 'http://localhost:3001');
        $this->webhookSecret = config('services.whatsapp.webhook_secret', 'wa-gateway-secret');
    }

    /**
     * Start a WhatsApp session for a device
     */
    public function startSession(int $deviceId): array
    {
        return $this->post("/api/session/start/{$deviceId}");
    }

    /**
     * Stop a WhatsApp session
     */
    public function stopSession(int $deviceId): array
    {
        return $this->post("/api/session/stop/{$deviceId}");
    }

    /**
     * Get session status
     */
    public function getStatus(int $deviceId): array
    {
        return $this->get("/api/session/status/{$deviceId}");
    }

    /**
     * Get QR code for a device
     */
    public function getQrCode(int $deviceId): array
    {
        return $this->get("/api/session/qr/{$deviceId}");
    }

    /**
     * Send a WhatsApp message
     */
    public function sendMessage(int $deviceId, string $recipient, string $message, string $type = 'text', ?string $mediaUrl = null): array
    {
        return $this->post('/api/message/send', [
            'deviceId' => $deviceId,
            'recipient' => $recipient,
            'message' => $message,
            'type' => $type,
            'mediaUrl' => $mediaUrl,
        ]);
    }

    /**
     * Get all active sessions
     */
    public function getActiveSessions(): array
    {
        return $this->get('/api/sessions');
    }

    /**
     * Health check
     */
    public function healthCheck(): array
    {
        return $this->get('/health');
    }

    /**
     * Validate webhook secret
     */
    public function validateWebhookSecret(string $secret): bool
    {
        if (empty($this->webhookSecret) || empty($secret)) {
            return false;
        }

        return hash_equals($this->webhookSecret, $secret);
    }

    protected function get(string $path): array
    {
        try {
            $response = Http::timeout(10)
                ->get($this->baseUrl . $path);

            return $response->json() ?? ['success' => false, 'message' => 'Empty response'];
        } catch (\Exception $e) {
            Log::error("WhatsApp Service GET {$path} failed: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'WhatsApp service tidak tersedia. Pastikan service berjalan di ' . $this->baseUrl,
            ];
        }
    }

    protected function post(string $path, array $data = []): array
    {
        try {
            $response = Http::timeout(15)
                ->post($this->baseUrl . $path, $data);

            return $response->json() ?? ['success' => false, 'message' => 'Empty response'];
        } catch (\Exception $e) {
            Log::error("WhatsApp Service POST {$path} failed: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'WhatsApp service tidak tersedia. Pastikan service berjalan di ' . $this->baseUrl,
            ];
        }
    }
}
