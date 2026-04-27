<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ApiKey extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'key_hash',
        'key_prefix',
        'is_active',
        'last_used_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_used_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Generate a new random API key string.
     */
    public static function generateKey(): string
    {
        return 'wag_' . Str::random(48);
    }

    /**
     * Hash a plain API key using SHA-256.
     */
    public static function hashKey(string $plainKey): string
    {
        return hash('sha256', $plainKey);
    }

    /**
     * Extract the display prefix from a plain key (first 8 chars).
     */
    public static function extractPrefix(string $plainKey): string
    {
        return substr($plainKey, 0, 8);
    }

    /**
     * Find an API key by its plain text value (hashes it first, then queries).
     */
    public static function findByKey(string $plainKey): ?self
    {
        return static::where('key_hash', static::hashKey($plainKey))
            ->where('is_active', true)
            ->first();
    }
}
