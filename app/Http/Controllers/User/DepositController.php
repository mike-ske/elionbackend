<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CryptoDeposit;
use App\Models\WalletTransaction;
use App\Services\NowPaymentsService;
use App\Services\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class DepositController extends Controller
{
    public function __construct(
        protected NowPaymentsService $nowPaymentsService,
        protected WalletService $walletService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json(
            $request->user()
                ->deposits()
                ->latest()
                ->paginate(15)
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:10'],
            'price_currency' => ['nullable', 'string', 'max:10'],
            'pay_currency' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $deposit = $this->nowPaymentsService->createDeposit(
            $request->user(),
            (float) $validated['amount'],
            [
                'price_currency' => strtolower($validated['price_currency'] ?? 'usd'),
                'pay_currency' => strtolower($validated['pay_currency'] ?? 'btc'),
                'order_description' => $validated['description'] ?? 'Tesla Invest wallet top-up',
                'ipn_callback_url' => config('services.nowpayments.ipn_callback_url') ?: route('api.nowpayments.webhook'),
            ]
        );

        return response()->json([
            'message' => 'Deposit created successfully.',
            'data' => $deposit,
        ], Response::HTTP_CREATED);
    }

    public function show(Request $request, CryptoDeposit $cryptoDeposit): JsonResponse
    {
        abort_unless($cryptoDeposit->user_id === $request->user()->id, 403);

        return response()->json([
            'data' => $cryptoDeposit,
        ]);
    }

    public function webhook(Request $request): JsonResponse
    {
        $payload = $request->getContent();
        $signature = $request->header('x-nowpayments-sig');

        if (!$this->nowPaymentsService->verifyWebhookSignature($payload, $signature)) {
            return response()->json(['message' => 'Invalid signature.'], 401);
        }

        $data = $request->all();
        $paymentId = $data['payment_id'] ?? $data['id'] ?? null;
        $orderId = $data['order_id'] ?? null;
        $status = strtolower((string) ($data['payment_status'] ?? $data['status'] ?? ''));
        $paidAmount = (float) ($data['actually_paid'] ?? $data['pay_amount'] ?? 0);

        $deposit = \App\Models\CryptoDeposit::query()
            ->when($paymentId, fn ($query) => $query->where('payment_id', $paymentId))
            ->when(!$paymentId && $orderId, fn ($query) => $query->where('order_id', $orderId))
            ->first();

        if (!$deposit) {
            return response()->json(['message' => 'Deposit not found.'], 404);
        }

        DB::transaction(function () use ($deposit, $data, $status, $paidAmount) {
            $deposit->provider_payload = array_merge($deposit->provider_payload ?? [], $data);
            $deposit->payment_status = $status ?: $deposit->payment_status;

            if (in_array($status, ['finished', 'confirmed', 'completed', 'paid', 'sending'], true)) {
                if (!$deposit->completed_at) {
                    $deposit->status = 'completed';
                    $deposit->completed_at = now();

                    $user = $deposit->user()->lockForUpdate()->first();
                    $creditAmount = $deposit->amount > 0 ? (float) $deposit->amount : $paidAmount;

                    $this->walletService->credit(
                        $user,
                        \App\Models\WalletTransaction::TYPE_DEPOSIT,
                        $creditAmount,
                        'Crypto deposit credited via NOWPayments',
                        $deposit,
                        [
                            'category' => 'deposit',
                            'reference' => $deposit->order_id,
                            'payment_id' => $deposit->payment_id,
                            'payment_status' => $status,
                        ]
                    );
                }
            } elseif (in_array($status, ['failed', 'expired', 'canceled', 'cancelled'], true)) {
                $deposit->status = 'failed';
                $deposit->rejected_at = now();
            } else {
                $deposit->status = $status ?: $deposit->status;
            }

            $deposit->save();
        });

        return response()->json([
            'message' => 'Webhook processed successfully.',
        ]);
    }
}
