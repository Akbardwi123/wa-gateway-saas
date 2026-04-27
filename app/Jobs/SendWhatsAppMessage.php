<?php

namespace App\Jobs;

use App\Models\Message;
use App\Services\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendWhatsAppMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 10;

    public function __construct(
        public Message $message
    ) {}

    public function handle(WhatsAppService $waService): void
    {
        // Update status to sending
        $this->message->update(['status' => 'sending']);

        try {
            $result = $waService->sendMessage(
                $this->message->device_id,
                $this->message->recipient,
                $this->message->message_body,
                $this->message->type,
                $this->message->media_url,
            );

            if (!empty($result['success']) && $result['success']) {
                $this->message->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                    'wa_message_id' => $result['messageId'] ?? null,
                ]);

                Log::info("Message {$this->message->id} sent successfully to {$this->message->recipient}");
            } else {
                $errorMsg = $result['message'] ?? 'Unknown error from WhatsApp service';
                $this->message->update([
                    'status' => 'failed',
                    'error_message' => $errorMsg,
                ]);

                Log::warning("Message {$this->message->id} failed: {$errorMsg}");
            }
        } catch (\Exception $e) {
            $this->message->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            Log::error("Message {$this->message->id} exception: " . $e->getMessage());

            // Re-throw so the job can be retried
            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        $this->message->update([
            'status' => 'failed',
            'error_message' => 'Gagal setelah beberapa percobaan: ' . $exception->getMessage(),
        ]);
    }
}
