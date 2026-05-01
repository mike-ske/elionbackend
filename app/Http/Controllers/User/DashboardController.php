<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\BankDetail;
use App\Models\CryptoDeposit;
use App\Models\MarketAlert;
use App\Models\Trade;
use App\Models\UploadRecord;
use App\Models\WalletTransaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $openTrades = $user->trades()->open()->get();
        $portfolioValue = $user->wallet_balance + $openTrades->sum(function (Trade $trade) {
            return (float) $trade->margin + (float) $trade->pnl;
        });
        // Build a small `user` and `stats` payload to match frontend expectations
        $activeInvestmentAmount = (float) $user->investments()->sum('amount');
        $totalProfit = (float) $openTrades->sum('pnl');

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'referral_code' => $user->referral_code ?? null,
                'last_login_at' => $user->last_login_at ?? null,
            ],
            'stats' => [
                'total_balance' => (float) $user->wallet_balance,
                'active_investment' => $activeInvestmentAmount,
                'total_profit' => $totalProfit,
                'pending_withdrawals' => DB::table('withdrawal_requests')->where('user_id', $user->id)->where('status', 'pending')->count(),
            ],
            'wallet' => [
                'balance' => (float) $user->wallet_balance,
                'available_balance' => (float) $user->wallet_balance,
                'portfolio_value' => round($portfolioValue, 2),
                'open_positions_value' => round($openTrades->sum('margin'), 2),
            ],
            'summary' => [
                'investments_count' => $user->investments()->count(),
                'open_trades_count' => $openTrades->count(),
                'watchlist_count' => $user->watchlistItems()->count(),
                'alerts_count' => $user->marketAlerts()->count(),
                'deposits_count' => $user->deposits()->count(),
                'uploads_count' => $user->uploads()->count(),
            ],
            'recent_transactions' => WalletTransaction::query()
                ->where('user_id', $user->id)
                ->latest()
                ->limit(10)
                ->get(),
            'open_positions' => $openTrades->load('user'),
            'investments' => $user->investments()->with('plan')->latest()->limit(10)->get(),
            'alerts' => $user->marketAlerts()->latest()->limit(10)->get(),
            'watchlist' => $user->watchlistItems()->latest()->limit(10)->get(),
            'bank_details' => BankDetail::query()->where('active', true)->first(),
            'kyc' => [
                'status' => $user->kyc_status,
                'level' => $user->kyc_level,
                'uploads' => $user->uploads()->latest()->limit(5)->get(),
            ],
            'deposits' => CryptoDeposit::query()
                ->where('user_id', $user->id)
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}