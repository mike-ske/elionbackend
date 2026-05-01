<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Investment;
use App\Models\InvestmentPlan;
use App\Services\InvestmentService;
use App\Services\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InvestmentController extends Controller
{
    public function __construct(
        protected InvestmentService $investmentService,
        protected WalletService $walletService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $investments = $request->user()
            ->investments()
            ->with('plan')
            ->latest()
            ->paginate(15);

        return response()->json($investments);
    }

    public function show(Request $request, Investment $investment): JsonResponse
    {
        abort_unless($investment->user_id === $request->user()->id, 403);

        return response()->json([
            'data' => $investment->load('plan', 'user', 'transactions'),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'investment_plan_id' => ['required', 'exists:investment_plans,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'auto_reinvest' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $user = $request->user();
        $plan = InvestmentPlan::findOrFail($validated['investment_plan_id']);
        $amount = round((float) $validated['amount'], 2);

        if ($user->wallet_balance < $amount) {
            throw ValidationException::withMessages([
                'amount' => ['Insufficient wallet balance.'],
            ]);
        }

        $investment = DB::transaction(function () use ($user, $plan, $amount, $validated) {
            $user->refresh();

            if ($user->wallet_balance < $amount) {
                throw ValidationException::withMessages([
                    'amount' => ['Insufficient wallet balance.'],
                ]);
            }

            $investment = $this->investmentService->createInvestment($user, $plan, $amount, [
                'auto_reinvest' => (bool) ($validated['auto_reinvest'] ?? false),
                'notes' => $validated['notes'] ?? null,
            ]);

            $this->walletService->debit(
                $user,
                'investment',
                $amount,
                'Investment funded in ' . $plan->name,
                $investment,
                [
                    'category' => 'investment',
                    'plan_id' => $plan->id,
                    'reference' => $investment->reference,
                ]
            );

            return $investment;
        });

        return response()->json([
            'message' => 'Investment created successfully.',
            'data' => $investment->load('plan'),
        ], 201);
    }
}