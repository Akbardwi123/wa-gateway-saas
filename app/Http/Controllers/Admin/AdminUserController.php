<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    /**
     * Display a listing of all users with search and pagination.
     */
    public function index(Request $request): View
    {
        $query = User::withCount(['devices', 'messages', 'apiKeys']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Display user details with their devices, messages, and API keys.
     */
    public function show(User $user): View
    {
        $user->loadCount(['devices', 'messages', 'apiKeys']);

        $devices = $user->devices()->latest()->get();

        $recentMessages = $user->messages()
            ->with('device')
            ->latest()
            ->take(20)
            ->get();

        $apiKeys = $user->apiKeys()->latest()->get();

        return view('admin.users.show', compact('user', 'devices', 'recentMessages', 'apiKeys'));
    }

    /**
     * Delete a user and all associated data.
     */
    public function destroy(User $user): RedirectResponse
    {
        $userName = $user->name;

        // Delete all related data (order matters for foreign key constraints)
        $user->messages()->delete();
        $user->apiKeys()->delete();
        $user->devices()->delete();
        $user->payments()->delete();
        $user->subscriptions()->delete();
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "User \"{$userName}\" berhasil dihapus beserta semua datanya.");
    }
}
