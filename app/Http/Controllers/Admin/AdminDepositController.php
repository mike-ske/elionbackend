<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Notifications\GenericSystemNotification;
use Illuminate\Http\JsonResponse;

class AdminDepositController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Transaction::with('user')->where('type', 'deposit')->latest()->paginate(20));
    }

    public function approve(Transaction $transaction): JsonResponse
    {
        $transaction->loadMissing('user');

        if (!$transaction->user) {
            return response()->json(['message' => 'User associated with this transaction not found.'], 404);
        }

        if ($transaction->status !== 'approved') {
            $transaction->user->increment('wallet_balance', (float) $transaction->amount);
        }

        $transaction->update(['status' => 'approved', 'processed_at' => now()]);
        $transaction->user->notify(new GenericSystemNotification(
            'Deposit Approved',
            'Your deposit has been approved and credited.',
            ['reference' => $transaction->reference, 'amount' => $transaction->amount]
        ));

        return response()->json(['message' => 'Deposit approved.', 'data' => $transaction]);
    }

    public function reject(Transaction $transaction): JsonResponse
    {
        $transaction->update(['status' => 'rejected', 'processed_at' => now()]);
        $transaction->user->notify(new GenericSystemNotification(
            'Deposit Rejected',
            'Your deposit request was rejected.',
            ['reference' => $transaction->reference]
        ));

        return response()->json(['message' => 'Deposit rejected.', 'data' => $transaction]);
    }
}
