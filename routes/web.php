<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BootstrapController;
use App\Http\Controllers\Api\RekapRecordController;
use App\Http\Controllers\Api\ResourceController;
use App\Http\Controllers\Api\StateSyncController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('app');
});

Route::get('/health', function () {
    try {
        DB::connection()->getPdo();
        $dbStatus = 'connected';
    } catch (\Throwable $e) {
        $dbStatus = 'error: '.$e->getMessage();
    }

    return response()->json([
        'status' => $dbStatus === 'connected' ? 'ok' : 'degraded',
        'app' => config('app.name'),
        'php' => PHP_VERSION,
        'laravel' => app()->version(),
        'database' => $dbStatus,
    ], $dbStatus === 'connected' ? 200 : 503);
});

Route::prefix('api')->group(function () {
    Route::get('/bootstrap', [BootstrapController::class, 'show']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Public read-only endpoints for Landing Page
    Route::get('/branches', [ResourceController::class, 'branches']);
    Route::get('/formulas', [ResourceController::class, 'formulas']);

    // Authenticated & RBAC-protected REST API
    Route::middleware('auth')->group(function () {
        Route::post('/state/sync', [StateSyncController::class, 'sync']);

        Route::get('/resorts', [ResourceController::class, 'resorts']);

        Route::get('/records', [RekapRecordController::class, 'index']);
        Route::post('/records', [RekapRecordController::class, 'store']);
        Route::delete('/records/{id}', [RekapRecordController::class, 'destroy']);
        Route::post('/records/recalculate', [RekapRecordController::class, 'recalculate']);

        Route::get('/cash-transactions', [ResourceController::class, 'cashTransactions']);
        Route::post('/cash-transactions', [ResourceController::class, 'storeCashTransaction']);

        Route::put('/formulas/{key}', [ResourceController::class, 'updateFormula']);

        Route::get('/users', [ResourceController::class, 'users']);
        Route::post('/users', [ResourceController::class, 'storeUser']);
    });
});
