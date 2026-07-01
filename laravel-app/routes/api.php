<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\POSController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Health check
Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});

// Protected API routes
Route::middleware('auth:sanctum')->group(function () {
    // Transaction API
    Route::get('/transactions/{transaction}', [POSController::class, 'getTransaction']);
});
