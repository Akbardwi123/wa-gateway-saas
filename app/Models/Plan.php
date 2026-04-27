<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'price',
        'max_devices',
        'max_messages_per_month',
        'max_api_keys',
        'features',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'max_devices' => 'integer',
            'max_messages_per_month' => 'integer',
            'max_api_keys' => 'integer',
            'features' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function isUnlimitedDevices(): bool
    {
        return $this->max_devices === -1;
    }

    public function isUnlimitedMessages(): bool
    {
        return $this->max_messages_per_month === -1;
    }

    public function isUnlimitedApiKeys(): bool
    {
        return $this->max_api_keys === -1;
    }

    public function isFree(): bool
    {
        return $this->price === 0;
    }

    /**
     * Format price for display (e.g., "Rp 149.000")
     */
    public function formattedPrice(): string
    {
        if ($this->isFree()) {
            return 'Gratis';
        }

        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    /**
     * Format a limit value for display (-1 = "Unlimited")
     */
    public static function formatLimit(int $value): string
    {
        return $value === -1 ? 'Unlimited' : number_format($value);
    }
}
