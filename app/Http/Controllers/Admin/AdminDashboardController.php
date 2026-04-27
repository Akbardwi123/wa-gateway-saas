<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApiKey;
use App\Models\Device;
use App\Models\Message;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_users' => User::count(),
            'total_devices' => Device::count(),
            'connected_devices' => Device::where('status', 'connected')->count(),
            'messages_today' => Message::whereDate('created_at', today())->count(),
            'messages_total' => Message::count(),
            'messages_sent' => Message::where('status', 'sent')->count(),
            'messages_failed' => Message::where('status', 'failed')->count(),
            'messages_pending' => Message::where('status', 'pending')->count(),
            'active_api_keys' => ApiKey::where('is_active', true)->count(),
        ];

        $recentUsers = User::withCount(['devices', 'messages', 'apiKeys'])
            ->latest()
            ->take(5)
            ->get();

        $recentMessages = Message::with(['user', 'device'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentMessages'));
    }
}
