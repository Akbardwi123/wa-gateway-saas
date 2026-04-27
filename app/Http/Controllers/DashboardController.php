<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Optimized: single query for message stats
        $messageStats = $user->messages()
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) as sent,
                SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN DATE(created_at) = CURDATE() THEN 1 ELSE 0 END) as today
            ")->first();

        // Optimized: single query for device stats
        $deviceStats = $user->devices()
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status = 'connected' THEN 1 ELSE 0 END) as connected
            ")->first();

        $stats = [
            'total_devices' => $deviceStats->total ?? 0,
            'connected_devices' => $deviceStats->connected ?? 0,
            'messages_today' => $messageStats->today ?? 0,
            'messages_sent' => $messageStats->sent ?? 0,
            'messages_failed' => $messageStats->failed ?? 0,
            'messages_pending' => $messageStats->pending ?? 0,
            'total_api_keys' => $user->apiKeys()->where('is_active', true)->count(),
        ];

        $recentMessages = $user->messages()
            ->with('device')
            ->latest()
            ->take(10)
            ->get();

        $devices = $user->devices()->get();

        return view('dashboard', compact('stats', 'recentMessages', 'devices'));
    }
}
