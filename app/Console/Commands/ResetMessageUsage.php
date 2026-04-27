<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ResetMessageUsage extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'subscriptions:reset-usage';

    /**
     * The console command description.
     */
    protected $description = 'Reset monthly message usage counters for active subscriptions';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $count = Subscription::where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('messages_reset_at')
                    ->orWhere('messages_reset_at', '<', now()->subMonth());
            })
            ->update([
                'messages_used' => 0,
                'messages_reset_at' => now(),
            ]);

        if ($count > 0) {
            Log::info("ResetMessageUsage: {$count} subscription(s) usage reset.");
            $this->info("{$count} subscription(s) usage counters reset.");
        } else {
            $this->info('No subscriptions need usage reset.');
        }

        return self::SUCCESS;
    }
}
