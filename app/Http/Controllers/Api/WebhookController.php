<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Services\WhatsAppService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function __construct(
        protected WhatsAppService $waService
    ) {}

    /**
     * Handle device status updates from Baileys service
     */
    public function deviceStatus(Request $request): JsonResponse
    {
        // Validate webhook secret
        if (!$this->waService->validateWebhookSecret($request->input('secret', ''))) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $deviceId = $request->input('device_id');
        $status = $request->input('status');
        $phoneNumber = $request->input('phone_number');
        $qrCode = $request->input('qr_code');

        $device = Device::find($deviceId);
        if (!$device) {
            return response()->json(['message' => 'Device not found'], 404);
        }

        $updateData = ['status' => $status];

        if ($phoneNumber) {
            $updateData['phone_number'] = $phoneNumber;
        }

        if ($qrCode) {
            $updateData['qr_code'] = $qrCode;
        }

        if ($status === 'connected') {
            $updateData['qr_code'] = null; // Clear QR after connected
            $updateData['last_connected_at'] = now();
        }

        if ($status === 'disconnected') {
            $updateData['qr_code'] = null;
        }

        $device->update($updateData);

        return response()->json(['message' => 'OK']);
    }

    /**
     * Handle message status updates from Baileys service
     */
    public function messageStatus(Request $request): JsonResponse
    {
        // Validate webhook secret
        if (!$this->waService->validateWebhookSecret($request->input('secret', ''))) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $deviceId = $request->input('device_id');
        $waMessageId = $request->input('message_id');
        $status = $request->input('status');

        $message = \App\Models\Message::where('wa_message_id', $waMessageId)->first();
        if (!$message) {
            // Not all status updates correspond to messages sent via the dashboard.
            // Baileys reports status for ALL messages on the device — silently ignore unknown ones.
            return response()->json(['message' => 'ignored'], 200);
        }
        
        $message->update(['status' => $status]);

        // Broadcast the event (non-blocking — don't crash if Reverb/Pusher is down)
        try {
            \App\Events\MessageStatusUpdated::dispatch(
                $message->id,
                $waMessageId,
                $status,
                $message->user_id
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("Broadcast failed for message {$message->id}: {$e->getMessage()}");
        }

        return response()->json(['message' => 'OK']);
    }
}
