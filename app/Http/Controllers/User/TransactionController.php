<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Investment;
use App\Models\Trade;
use App\Models\WalletTransaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json(
            $request->user()->walletTransactions()->latest()->paginate(20)
        );
    }

    public function summary(Request $request): JsonResponse
    {
        $transactions = $request->user()->walletTransactions();

        return response()->json([
            'totals' => [
                'deposits' => (float) $transactions->clone()->where('type', WalletTransaction::TYPE_DEPOSIT)->sum('amount'),
                'withdrawals' => (float) $transactions->clone()->where('type', WalletTransaction::TYPE_WITHDRAWAL)->sum('amount'),
                'investments' => (float) $transactions->clone()->where('type', WalletTransaction::TYPE_INVESTMENT)->sum('amount'),
                'transfers_in' => (float) $transactions->clone()->where('type', WalletTransaction::TYPE_TRANSFER_IN)->sum('amount'),
                'transfers_out' => (float) $transactions->clone()->where('type', WalletTransaction::TYPE_TRANSFER_OUT)->sum('amount'),
                'trading_pnl' => (float) $request->user()->trades()->closed()->sum('pnl'),
            ],
            'balance' => (float) $request->user()->wallet_balance,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $rows = $request->user()->walletTransactions()->latest()->get();

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['reference', 'type', 'status', 'amount', 'balance_before', 'balance_after', 'description', 'processed_at']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->reference,
                    $row->type,
                    $row->status,
                    $row->amount,
                    $row->balance_before,
                    $row->balance_after,
                    $row->description,
                    optional($row->processed_at)->toDateTimeString(),
                ]);
            }

            fclose($handle);
        }, 'transactions.csv', ['Content-Type' => 'text/csv']);
    }

    public function exportPortfolioCsv(Request $request): StreamedResponse
    {
        $investments = $request->user()->investments()->with('plan')->get();
        $trades = $request->user()->trades()->get();

        return response()->streamDownload(function () use ($investments, $trades) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['type', 'reference', 'asset', 'status', 'amount', 'profit', 'opened_at', 'closed_at']);

            foreach ($investments as $investment) {
                fputcsv($handle, [
                    'investment',
                    $investment->reference,
                    $investment->plan?->name,
                    $investment->status,
                    $investment->amount,
                    $investment->profit,
                    optional($investment->started_at)->toDateTimeString(),
                    optional($investment->completed_at)->toDateTimeString(),
                ]);
            }

            foreach ($trades as $trade) {
                fputcsv($handle, [
                    'trade',
                    $trade->reference,
                    $trade->symbol,
                    $trade->status,
                    $trade->margin,
                    $trade->pnl,
                    optional($trade->opened_at)->toDateTimeString(),
                    optional($trade->closed_at)->toDateTimeString(),
                ]);
            }

            fclose($handle);
        }, 'portfolio.csv', ['Content-Type' => 'text/csv']);
    }
}