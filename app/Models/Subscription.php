<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    protected $fillable = [
        'user_id',
        'plan_id',
        'status',
        'started_at',
        'expires_at',
        'messages_used',
        'messages_reset_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'expires_at' => 'datetime',
            'messages_reset_at' => 'datetime',
            'messages_used' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if user can send more messages this month.
     */
    public function canSendMessage(): bool
    {
        if ($this->plan->isUnlimitedMessages()) {
            return true;
        }

        return $this->messages_used < $this->plan->max_messages_per_month;
    }

    /**
     * Check if user can add another device.
     */
    public function canAddDevice(int $currentDeviceCount): bool
    {
        if ($this->plan->isUnlimitedDevices()) {
            return true;
        }

        return $currentDeviceCount < $this->plan->max_devices;
    }

    /**
     * Check if user can create another API key.
     */
    public function canAddApiKey(int $currentApiKeyCount): bool
    {
        if ($this->plan->isUnlimitedApiKeys()) {
            return true;
        }

        return $currentApiKeyCount < $this->plan->max_api_keys;
    }

    /**
     * Increment the monthly message counter.
     */
    public function incrementMessageUsage(): void
    {
        $this->increment('messages_used');
    }

    /**
     * Get remaining messages for this month.
     */
    public function remainingMessages(): int|string
    {
        if ($this->plan->isUnlimitedMessages()) {
            return '∞';
        }

        return max(0, $this->plan->max_messages_per_month - $this->messages_used);
    }

    /**
     * Get usage percentage for progress bar.
     */
    public function messageUsagePercentage(): int
    {
        if ($this->plan->isUnlimitedMessages()) {
            return 0;
        }

        if ($this->plan->max_messages_per_month === 0) {
            return 100;
        }

        return min(100, (int) round(($this->messages_used / $this->plan->max_messages_per_month) * 100));
    }
}
