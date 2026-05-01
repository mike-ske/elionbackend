<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendBroadcastNotif;
use App\Models\KycVerification;
use App\Models\Transaction;
use App\Models\Investment;
use App\Models\Trade;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $today = now()->startOfDay();
        $thisMonth = now()->startOfMonth();

        return response()->json([
            'metrics' => [
                'users' => [
                    'total' => User::count(),
                    'today' => User::where('created_at', '>=', $today)->count(),
                    'active' => User::where('status', 'active')->count(),
                ],
                'finances' => [
                    'platform_balance' => User::sum('wallet_balance'),
                    'deposits' => [
                        'total' => Transaction::where('type', 'deposit')->where('status', 'approved')->sum('amount'),
                        'this_month' => Transaction::where('type', 'deposit')->where('status', 'approved')->where('created_at', '>=', $thisMonth)->sum('amount'),
                        'today' => Transaction::where('type', 'deposit')->where('status', 'approved')->where('created_at', '>=', $today)->sum('amount'),
                    ],
                    'withdrawals' => [
                        'total' => Transaction::where('type', 'withdrawal')->where('status', 'approved')->sum('amount'),
                        'this_month' => Transaction::where('type', 'withdrawal')->where('status', 'approved')->where('created_at', '>=', $thisMonth)->sum('amount'),
                        'today' => Transaction::where('type', 'withdrawal')->where('status', 'approved')->where('created_at', '>=', $today)->sum('amount'),
                    ],
                ],
                'investments' => [
                    'active_count' => Investment::where('status', 'active')->count(),
                    'total_invested' => Investment::where('status', 'active')->sum('amount'),
                ],
                'trading' => [
                    'open_positions' => Trade::where('status', 'open')->count(),
                    'total_pnl' => Trade::where('status', 'open')->get()->sum(fn($t) => $t->calculateUnrealizedPnl()),
                ],
                'pending_queues' => [
                    'kyc' => KycVerification::where('status', 'pending')->count(),
                    'withdrawals' => Transaction::where('type', 'withdrawal')->where('status', 'pending')->count(),
                    'deposits' => Transaction::where('type', 'deposit')->where('status', 'pending')->count(),
                ]
            ]
        ]);
    }

    public function charts(): JsonResponse
    {
        $days = 30;
        $dateLimit = now()->subDays($days);

        // Daily Deposits vs Withdrawals (Line/Area Chart)
        $transactions = Transaction::where('status', 'approved')
            ->whereIn('type', ['deposit', 'withdrawal'])
            ->where('created_at', '>=', $dateLimit)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(CASE WHEN type = "deposit" THEN amount ELSE 0 END) as deposits'),
                DB::raw('SUM(CASE WHEN type = "withdrawal" THEN amount ELSE 0 END) as withdrawals')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // New User Registrations (Bar Chart)
        $registrations = User::where('created_at', '>=', $dateLimit)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Investment Plan Distribution (Pie Chart)
        $planDistribution = DB::table('investments')
            ->join('investment_plans', 'investments.investment_plan_id', '=', 'investment_plans.id')
            ->select('investment_plans.name', DB::raw('SUM(investments.amount) as total_invested'))
            ->groupBy('investment_plans.name')
            ->get();

        return response()->json([
            'transactions' => $transactions,
            'registrations' => $registrations,
            'plan_distribution' => $planDistribution,
        ]);
    }

    public function activityLog(): JsonResponse
    {
        return response()->json(Activity::query()->latest()->paginate(30));
    }

    public function broadcast(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'target' => ['required', 'string'],
            'title' => ['required', 'string'],
            'message' => ['required', 'string'],
            'delivery' => ['required', 'string'],
            'schedule_at' => ['nullable', 'date'],
        ]);

        SendBroadcastNotif::dispatch($payload)->onQueue('notifications');

        return response()->json(['message' => 'Broadcast queued.']);
    }
}
