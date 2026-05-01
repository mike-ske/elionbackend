<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\TradeController;
use App\Http\Controllers\Admin\AdminBankDetailController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDepositController;
use App\Http\Controllers\Admin\AdminInvestmentController;
use App\Http\Controllers\Admin\AdminPlanController;
use App\Http\Controllers\Admin\AdminSignalController;
use App\Http\Controllers\Admin\AdminUploadController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminWithdrawalController;
use App\Http\Controllers\User\BankDetailController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\DepositController;
use App\Http\Controllers\User\InvestmentPlanController;
use App\Http\Controllers\User\MarketAlertController;
use App\Http\Controllers\MarketController;
use App\Http\Controllers\User\NotificationController;
use App\Http\Controllers\User\TransactionController;
use App\Http\Controllers\User\TransferController;
use App\Http\Controllers\User\UploadController;
use App\Http\Controllers\User\WatchlistController;
use App\Http\Controllers\User\WithdrawalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAccountController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\AdminCryptoController;
use App\Http\Controllers\Admin\AdminMarketAlertController;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/admin/login', [AuthController::class, 'adminLogin']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::put('/profile', [AuthController::class, 'updateProfile']);
        Route::put('/password', [AuthController::class, 'updatePassword']);
        Route::put('/2fa', [AuthController::class, 'updateTwoFactor']);
    });
});

Route::post('/webhook/nowpayments', [DepositController::class, 'webhook'])
    ->name('api.nowpayments.webhook');
Route::post('/webhooks/nowpayments', [DepositController::class, 'webhook']);

Route::prefix('admin')->middleware(['auth:sanctum', 'role:admin|superadmin|Platform SuperAdmin'])->group(function () {
    Route::apiResource('admin-accounts', AdminAccountController::class);
    Route::get('trades', [TradeController::class, 'adminIndex']);
    Route::apiResource('market-alerts', AdminMarketAlertController::class); // Ensure this controller exists
    Route::post('users/{user}/notifications', [AdminNotificationController::class, 'sendToUser']);
    Route::post('users/{user}/wallet-adjustment', [AdminUserController::class, 'adjustWallet']);
});


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', fn (Request $request) => $request->user()->load([
        'roles',
        'investments.plan',
        'trades',
        'watchlistItems',
        'marketAlerts',
        'uploads',
        'walletTransactions',
    ]));

    Route::get('/dashboard', [DashboardController::class, 'index']);
    // Legacy /user/* frontend paths: alias some user endpoints for compatibility
    Route::get('/user/dashboard', [DashboardController::class, 'index']);
    // Alias transactions/profile/deposit/withdraw/transfer/investments/notifications/signals
    Route::get('/user/transactions', [TransactionController::class, 'index']);
    Route::get('/user/profile', [AuthController::class, 'me']);
    Route::put('/user/profile', [AuthController::class, 'updateProfile']);
    Route::post('/user/deposit', [DepositController::class, 'store']);
    Route::post('/user/withdraw', [WithdrawalController::class, 'store']);
    Route::post('/user/transfer', [TransferController::class, 'store']);
    Route::get('/user/investments', [App\Http\Controllers\User\InvestmentController::class, 'index']);
    Route::post('/user/invest', [App\Http\Controllers\User\InvestmentController::class, 'store']);
    Route::get('/user/notifications', [NotificationController::class, 'index']);
    Route::patch('/user/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
    Route::delete('/user/notifications/{notification}', [NotificationController::class, 'destroy']);
    // frontend expects /user/signals — map to market alerts (user alerts)
    Route::get('/user/signals', [MarketAlertController::class, 'index']);

    // Market endpoints (prices used by frontend)
    Route::get('/market', [MarketController::class, 'show']);
    Route::get('/market/prices', [MarketController::class, 'prices']);
    Route::get('/market/{symbol}', [MarketController::class, 'symbol']);

    Route::get('/plans', [InvestmentPlanController::class, 'index']);
    Route::get('/plans/{plan}', [InvestmentPlanController::class, 'show']);

    Route::get('/bank-details', [BankDetailController::class, 'show']);

    Route::prefix('watchlist')->group(function () {
        Route::get('/', [WatchlistController::class, 'index']);
        Route::post('/', [WatchlistController::class, 'store']);
        Route::put('/{watchlistItem}', [WatchlistController::class, 'update']);
        Route::patch('/{watchlistItem}', [WatchlistController::class, 'update']);
        Route::delete('/{watchlistItem}', [WatchlistController::class, 'destroy']);
    });

    Route::prefix('market-alerts')->group(function () {
        Route::get('/', [MarketAlertController::class, 'index']);
        Route::post('/', [MarketAlertController::class, 'store']);
        Route::get('/{marketAlert}', [MarketAlertController::class, 'show']);
        Route::put('/{marketAlert}', [MarketAlertController::class, 'update']);
        Route::patch('/{marketAlert}', [MarketAlertController::class, 'update']);
        Route::delete('/{marketAlert}', [MarketAlertController::class, 'destroy']);
    });

    Route::prefix('uploads')->group(function () {
        Route::get('/', [UploadController::class, 'index']);
        Route::post('/', [UploadController::class, 'store']);
        Route::get('/{uploadRecord}', [UploadController::class, 'show']);
        Route::delete('/{uploadRecord}', [UploadController::class, 'destroy']);
    });

    Route::prefix('deposits')->group(function () {
        Route::get('/', [DepositController::class, 'index']);
        Route::post('/', [DepositController::class, 'store']);
        Route::get('/{cryptoDeposit}', [DepositController::class, 'show']);
    });

    Route::prefix('withdrawals')->group(function () {
        Route::get('/', [WithdrawalController::class, 'index']);
        Route::post('/', [WithdrawalController::class, 'store']);
        Route::get('/{withdrawalRequest}', [WithdrawalController::class, 'show']);
    });

    Route::prefix('transfers')->group(function () {
        Route::get('/', [TransferController::class, 'index']);
        Route::post('/', [TransferController::class, 'store']);
        Route::get('/{walletTransaction}', [TransferController::class, 'show']);
    });

    Route::prefix('transactions')->group(function () {
        Route::get('/', [TransactionController::class, 'index']);
        Route::get('/summary', [TransactionController::class, 'summary']);
        Route::get('/export.csv', [TransactionController::class, 'exportCsv']);
    });

    Route::get('/portfolio/export.csv', [TransactionController::class, 'exportPortfolioCsv']);

    Route::prefix('trades')->group(function () {
        Route::get('/', [TradeController::class, 'index']);
        Route::post('/', [TradeController::class, 'store']);
        Route::get('/summary', [TradeController::class, 'summary']);
        Route::get('/{trade}', [TradeController::class, 'show']);
        Route::post('/{trade}/close', [TradeController::class, 'close']);
        Route::patch('/{trade}/close', [TradeController::class, 'close']);
    });

    Route::prefix('investments')->group(function () {
        Route::get('/', [App\Http\Controllers\User\InvestmentController::class, 'index']);
        Route::post('/', [App\Http\Controllers\User\InvestmentController::class, 'store']);
        Route::get('/{investment}', [App\Http\Controllers\User\InvestmentController::class, 'show']);
    });

    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
        Route::patch('/{notification}/read', [NotificationController::class, 'markAsRead']);
        Route::post('/read-all', [NotificationController::class, 'markAllAsRead']);
    });
});

// Admin compatibility aliases
Route::middleware(['auth:sanctum', 'role:admin|superadmin|super-admin|super_admin|Super Admin|Platform SuperAdmin'])->group(function () {
    Route::get('/admin/stats', [AdminDashboardController::class, 'index']);
    Route::get('/admin/activity-log', [AdminDashboardController::class, 'activityLog']);
});

// Investor compatibility aliases (map to existing user controllers where possible)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/investor/trades', [\App\Http\Controllers\TradeController::class, 'index']);
    Route::post('/investor/trades', [\App\Http\Controllers\TradeController::class, 'store']);
    Route::put('/investor/trades/{trade}', [\App\Http\Controllers\TradeController::class, 'update']);
    Route::get('/investor/dashboard', [DashboardController::class, 'index']);
    Route::get('/investor/wallet', fn (\Illuminate\Http\Request $request) => response()->json(['balance' => $request->user()->wallet_balance]));
});

Route::middleware(['auth:sanctum', 'role:admin|superadmin|super-admin|super_admin|Super Admin|Platform SuperAdmin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index']);
    Route::get('/dashboard/charts', [AdminDashboardController::class, 'charts']);
    Route::get('/activity-log', [AdminDashboardController::class, 'activityLog']);

    Route::prefix('users')->group(function () {
        Route::get('/', [AdminUserController::class, 'index']);
        Route::get('/export', [AdminUserController::class, 'exportCsv']);
        Route::get('/{user}', [AdminUserController::class, 'show']);
        Route::get('/{user}/transactions', [AdminUserController::class, 'transactions']);
        Route::patch('/{user}', [AdminUserController::class, 'update']);
        Route::post('/{user}/wallet-adjustment', [AdminUserController::class, 'adjustWallet']);
        Route::post('/{user}/toggle-status', [AdminUserController::class, 'toggleStatus']);
        Route::post('/{user}/ban', [AdminUserController::class, 'ban']);
        Route::post('/{user}/vip', [AdminUserController::class, 'toggleVip']);
        Route::post('/{user}/force-logout', [AdminUserController::class, 'forceLogout']);
        Route::post('/{user}/notes', [AdminUserController::class, 'updateNotes']);
    });

    Route::prefix('plans')->group(function () {
        Route::get('/', [AdminPlanController::class, 'index']);
        Route::post('/', [AdminPlanController::class, 'store']);
        Route::get('/{plan}', [AdminPlanController::class, 'show']);
        Route::put('/{plan}', [AdminPlanController::class, 'update']);
        Route::patch('/{plan}', [AdminPlanController::class, 'update']);
        Route::post('/{plan}/duplicate', [AdminPlanController::class, 'duplicate']);
        Route::delete('/{plan}', [AdminPlanController::class, 'destroy']);
        Route::get('/{plan}/stats', [AdminPlanController::class, 'stats']);
    });

    Route::prefix('investments')->group(function () {
        Route::get('/', [AdminInvestmentController::class, 'index']);
        Route::get('/export', [AdminInvestmentController::class, 'exportCsv']);
        Route::post('/', [AdminInvestmentController::class, 'store']);
        Route::get('/{investment}', [AdminInvestmentController::class, 'show']);
        Route::patch('/{investment}', [AdminInvestmentController::class, 'update']);
        Route::post('/{investment}/close', [AdminInvestmentController::class, 'close']);
        Route::delete('/{investment}', [AdminInvestmentController::class, 'destroy']);
    });

    Route::prefix('deposits')->group(function () {
        Route::get('/', [AdminDepositController::class, 'index']);
        Route::get('/export', [AdminDepositController::class, 'exportCsv']);
        Route::get('/{transaction}', [AdminDepositController::class, 'show']);
        Route::post('/{transaction}/approve', [AdminDepositController::class, 'approve']);
        Route::post('/{transaction}/reject', [AdminDepositController::class, 'reject']);
        Route::post('/bulk-approve', [AdminDepositController::class, 'bulkApprove']);
    });

    Route::prefix('withdrawals')->group(function () {
        Route::get('/', [AdminWithdrawalController::class, 'index']);
        Route::get('/export', [AdminWithdrawalController::class, 'exportCsv']);
        Route::get('/{withdrawalRequest}', [AdminWithdrawalController::class, 'show']);
        Route::post('/{withdrawalRequest}/approve', [AdminWithdrawalController::class, 'approve']);
        Route::post('/{withdrawalRequest}/reject', [AdminWithdrawalController::class, 'reject']);
        Route::post('/{withdrawalRequest}/complete', [AdminWithdrawalController::class, 'complete']);
        Route::post('/{withdrawalRequest}/hold', [AdminWithdrawalController::class, 'hold']);
    });

    Route::prefix('bank-details')->group(function () {
        Route::get('/', [AdminBankDetailController::class, 'index']);
        Route::get('/active', [AdminBankDetailController::class, 'show']);
        Route::post('/', [AdminBankDetailController::class, 'store']);
        Route::put('/', [AdminBankDetailController::class, 'update']);
        Route::patch('/', [AdminBankDetailController::class, 'update']);
        Route::put('/{bankDetail}', [AdminBankDetailController::class, 'update']);
        Route::patch('/{bankDetail}', [AdminBankDetailController::class, 'update']);
        Route::delete('/{bankDetail}', [AdminBankDetailController::class, 'destroy']);
        Route::post('/{bankDetail}/activate', [AdminBankDetailController::class, 'activate']);
    });

    Route::prefix('uploads')->group(function () {
        Route::get('/', [AdminUploadController::class, 'index']);
        Route::get('/{uploadRecord}', [AdminUploadController::class, 'show']);
        Route::post('/{uploadRecord}/approve', [AdminUploadController::class, 'approve']);
        Route::post('/{uploadRecord}/reject', [AdminUploadController::class, 'reject']);
    });

    Route::prefix('signals')->group(function () {
        Route::get('/', [AdminSignalController::class, 'index']);
        Route::post('/', [AdminSignalController::class, 'store']);
        Route::get('/{signal}', [AdminSignalController::class, 'show']);
        Route::put('/{signal}', [AdminSignalController::class, 'update']);
        Route::patch('/{signal}', [AdminSignalController::class, 'update']);
        Route::delete('/{signal}', [AdminSignalController::class, 'destroy']);
    });

    Route::prefix('trades')->group(function () {
        Route::get('/', [TradeController::class, 'adminIndex']);
        Route::get('/export', [TradeController::class, 'exportCsv']);
        Route::post('/', [TradeController::class, 'store']);
        Route::put('/{trade}', [TradeController::class, 'update']);
        Route::delete('/{trade}', [TradeController::class, 'destroy']);
        Route::post('/{trade}/force-close', [TradeController::class, 'forceClose']);
    });

    Route::prefix('notifications')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'logs']);
        Route::post('/broadcast', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'broadcast']);
        Route::post('/user/{user}', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'sendToUser']);
        Route::get('/logs', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'logs']);
        Route::get('/templates', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'templates']);
        Route::put('/templates/{template}', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'updateTemplate']);
    });

    Route::prefix('settings')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\AdminSettingController::class, 'index']);
        Route::put('/', [\App\Http\Controllers\Admin\AdminSettingController::class, 'update']);
    });

    Route::prefix('market-oversight')->group(function () {
        Route::get('/alerts', [\App\Http\Controllers\Admin\AdminMarketOversightController::class, 'alerts']);
        Route::get('/watchlists', [\App\Http\Controllers\Admin\AdminMarketOversightController::class, 'watchlists']);
        Route::post('/watchlists/broadcast', [\App\Http\Controllers\Admin\AdminMarketOversightController::class, 'addToAllWatchlists']);
    });

    Route::prefix('crypto-payments')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\AdminCryptoController::class, 'index']);
        Route::get('/webhook-logs', [\App\Http\Controllers\Admin\AdminCryptoController::class, 'webhookLogs']);
        Route::post('/{payment}/override', [\App\Http\Controllers\Admin\AdminCryptoController::class, 'override']);
    });

    Route::middleware('role:superadmin|Platform SuperAdmin')->prefix('admins')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\AdminAccountController::class, 'index']);
        Route::post('/', [\App\Http\Controllers\Admin\AdminAccountController::class, 'store']);
        Route::get('/login-history', [\App\Http\Controllers\Admin\AdminAccountController::class, 'loginHistory']);
        Route::patch('/{admin}', [\App\Http\Controllers\Admin\AdminAccountController::class, 'update']);
        Route::delete('/{admin}', [\App\Http\Controllers\Admin\AdminAccountController::class, 'destroy']);
    });
});
