<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class AdminPlanController extends Controller
{
    public function index()
    {
        $plans = Plan::orderBy('sort_order')->get();
        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.plans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:plans,slug',
            'price' => 'required|integer|min:0',
            'max_devices' => 'required|integer|min:-1',
            'max_messages_per_month' => 'required|integer|min:-1',
            'max_api_keys' => 'required|integer|min:-1',
            'features' => 'nullable|array',
            'features.*' => 'string|max:255',
            'sort_order' => 'required|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Plan::create($validated);

        return redirect()->route('admin.plans.index')
            ->with('success', 'Paket berhasil dibuat.');
    }

    public function edit(Plan $plan)
    {
        return view('admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, Plan $plan)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:plans,slug,' . $plan->id,
            'price' => 'required|integer|min:0',
            'max_devices' => 'required|integer|min:-1',
            'max_messages_per_month' => 'required|integer|min:-1',
            'max_api_keys' => 'required|integer|min:-1',
            'features' => 'nullable|array',
            'features.*' => 'string|max:255',
            'sort_order' => 'required|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $plan->update($validated);

        return redirect()->route('admin.plans.index')
            ->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(Plan $plan)
    {
        if ($plan->subscriptions()->where('status', 'active')->exists()) {
            return redirect()->route('admin.plans.index')
                ->with('error', 'Tidak bisa menghapus paket yang masih memiliki subscriber aktif.');
        }

        $plan->delete();

        return redirect()->route('admin.plans.index')
            ->with('success', 'Paket berhasil dihapus.');
    }
}
