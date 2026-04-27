<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        Plan::updateOrCreate(
            ['slug' => 'free'],
            [
                'name' => 'Free',
                'price' => 0,
                'max_devices' => 1,
                'max_messages_per_month' => 100,
                'max_api_keys' => 1,
                'features' => [
                    '1 Device WhatsApp',
                    '100 pesan / bulan',
                    '1 API Key',
                    'Dashboard dasar',
                    'Status pesan realtime',
                ],
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        Plan::updateOrCreate(
            ['slug' => 'pro'],
            [
                'name' => 'Pro',
                'price' => 149000,
                'max_devices' => 5,
                'max_messages_per_month' => 10000,
                'max_api_keys' => -1,
                'features' => [
                    '5 Device WhatsApp',
                    '10.000 pesan / bulan',
                    'API Key tak terbatas',
                    'Rate limit lebih tinggi',
                    'Priority support',
                    'Webhook status update',
                ],
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        Plan::updateOrCreate(
            ['slug' => 'enterprise'],
            [
                'name' => 'Enterprise',
                'price' => 499000,
                'max_devices' => -1,
                'max_messages_per_month' => -1,
                'max_api_keys' => -1,
                'features' => [
                    'Device WhatsApp tak terbatas',
                    'Pesan tak terbatas',
                    'API Key tak terbatas',
                    'Dedicated support 24/7',
                    'SLA 99.9% uptime',
                    'Kustomisasi fitur',
                ],
                'is_active' => true,
                'sort_order' => 3,
            ]
        );
    }
}
