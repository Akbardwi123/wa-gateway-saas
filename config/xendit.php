<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Xendit Secret API Key
    |--------------------------------------------------------------------------
    | Your Xendit secret key from dashboard.xendit.co
    | Test mode keys start with: xnd_development_
    | Live mode keys start with: xnd_production_
    */
    'secret_key' => env('XENDIT_SECRET_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | Xendit Webhook Verification Token
    |--------------------------------------------------------------------------
    | Used to verify incoming webhook requests from Xendit
    | Found in: Dashboard → Settings → Developers → Webhooks
    */
    'webhook_token' => env('XENDIT_WEBHOOK_TOKEN', ''),

    /*
    |--------------------------------------------------------------------------
    | Redirect URLs
    |--------------------------------------------------------------------------
    | Where Xendit redirects the user after payment
    */
    'success_redirect_url' => env('XENDIT_SUCCESS_REDIRECT_URL', '/subscription?payment=success'),
    'failure_redirect_url' => env('XENDIT_FAILURE_REDIRECT_URL', '/subscription?payment=failed'),

    /*
    |--------------------------------------------------------------------------
    | Invoice Duration (seconds)
    |--------------------------------------------------------------------------
    | How long the invoice stays active before expiring
    | Default: 86400 = 24 hours
    */
    'invoice_duration' => env('XENDIT_INVOICE_DURATION', 86400),
];
