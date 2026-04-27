<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ExpireSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'subscriptions:expire';

    /**
     * The console command description.
     */
    protected $description = 'Expire subscriptions that have passed their expiry date';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $count = Subscription::where('status', 'active')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->update(['status' => 'expired']);

        if ($count > 0) {
            Log::info("ExpireSubscriptions: {$count} subscription(s) expired.");
            $this->info("{$count} subscription(s) expired.");
        } else {
            $this->info('No subscriptions to expire.');
        }

        return self::SUCCESS;
    }
}
