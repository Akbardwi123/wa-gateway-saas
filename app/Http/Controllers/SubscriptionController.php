<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Plan;
use App\Services\XenditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SubscriptionController extends Controller
{
    public function __construct(
        protected XenditService $xenditService,
    ) {}

    /**
     * Show user's current subscription and usage.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $plan = $user->activePlan();
        $subscription = $user->activeSubscription;
        $payments = $user->payments()->with('plan')->latest()->take(10)->get();

        // Handle Xendit redirect status
        $paymentStatus = $request->query('payment');

        return view('subscription.index', compact('plan', 'subscription', 'payments', 'paymentStatus'));
    }

    /**
     * Show available plans for upgrade.
     */
    public function plans()
    {
        $user = Auth::user();
        $currentPlan = $user->activePlan();
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->get();

        return view('subscription.plans', compact('plans', 'currentPlan'));
    }

    /**
     * Show checkout page for a specific plan.
     */
    public function checkout(Plan $plan)
    {
        $user = Auth::user();
        $currentPlan = $user->activePlan();

        // Cannot checkout free plan or current plan
        if ($plan->isFree()) {
            return redirect()->route('subscription.plans')
                ->with('error', 'Paket Gratis tidak memerlukan pembayaran.');
        }

        if ($currentPlan->id === $plan->id) {
            return redirect()->route('subscription.plans')
                ->with('error', 'Anda sudah menggunakan paket ini.');
        }

        // Check for pending payment
        $pendingPayment = Payment::where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if ($pendingPayment) {
            return redirect()->route('subscription.index')
                ->with('error', 'Anda masih memiliki pembayaran yang menunggu. Silakan selesaikan atau tunggu hingga expired.');
        }

        return view('subscription.checkout', compact('plan'));
    }

    /**
     * Process payment via Xendit Invoice.
     */
    public function processPayment(Request $request, Plan $plan)
    {
        $user = Auth::user();

        // Double check: no pending payments
        $existingPending = Payment::where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if ($existingPending) {
            return redirect()->route('subscription.index')
                ->with('error', 'Anda masih memiliki pembayaran yang menunggu.');
        }

        // Create payment record first (pending)
        $payment = Payment::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'amount' => $plan->price,
            'payment_method' => 'xendit',
            'status' => 'pending',
        ]);

        try {
            // Create Xendit invoice
            $invoice = $this->xenditService->createInvoice($user, $plan, $payment);

            // Update payment with Xendit data
            $payment->update([
                'xendit_invoice_id' => $invoice['invoice_id'],
                'xendit_invoice_url' => $invoice['invoice_url'],
                'xendit_external_id' => $invoice['external_id'],
            ]);

            // Redirect to Xendit payment page
            return redirect()->away($invoice['invoice_url']);

        } catch (\Exception $e) {
            Log::error('Xendit invoice creation failed', [
                'payment_id' => $payment->id,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            // Delete the failed payment record
            $payment->delete();

            return redirect()->route('subscription.checkout', $plan)
                ->with('error', 'Gagal membuat invoice pembayaran. Silakan coba lagi. Error: ' . $e->getMessage());
        }
    }
}
