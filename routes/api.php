<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AccountController;
use App\Http\Controllers\Api\TransferController;
use App\Http\Controllers\Api\FundingController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\BeneficiaryController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\AccountLookupController;
use App\Http\Controllers\Api\SettingsController;
use App\Http\Controllers\Api\AdminAuthController;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/test', function () {
    return response()->json([
        'message' => 'PayFlow API is working'
    ]);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::post(
    '/admin/login',
    [AdminAuthController::class, 'login']
);

/*
|--------------------------------------------------------------------------
| User Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [
        AuthController::class,
        'logout'
    ]);

    Route::get('/me', [
        AuthController::class,
        'me'
    ]);

    Route::post('/transfers', [
        TransferController::class,
        'store'
    ]);

    Route::post('/fund-account', [
        FundingController::class,
        'fund'
    ]);

    Route::get('/transactions', [
        TransactionController::class,
        'index'
    ]);

    Route::get('/accounts', [
        AccountController::class,
        'index'
    ]);

    Route::get('/accounts/balance', [
        AccountController::class,
        'balance'
    ]);

    Route::get('/accounts/{id}', [
        AccountController::class,
        'show'
    ]);

    Route::get(
        '/accounts/lookup/{accountNumber}',
        [AccountLookupController::class, 'lookup']
    );

    Route::get('/beneficiaries', [
        BeneficiaryController::class,
        'index'
    ]);

    Route::post('/beneficiaries', [
        BeneficiaryController::class,
        'store'
    ]);

    Route::delete('/beneficiaries/{id}', [
        BeneficiaryController::class,
        'destroy'
    ]);

    Route::get('/notifications', [
        NotificationController::class,
        'index'
    ]);

    Route::get('/notifications/unread-count', [
        NotificationController::class,
        'unreadCount'
    ]);

    Route::put('/notifications/{id}/read', [
        NotificationController::class,
        'markAsRead'
    ]);

    Route::put('/notifications/read-all', [
        NotificationController::class,
        'markAllAsRead'
    ]);

    Route::delete('/notifications/{id}', [
        NotificationController::class,
        'destroy'
    ]);

    Route::post('/change-password', [
        SettingsController::class,
        'changePassword'
    ]);

    Route::post('/change-pin', [
        SettingsController::class,
        'changePin'
    ]);
});

/*
|--------------------------------------------------------------------------
| Admin Protected Routes
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Admin\AdminFundingController;
use App\Http\Controllers\Admin\AdminAccountController;

Route::middleware('auth:sanctum')
    ->prefix('admin')
    ->group(function () {

        Route::get('/stats', [
            AdminDashboardController::class,
            'stats'
        ]);

        Route::get('/users', [
            AdminUserController::class,
            'index'
        ]);

        Route::get('/users/{id}', [
            AdminUserController::class,
            'show'
        ]);

        Route::post('/fund-account', [
            AdminFundingController::class,
            'fund'
        ]);

        Route::post('/accounts/{id}/toggle-status', [
            AdminAccountController::class,
            'toggleStatus'
        ]);
    });
