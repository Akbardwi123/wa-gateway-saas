<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use Illuminate\Console\Command;

class ResetMonthlyMessageUsage extends Command
{
    protected $signature = 'subscriptions:reset-usage';
    protected $description = 'Reset monthly message usage counter for all active subscriptions';

    public function handle(): int
    {
        $count = Subscription::where('status', 'active')
            ->update([
                'messages_used' => 0,
                'messages_reset_at' => now(),
            ]);

        $this->info("Successfully reset message usage for {$count} active subscriptions.");

        return Command::SUCCESS;
    }
}
