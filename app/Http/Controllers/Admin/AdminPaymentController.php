<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminPaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['user', 'plan'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $payments = $query->paginate(20)->withQueryString();

        return view('admin.payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $payment->load(['user', 'plan', 'confirmedBy']);
        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Confirm payment and activate subscription.
     */
    public function confirm(Request $request, Payment $payment)
    {
        if (!$payment->isPending()) {
            return redirect()->route('admin.payments.index')
                ->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
        }

        $user = $payment->user;
        $plan = $payment->plan;

        DB::transaction(function () use ($request, $payment, $user, $plan) {
            // Deactivate previous subscription
            $user->subscriptions()->where('status', 'active')->update(['status' => 'expired']);

            // Create new active subscription
            $subscription = Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'status' => 'active',
                'started_at' => now(),
                'expires_at' => now()->addMonth(),
                'messages_used' => 0,
                'messages_reset_at' => now(),
            ]);

            // Update payment record
            $payment->update([
                'subscription_id' => $subscription->id,
                'status' => 'confirmed',
                'admin_note' => $request->input('admin_note'),
                'confirmed_at' => now(),
                'confirmed_by' => Auth::guard('admin')->id(),
            ]);
        });

        return redirect()->route('admin.payments.show', $payment)
            ->with('success', "Pembayaran dikonfirmasi! Paket {$plan->name} aktif untuk {$user->name}.");
    }

    /**
     * Reject payment.
     */
    public function reject(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'admin_note' => 'required|string|max:500',
        ]);

        if (!$payment->isPending()) {
            return redirect()->route('admin.payments.index')
                ->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
        }

        $payment->update([
            'status' => 'rejected',
            'admin_note' => $validated['admin_note'],
            'confirmed_at' => now(),
            'confirmed_by' => Auth::guard('admin')->id(),
        ]);

        return redirect()->route('admin.payments.show', $payment)
            ->with('success', 'Pembayaran ditolak.');
    }
}
