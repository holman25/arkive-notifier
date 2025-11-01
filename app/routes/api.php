<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\WebhookController;

Route::get('/health', function () {
    return response()->json([
        'ok' => true,
        'service' => 'arkive-notifier',
        'time' => now()->toDateTimeString(),
    ]);
});

Route::post('/webhook/validar-documento', [WebhookController::class, 'validarDocumento']);
