<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Subscription;
use App\Services\XenditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class XenditWebhookController extends Controller
{
    public function __construct(
        protected XenditService $xenditService,
    ) {}

    /**
     * Handle invoice webhook from Xendit.
     * Called when invoice is paid, expired, etc.
     */
    public function handleInvoice(Request $request): JsonResponse
    {
        // 1. Verify webhook token
        $callbackToken = $request->header('x-callback-token');
        if (!$callbackToken || !$this->xenditService->verifyWebhookToken($callbackToken)) {
            Log::warning('Xendit webhook: Invalid callback token', [
                'ip' => $request->ip(),
            ]);
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $payload = $request->all();
        $externalId = $payload['external_id'] ?? null;
        $status = $payload['status'] ?? null;

        Log::info('Xendit webhook received', [
            'external_id' => $externalId,
            'status' => $status,
        ]);

        if (!$externalId) {
            return response()->json(['error' => 'Missing external_id'], 400);
        }

        // Bypass for Xendit 'Test and save' dummy payload
        if ($externalId === 'invoice_123124123') {
            return response()->json(['success' => true, 'message' => 'Test webhook received']);
        }

        // 2. Find payment by external_id
        $payment = Payment::where('xendit_external_id', $externalId)->first();

        if (!$payment) {
            Log::warning('Xendit webhook: Payment not found', [
                'external_id' => $externalId,
            ]);
            return response()->json(['error' => 'Payment not found'], 404);
        }

        // 3. Process based on status
        match ($status) {
            'PAID' => $this->handlePaid($payment, $payload),
            'EXPIRED' => $this->handleExpired($payment),
            default => Log::info('Xendit webhook: Unhandled status', ['status' => $status]),
        };

        return response()->json(['success' => true]);
    }

    /**
     * Handle successful payment.
     */
    protected function handlePaid(Payment $payment, array $payload): void
    {
        // Avoid duplicate processing
        if ($payment->status === 'paid') {
            Log::info('Xendit webhook: Payment already processed', [
                'payment_id' => $payment->id,
            ]);
            return;
        }

        DB::transaction(function () use ($payment, $payload) {
            $user = $payment->user;
            $plan = $payment->plan;

            // Deactivate previous subscriptions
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
                'status' => 'paid',
                'xendit_payment_method' => $payload['payment_method'] ?? null,
                'xendit_payment_channel' => $payload['payment_channel'] ?? null,
                'paid_at' => now(),
            ]);

            Log::info('Xendit webhook: Payment confirmed, subscription activated', [
                'payment_id' => $payment->id,
                'user_id' => $user->id,
                'plan' => $plan->name,
            ]);
        });
    }

    /**
     * Handle expired invoice.
     */
    protected function handleExpired(Payment $payment): void
    {
        if ($payment->status !== 'pending') {
            return;
        }

        $payment->update([
            'status' => 'expired',
        ]);

        Log::info('Xendit webhook: Invoice expired', [
            'payment_id' => $payment->id,
        ]);
    }
}
