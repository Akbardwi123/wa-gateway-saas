<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'plan_id',
        'subscription_id',
        'amount',
        'payment_method',
        'proof_image',
        'status',
        'admin_note',
        'confirmed_at',
        'confirmed_by',
        // Xendit fields
        'xendit_invoice_id',
        'xendit_invoice_url',
        'xendit_external_id',
        'xendit_payment_method',
        'xendit_payment_channel',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'confirmed_at' => 'datetime',
            'paid_at' => 'datetime',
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

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'confirmed_by');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isExpired(): bool
    {
        return $this->status === 'expired';
    }

    /**
     * Check if this payment was processed via Xendit.
     */
    public function isXenditPayment(): bool
    {
        return !empty($this->xendit_invoice_id);
    }

    /**
     * Check if payment is completed (either via Xendit or manual).
     */
    public function isCompleted(): bool
    {
        return $this->isPaid() || $this->isConfirmed();
    }

    /**
     * Format amount for display.
     */
    public function formattedAmount(): string
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    /**
     * Get human-readable payment method display.
     */
    public function paymentMethodDisplay(): string
    {
        if ($this->isXenditPayment() && $this->xendit_payment_method) {
            $method = $this->xendit_payment_method;
            $channel = $this->xendit_payment_channel;

            return $channel ? "{$method} ({$channel})" : $method;
        }

        return str_replace('_', ' ', ucwords($this->payment_method ?? 'N/A', '_'));
    }
}
