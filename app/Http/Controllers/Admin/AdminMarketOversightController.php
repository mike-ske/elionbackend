<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MarketAlert;
use App\Models\User;
use App\Models\WatchlistItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminMarketOversightController extends Controller
{
    public function alerts(): JsonResponse
    {
        return response()->json(MarketAlert::with('user')->latest()->paginate(50));
    }

    public function watchlists(): JsonResponse
    {
        return response()->json(WatchlistItem::with('user')->latest()->paginate(50));
    }

    public function addToAllWatchlists(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'symbol' => ['required', 'string', 'max:30'],
            'name' => ['nullable', 'string', 'max:255'],
            'exchange' => ['nullable', 'string', 'max:100'],
            'sector' => ['nullable', 'string', 'max:100'],
        ]);

        $symbol = strtoupper($validated['symbol']);
        $count = 0;

        User::query()
            ->where(function ($query) {
                $query->whereNull('role')->orWhere('role', 'user');
            })
            ->chunkById(100, function ($users) use ($validated, $symbol, &$count) {
                foreach ($users as $user) {
                    WatchlistItem::updateOrCreate(
                        ['user_id' => $user->id, 'symbol' => $symbol],
                        [
                            'name' => $validated['name'] ?? $symbol,
                            'exchange' => $validated['exchange'] ?? 'NASDAQ',
                            'sector' => $validated['sector'] ?? 'Tesla',
                            'is_active' => true,
                        ]
                    );
                    $count++;
                }
            });

        return response()->json([
            'message' => 'Symbol added to user watchlists.',
            'data' => ['symbol' => $symbol, 'users_updated' => $count],
        ]);
    }
}
