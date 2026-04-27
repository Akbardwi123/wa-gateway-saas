<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SendWhatsAppMessage;
use App\Models\ApiKey;
use App\Models\Device;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SendMessageController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phone' => 'required|string',
            'message' => 'required|string|max:4096',
            'device_id' => 'nullable|integer',
            'type' => 'in:text,image,document',
            'media_url' => 'nullable|url',
        ]);

        /** @var ApiKey $apiKey */
        $apiKey = $request->attributes->get('api_key');
        $user = $apiKey->user;

        // Check subscription limit
        if (!$user->canSendMessage()) {
            return response()->json([
                'success' => false,
                'message' => 'Kuota pesan bulanan Anda sudah habis. Silakan upgrade paket Anda.',
            ], 403);
        }

        // Select device
        if (!empty($validated['device_id'])) {
            $device = $user->devices()
                ->where('id', $validated['device_id'])
                ->where('status', 'connected')
                ->first();
        } else {
            $device = $user->devices()->where('status', 'connected')->first();
        }

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada device yang terhubung. Silakan hubungkan device terlebih dahulu.',
            ], 422);
        }

        // Normalize phone number
        $phone = preg_replace('/[^0-9]/', '', $validated['phone']);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $message = $user->messages()->create([
            'device_id' => $device->id,
            'api_key_id' => $apiKey->id,
            'recipient' => $phone,
            'message_body' => $validated['message'],
            'type' => $validated['type'] ?? 'text',
            'media_url' => $validated['media_url'] ?? null,
            'status' => 'pending',
        ]);

        // Update API key last used
        $apiKey->update(['last_used_at' => now()]);

        // Increment usage counter
        if ($user->activeSubscription) {
            $user->activeSubscription->incrementMessageUsage();
        }

        // Dispatch queue job to send via Baileys
        SendWhatsAppMessage::dispatch($message);

        return response()->json([
            'success' => true,
            'message' => 'Pesan sedang dikirim!',
            'data' => [
                'id' => $message->id,
                'recipient' => $phone,
                'status' => $message->status,
                'device' => $device->name,
            ],
        ]);
    }
}
