<?php

namespace App\Http\Controllers;

use App\Models\Trade;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Services\TradingService;
use App\Services\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TradeController extends Controller
{
    public function __construct(
        protected TradingService $tradingService,
        protected WalletService $walletService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json(
            $request->user()->trades()->latest()->paginate(20)
        );
    }

    public function adminIndex(): JsonResponse
    {
        return response()->json(Trade::with('user')->latest()->paginate(50));
    }

    public function exportCsv(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['reference', 'user', 'symbol', 'side', 'margin', 'entry_price', 'close_price', 'pnl', 'status', 'opened_at', 'closed_at']);

            Trade::with('user')->orderByDesc('created_at')->chunk(200, function ($trades) use ($out) {
                foreach ($trades as $trade) {
                    fputcsv($out, [
                        $trade->reference,
                        $trade->user?->name,
                        $trade->symbol,
                        $trade->side,
                        $trade->margin,
                        $trade->entry_price,
                        $trade->close_price,
                        $trade->pnl,
                        $trade->status,
                        $trade->created_at,
                        $trade->closed_at,
                    ]);
                }
            });

            fclose($out);
        }, 'trades.csv', ['Content-Type' => 'text/csv']);
    }

    public function forceClose(Trade $trade)
    {
        $trade->update([
            'status' => 'closed',
            'notes' => trim($trade->notes . "\nForce closed by administrator.")
        ]);
        return response()->json(['message' => 'Trade force-closed successfully.', 'data' => $trade]);
    }

    public function destroy(Trade $trade): JsonResponse
    {
        $trade->delete();
        return response()->json(['message' => 'Trade deleted successfully.']);
    }

    public function show(Request $request, Trade $trade): JsonResponse
    {
        abort_unless($trade->user_id === $request->user()->id, 403);

        return response()->json([
            'data' => $trade,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'symbol' => ['required', 'string', 'max:30'],
            'side' => ['nullable', 'in:buy,sell'],
            'margin' => ['required', 'numeric', 'min:1'],
            'leverage' => ['nullable', 'numeric', 'min:1', 'max:500'],
            'entry_price' => ['required', 'numeric', 'min:0.00000001'],
            'current_price' => ['nullable', 'numeric', 'min:0.00000001'],
            'take_profit' => ['nullable', 'numeric', 'min:0'],
            'stop_loss' => ['nullable', 'numeric', 'min:0'],
            'fees' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'user_id' => ['nullable', 'exists:users,id'],
        ]);

        // If admin is creating trade for another user
        $targetUserId = $validated['user_id'] ?? $request->user()->id;
        $user = User::findOrFail($targetUserId);

        $margin = round((float) $validated['margin'], 2);

        if ($user->wallet_balance < $margin) {
            throw ValidationException::withMessages([
                'margin' => ['Insufficient wallet balance.'],
            ]);
        }

        $trade = DB::transaction(function () use ($user, $validated, $margin) {
            $user->refresh();

            if ($user->wallet_balance < $margin) {
                throw ValidationException::withMessages([
                    'margin' => ['Insufficient wallet balance.'],
                ]);
            }

            $tradeData = array_merge($validated, ['user_id' => $user->id]);
            $trade = $this->tradingService->openTrade($user, $tradeData);

            $this->walletService->debit(
                $user,
                WalletTransaction::TYPE_TRADE_MARGIN,
                $margin,
                'Margin reserved for ' . $trade->symbol,
                $trade,
                [
                    'category' => 'trade',
                    'reference' => $trade->reference,
                ]
            );

            return $trade;
        });

        return response()->json([
            'message' => 'Trade opened successfully.',
            'data' => $trade,
        ], Response::HTTP_CREATED);
    }

    public function close(Request $request, Trade $trade): JsonResponse
    {
        abort_unless($trade->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'close_price' => ['required', 'numeric', 'min:0.00000001'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($trade->status === 'closed') {
            return response()->json([
                'message' => 'Trade already closed.',
                'data' => $trade,
            ]);
        }

        $trade = DB::transaction(function () use ($trade, $request, $validated) {
            $trade->refresh();

            $closePrice = (float) $validated['close_price'];
            $pnl = $this->tradingService->closeTrade($trade, $closePrice);
            $returnAmount = max(0, round((float) $trade->margin + $pnl, 2));

            $user = $trade->user()->lockForUpdate()->first();

            if ($returnAmount > 0) {
                $this->walletService->credit(
                    $user,
                    WalletTransaction::TYPE_TRADE_CLOSE,
                    $returnAmount,
                    'Trade closed for ' . $trade->symbol,
                    $trade,
                    [
                        'category' => 'trade',
                        'reference' => $trade->reference,
                        'close_price' => $closePrice,
                        'pnl' => $pnl,
                    ]
                );
            }

            $trade->notes = trim(($trade->notes ? $trade->notes . "\n" : '') . ($validated['notes'] ?? ''));
            $trade->save();

            return $trade;
        });

        return response()->json([
            'message' => 'Trade closed successfully.',
            'data' => $trade->fresh(),
        ]);
    }

    /**
     * Compatibility endpoint for legacy frontend paths.
     * The API routes map PUT /investor/trades/{trade} here.
     */
    public function update(Request $request, Trade $trade): JsonResponse
    {
        return $this->close($request, $trade);
    }

    public function summary(Request $request): JsonResponse
    {
        $user = $request->user();
        $openTrades = $user->trades()->open()->get();
        $closedTrades = $user->trades()->closed()->get();

        return response()->json([
            'wallet_balance' => (float) $user->wallet_balance,
            'open_positions' => $openTrades,
            'open_positions_count' => $openTrades->count(),
            'closed_positions_count' => $closedTrades->count(),
            'realized_pnl' => round($closedTrades->sum('pnl'), 2),
            'unrealized_pnl' => round($openTrades->sum(fn (Trade $trade) => $trade->calculateUnrealizedPnl()), 2),
            'margin_locked' => round($openTrades->sum('margin'), 2),
        ]);
    }
}
