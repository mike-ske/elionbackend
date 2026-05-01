<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Notifications\GenericSystemNotification;
use Illuminate\Http\JsonResponse;

class AdminWithdrawalController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Transaction::query()->where('type', 'withdrawal')->latest()->paginate(20));
    }

    public function approve(Transaction $transaction): JsonResponse
    {
        $transaction->loadMissing('user');

        if (!$transaction->user) {
            return response()->json(['message' => 'User associated with this transaction not found.'], 404);
        }

        $transaction->update(['status' => 'approved', 'processed_at' => now()]);
        $transaction->user->decrement('wallet_balance', (float) $transaction->amount);
        $transaction->user->notify(new GenericSystemNotification(
            'Withdrawal Approved',
            'Your withdrawal has been approved and processed.',
            ['reference' => $transaction->reference, 'amount' => $transaction->amount]
        ));

        return response()->json(['message' => 'Withdrawal approved.', 'data' => $transaction]);
    }

    public function reject(Transaction $transaction): JsonResponse
    {
        $transaction->update(['status' => 'rejected', 'processed_at' => now()]);
        $transaction->user->notify(new GenericSystemNotification(
            'Withdrawal Rejected',
            'Your withdrawal request was rejected.',
            ['reference' => $transaction->reference]
        ));

        return response()->json(['message' => 'Withdrawal rejected.', 'data' => $transaction]);
    }
}
