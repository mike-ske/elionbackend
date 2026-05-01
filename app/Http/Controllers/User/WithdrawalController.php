<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\WalletTransaction;
use App\Models\WithdrawalRequest;
use App\Services\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class WithdrawalController extends Controller
{
    public function __construct(protected WalletService $walletService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json(
            $request->user()->withdrawalRequests()->latest()->paginate(15)
        );
    }

    public function show(Request $request, WithdrawalRequest $withdrawalRequest): JsonResponse
    {
        abort_unless($withdrawalRequest->user_id === $request->user()->id, 403);

        return response()->json([
            'data' => $withdrawalRequest,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:10'],
            'method' => ['nullable', 'string', 'max:50'],
            'destination' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $user = $request->user();
        $amount = round((float) $validated['amount'], 2);

        if ($user->wallet_balance < $amount) {
            throw ValidationException::withMessages([
                'amount' => ['Insufficient wallet balance.'],
            ]);
        }

        $withdrawal = DB::transaction(function () use ($user, $validated, $amount) {
            $withdrawal = WithdrawalRequest::create([
                'user_id' => $user->id,
                'amount' => $amount,
                'method' => $validated['method'] ?? 'crypto',
                'destination' => $validated['destination'],
                'status' => 'pending',
                'reference' => $this->walletService->reference('WDR'),
                'notes' => $validated['notes'] ?? null,
                'requested_at' => now(),
            ]);

            $this->walletService->debit(
                $user,
                WalletTransaction::TYPE_WITHDRAWAL,
                $amount,
                'Withdrawal request placed',
                $withdrawal,
                [
                    'category' => 'withdrawal',
                    'reference' => $withdrawal->reference,
                ]
            );

            return $withdrawal;
        });

        return response()->json([
            'message' => 'Withdrawal request submitted successfully.',
            'data' => $withdrawal,
        ], Response::HTTP_CREATED);
    }
}