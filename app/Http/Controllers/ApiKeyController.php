<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiKeyController extends Controller
{
    public function index()
    {
        $apiKeys = Auth::user()->apiKeys()->latest()->get();
        return view('api-keys.index', compact('apiKeys'));
    }

    public function create()
    {
        return view('api-keys.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $user = Auth::user();

        // Check subscription limit
        if (!$user->canAddApiKey()) {
            $plan = $user->activePlan();
            return redirect()->route('api-keys.index')
                ->with('error', "Batas API Key untuk paket {$plan->name} Anda sudah tercapai. Silakan upgrade paket Anda.");
        }

        $plainKey = ApiKey::generateKey();

        $apiKey = $user->apiKeys()->create([
            'name' => $validated['name'],
            'key_hash' => ApiKey::hashKey($plainKey),
            'key_prefix' => ApiKey::extractPrefix($plainKey),
        ]);

        // Flash the plain key so user can copy it (only shown once)
        return redirect()->route('api-keys.index')
            ->with('success', 'API Key berhasil dibuat!')
            ->with('new_key', $plainKey)
            ->with('new_key_name', $apiKey->name);
    }

    public function toggleStatus(ApiKey $apiKey)
    {
        $this->authorize('update', $apiKey);

        $apiKey->update(['is_active' => !$apiKey->is_active]);

        $status = $apiKey->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('api-keys.index')
            ->with('success', "API Key berhasil {$status}.");
    }

    public function destroy(ApiKey $apiKey)
    {
        $this->authorize('delete', $apiKey);
        $apiKey->delete();
        return redirect()->route('api-keys.index')
            ->with('success', 'API Key berhasil dihapus.');
    }
}
