<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Device extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'phone_number',
        'status',
        'qr_code',
        'session_data',
        'last_connected_at',
    ];

    protected function casts(): array
    {
        return [
            'session_data' => 'array',
            'last_connected_at' => 'datetime',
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

    public function isConnected(): bool
    {
        return $this->status === 'connected';
    }
}
