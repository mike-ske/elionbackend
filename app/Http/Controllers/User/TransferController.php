<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Services\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class TransferController extends Controller
{
    public function __construct(protected WalletService $walletService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json(
            $request->user()->walletTransactions()
                ->whereIn('type', [WalletTransaction::TYPE_TRANSFER_IN, WalletTransaction::TYPE_TRANSFER_OUT])
                ->latest()
                ->paginate(15)
        );
    }

    public function show(Request $request, WalletTransaction $walletTransaction): JsonResponse
    {
        abort_unless($walletTransaction->user_id === $request->user()->id, 403);

        return response()->json(['data' => $walletTransaction]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'recipient_email' => ['required', 'email', 'exists:users,email'],
            'amount' => ['required', 'numeric', 'min:1'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $sender = $request->user();
        $recipient = User::where('email', $validated['recipient_email'])->firstOrFail();
        $amount = round((float) $validated['amount'], 2);

        if ($sender->id === $recipient->id) {
            throw ValidationException::withMessages([
                'recipient_email' => ['You cannot transfer to yourself.'],
            ]);
        }

        if ($sender->wallet_balance < $amount) {
            throw ValidationException::withMessages([
                'amount' => ['Insufficient wallet balance.'],
            ]);
        }

        $result = DB::transaction(function () use ($sender, $recipient, $amount, $validated) {
            $out = $this->walletService->debit(
                $sender,
                WalletTransaction::TYPE_TRANSFER_OUT,
                $amount,
                'Transfer to ' . $validated['recipient_email'],
                null,
                [
                    'category' => 'transfer',
                    'recipient_id' => $recipient->id,
                    'recipient_email' => $validated['recipient_email'],
                    'notes' => $validated['notes'] ?? null,
                ]
            );

            $in = $this->walletService->credit(
                $recipient,
                WalletTransaction::TYPE_TRANSFER_IN,
                $amount,
                'Transfer from ' . $sender->email,
                null,
                [
                    'category' => 'transfer',
                    'sender_id' => $sender->id,
                    'sender_email' => $sender->email,
                    'notes' => $validated['notes'] ?? null,
                ]
            );

            return ['out' => $out, 'in' => $in];
        });

        return response()->json([
            'message' => 'Transfer completed successfully.',
            'data' => $result['out'],
        ], Response::HTTP_CREATED);
    }
}