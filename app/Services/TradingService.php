<?php

namespace App\Services;

use App\Models\Trade;
use App\Models\User;
use Illuminate\Support\Str;
use RuntimeException;

class TradingService
{
    public function openTrade(User $user, array $data): Trade
    {
        $entryPrice = (float) ($data['entry_price'] ?? 0);
        if ($entryPrice <= 0) {
            throw new RuntimeException('Entry price must be greater than zero.');
        }

        $margin = round((float) $data['margin'], 2);
        if ($margin <= 0) {
            throw new RuntimeException('Margin must be greater than zero.');
        }

        $leverage = max((float) ($data['leverage'] ?? 1), 1);
        $quantity = round(($margin * $leverage) / $entryPrice, 8);

        return Trade::create([
            'user_id' => $user->id,
            'reference' => $data['reference'] ?? $this->reference(),
            'symbol' => strtoupper($data['symbol']),
            'side' => $data['side'] ?? 'buy',
            'status' => 'open',
            'quantity' => $quantity,
            'margin' => $margin,
            'leverage' => $leverage,
            'entry_price' => $entryPrice,
            'current_price' => (float) ($data['current_price'] ?? $entryPrice),
            'take_profit' => $data['take_profit'] ?? null,
            'stop_loss' => $data['stop_loss'] ?? null,
            'fees' => round((float) ($data['fees'] ?? 0), 2),
            'pnl' => 0,
            'opened_at' => now(),
            'notes' => $data['notes'] ?? null,
            'metadata' => $data['metadata'] ?? [],
        ]);
    }

    public function closeTrade(Trade $trade, float $closePrice): float
    {
        return $trade->closeAtPrice($closePrice);
    }

    public function reference(): string
    {
        return 'TRD-' . Str::upper(Str::random(10)) . '-' . now()->format('ymdHis');
    }
}