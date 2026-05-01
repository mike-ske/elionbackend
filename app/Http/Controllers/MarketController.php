<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;

class MarketController extends Controller
{
    public function show(): JsonResponse
    {
        return $this->symbol('TSLA');
    }

    public function prices(): JsonResponse
    {
        $symbols = request()->query('symbols', 'TSLA,AAPL,MSFT,GOOGL,AMZN,NVDA,META');
        $symbolList = explode(',', $symbols);

        $prices = [];
        foreach ($symbolList as $symbol) {
            $prices[] = $this->quoteForSymbol(trim($symbol));
        }

        return response()->json(['data' => $prices]);
    }

    public function symbol(string $symbol): JsonResponse
    {
        $s = strtoupper(trim($symbol));

        return response()->json($this->quoteForSymbol($s));
    }

    protected function quoteForSymbol(string $symbol): array
    {
        $s = strtoupper(trim($symbol ?: 'TSLA'));

        if (!in_array($s, ['BTC', 'ETH', 'SOL'], true)) {
            $quote = $this->stooqQuote($s);
            if ($quote) {
                return $quote;
            }
        }

        $basePrice = match ($s) {
            'TSLA' => 214.60,
            'AAPL' => 198.45,
            'MSFT' => 425.22,
            'GOOGL' => 175.98,
            'AMZN' => 178.15,
            'NVDA' => 892.10,
            'META' => 505.68,
            'BTC' => 67245.00,
            'ETH' => 3542.18,
            'SOL' => 145.32,
            default => 100.00,
        };

        $open = $basePrice - (mt_rand(0, 500) / 100);
        $price = $basePrice + (mt_rand(-200, 200) / 100);

        return [
            'symbol' => $s,
            'ticker' => $s,
            'price' => $price,
            'change' => sprintf('%+.2f%%', $open > 0 ? (($price - $open) / $open) * 100 : 0),
            'change_24h' => (mt_rand(-500, 800) / 100),
            'asset_class' => in_array($s, ['BTC', 'ETH', 'SOL']) ? 'crypto' : 'stocks',
            'open' => $open,
            'close' => $price,
        ];
    }

    protected function stooqQuote(string $symbol): ?array
    {
        try {
            $response = Http::timeout(8)->get('https://stooq.com/q/l/', [
                's' => strtolower($symbol) . '.us',
                'f' => 'sd2t2ohlcv',
                'h' => '',
                'e' => 'json',
            ]);

            $item = $response->json('symbols.0');
            if (!$response->successful() || !$item || ($item['close'] ?? 'N/D') === 'N/D') {
                return null;
            }

            $open = (float) ($item['open'] ?? 0);
            $close = (float) ($item['close'] ?? 0);
            $change = $open > 0 ? (($close - $open) / $open) * 100 : 0;

            return [
                'symbol' => $symbol,
                'ticker' => $symbol,
                'price' => round($close, 2),
                'change' => sprintf('%+.2f%%', $change),
                'change_24h' => round($change, 2),
                'asset_class' => 'stocks',
                'open' => round($open, 2),
                'close' => round($close, 2),
                'volume' => (int) ($item['volume'] ?? 0),
                'provider' => 'stooq',
                'timestamp' => trim(($item['date'] ?? '') . ' ' . ($item['time'] ?? '')),
            ];
        } catch (\Throwable) {
            return null;
        }
    }
}
