<?php

use App\Http\Controllers\Api\SendMessageController;
use App\Http\Controllers\Api\WebhookController;
use App\Http\Controllers\XenditWebhookController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api_key', 'api_rate_limit'])->group(function () {
    Route::post('/send-message', SendMessageController::class)->name('api.send-message');
});

// Webhook from Baileys service (no auth middleware, uses secret)
Route::post('/webhook/device-status', [WebhookController::class, 'deviceStatus'])->name('api.webhook.device-status');
Route::post('/webhook/message-status', [WebhookController::class, 'messageStatus'])->name('api.webhook.message-status');

// Xendit Webhook (no auth, uses x-callback-token verification)
Route::post('/webhook/xendit/invoice', [XenditWebhookController::class, 'handleInvoice'])->name('api.webhook.xendit.invoice');

