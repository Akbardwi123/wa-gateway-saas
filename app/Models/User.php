<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }

    public function apiKeys(): HasMany
    {
        return $this->hasMany(ApiKey::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get the user's active subscription.
     */
    public function activeSubscription(): HasOne
    {
        return $this->hasOne(Subscription::class)->where('status', 'active')->latestOfMany();
    }

    /**
     * Get the active plan for this user (or assign Free plan if none).
     */
    public function activePlan(): Plan
    {
        $subscription = $this->activeSubscription;

        if ($subscription) {
            return $subscription->plan;
        }

        // Auto-assign free plan if user has no subscription
        // Use transaction to prevent duplicate subscriptions from concurrent requests
        return DB::transaction(function () {
            // Re-check inside transaction to avoid race condition
            $existing = $this->subscriptions()
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if ($existing) {
                return $existing->plan;
            }

            $freePlan = Plan::where('slug', 'free')->first();

            if ($freePlan) {
                $this->subscriptions()->create([
                    'plan_id' => $freePlan->id,
                    'status' => 'active',
                    'started_at' => now(),
                    'messages_used' => 0,
                    'messages_reset_at' => now(),
                ]);

                // Reload the relation
                $this->load('activeSubscription');

                return $freePlan;
            }

            // Fallback: return a virtual unlimited plan if no plans exist yet
            $plan = new Plan();
            $plan->name = 'Default';
            $plan->max_devices = -1;
            $plan->max_messages_per_month = -1;
            $plan->max_api_keys = -1;
            return $plan;
        });
    }

    /**
     * Check if user can send another message.
     */
    public function canSendMessage(): bool
    {
        $subscription = $this->activeSubscription;
        if (!$subscription) {
            $this->activePlan(); // Auto-assign free plan
            $subscription = $this->fresh()->activeSubscription;
        }

        return $subscription ? $subscription->canSendMessage() : false;
    }

    /**
     * Check if user can add another device.
     */
    public function canAddDevice(): bool
    {
        $subscription = $this->activeSubscription;
        if (!$subscription) {
            $this->activePlan();
            $subscription = $this->fresh()->activeSubscription;
        }

        return $subscription ? $subscription->canAddDevice($this->devices()->count()) : false;
    }

    /**
     * Check if user can create another API key.
     */
    public function canAddApiKey(): bool
    {
        $subscription = $this->activeSubscription;
        if (!$subscription) {
            $this->activePlan();
            $subscription = $this->fresh()->activeSubscription;
        }

        return $subscription ? $subscription->canAddApiKey($this->apiKeys()->count()) : false;
    }
}
