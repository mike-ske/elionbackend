<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\WatchlistItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WatchlistController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json(
            $request->user()->watchlistItems()->latest()->paginate(20)
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'symbol' => ['required', 'string', 'max:30'],
            'name' => ['nullable', 'string', 'max:255'],
            'exchange' => ['nullable', 'string', 'max:100'],
            'sector' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $item = $request->user()->watchlistItems()->updateOrCreate(
            ['symbol' => strtoupper($validated['symbol'])],
            [
                'name' => $validated['name'] ?? null,
                'exchange' => $validated['exchange'] ?? null,
                'sector' => $validated['sector'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'is_active' => $validated['is_active'] ?? true,
            ]
        );

        return response()->json([
            'message' => 'Watchlist item saved successfully.',
            'data' => $item,
        ], Response::HTTP_CREATED);
    }

    public function update(Request $request, WatchlistItem $watchlistItem): JsonResponse
    {
        abort_unless($watchlistItem->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'exchange' => ['nullable', 'string', 'max:100'],
            'sector' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $watchlistItem->update($validated);

        return response()->json([
            'message' => 'Watchlist item updated successfully.',
            'data' => $watchlistItem,
        ]);
    }

    public function destroy(Request $request, WatchlistItem $watchlistItem): JsonResponse
    {
        abort_unless($watchlistItem->user_id === $request->user()->id, 403);

        $watchlistItem->delete();

        return response()->json([
            'message' => 'Watchlist item deleted successfully.',
        ]);
    }
}