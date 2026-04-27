<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Plan;
use App\Models\User;
use Xendit\Configuration;
use Xendit\Invoice\CreateInvoiceRequest;
use Xendit\Invoice\InvoiceApi;

class XenditService
{
    protected InvoiceApi $invoiceApi;

    public function __construct()
    {
        Configuration::setXenditKey(config('xendit.secret_key'));
        $this->invoiceApi = new InvoiceApi();
    }

    /**
     * Create a Xendit Invoice for a plan payment.
     *
     * @return array{invoice_id: string, invoice_url: string, external_id: string, expiry_date: string}
     */
    public function createInvoice(User $user, Plan $plan, Payment $payment): array
    {
        $externalId = 'WABLAST-' . $payment->id . '-' . time();

        $request = new CreateInvoiceRequest([
            'external_id' => $externalId,
            'amount' => $plan->price,
            'description' => "Pembayaran Paket {$plan->name} - WABlast",
            'payer_email' => $user->email,
            'currency' => 'IDR',
            'invoice_duration' => config('xendit.invoice_duration', 86400),
            'success_redirect_url' => url(config('xendit.success_redirect_url')),
            'failure_redirect_url' => url(config('xendit.failure_redirect_url')),
        ]);

        $invoice = $this->invoiceApi->createInvoice($request);

        return [
            'invoice_id' => $invoice['id'],
            'invoice_url' => $invoice['invoice_url'],
            'external_id' => $externalId,
            'expiry_date' => $invoice['expiry_date'] ?? null,
        ];
    }

    /**
     * Get invoice details from Xendit by invoice ID.
     */
    public function getInvoice(string $invoiceId): array
    {
        $invoice = $this->invoiceApi->getInvoiceById($invoiceId);

        return json_decode(json_encode($invoice), true);
    }

    /**
     * Verify that a webhook request is from Xendit.
     */
    public function verifyWebhookToken(string $token): bool
    {
        $expectedToken = config('xendit.webhook_token');

        if (empty($expectedToken) || empty($token)) {
            return false;
        }

        return hash_equals($expectedToken, $token);
    }
}
