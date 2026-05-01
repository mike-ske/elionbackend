<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CryptoDeposit;
use App\Models\WalletTransaction;
use App\Services\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminCryptoController extends Controller
{
    public function __construct(protected WalletService $walletService)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json(CryptoDeposit::with('user')->latest()->paginate(20));
    }

    public function webhookLogs(): JsonResponse
    {
        // Returning empty collection as a placeholder if no dedicated logs table exists
        return response()->json(['data' => []]);
    }

    public function override(Request $request, CryptoDeposit $payment): JsonResponse
    {
        $payment = DB::transaction(function () use ($payment) {
            $payment->refresh();

            if (!$payment->completed_at) {
                $user = $payment->user()->lockForUpdate()->first();
                $this->walletService->credit(
                    $user,
                    WalletTransaction::TYPE_DEPOSIT,
                    (float) $payment->amount,
                    'Crypto deposit manually approved by admin',
                    $payment,
                    [
                        'category' => 'deposit',
                        'reference' => $payment->order_id,
                        'payment_id' => $payment->payment_id,
                        'manual_override' => true,
                    ]
                );
            }

            $payment->update([
                'status' => 'completed',
                'payment_status' => 'confirmed',
                'approved_at' => $payment->approved_at ?? now(),
                'completed_at' => $payment->completed_at ?? now(),
                'admin_notes' => ($payment->admin_notes ? $payment->admin_notes . "\n" : '') . 'Manual override by admin ID: ' . auth()->id(),
            ]);

            return $payment->fresh('user');
        });

        return response()->json(['message' => 'Payment status overridden.', 'data' => $payment]);
    }
}
