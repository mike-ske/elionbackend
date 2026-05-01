<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MarketAlert;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMarketAlertController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(MarketAlert::with('user')->latest()->paginate(50));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'symbol' => ['required', 'string', 'max:30'],
            'alert_type' => ['required', 'in:above,below,cross,change'],
            'target_price' => ['nullable', 'numeric', 'min:0'],
            'current_price' => ['nullable', 'numeric', 'min:0'],
            'channel' => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', 'in:active,paused,resolved,cancelled'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $alert = MarketAlert::create([
            ...$validated,
            'symbol' => strtoupper($validated['symbol']),
            'status' => $validated['status'] ?? 'active',
            'channel' => $validated['channel'] ?? 'app',
        ]);

        return response()->json(['message' => 'Alert created successfully.', 'data' => $alert->load('user')], Response::HTTP_CREATED);
    }

    public function show(MarketAlert $marketAlert): JsonResponse
    {
        return response()->json(['data' => $marketAlert->load('user')]);
    }

    public function update(Request $request, MarketAlert $marketAlert): JsonResponse
    {
        $validated = $request->validate([
            'symbol' => ['sometimes', 'string', 'max:30'],
            'alert_type' => ['sometimes', 'in:above,below,cross,change'],
            'target_price' => ['nullable', 'numeric', 'min:0'],
            'current_price' => ['nullable', 'numeric', 'min:0'],
            'channel' => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', 'in:active,paused,resolved,cancelled'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        if (isset($validated['symbol'])) {
            $validated['symbol'] = strtoupper($validated['symbol']);
        }

        $marketAlert->update($validated);

        return response()->json(['message' => 'Alert updated successfully.', 'data' => $marketAlert->fresh('user')]);
    }

    public function destroy(MarketAlert $marketAlert): JsonResponse
    {
        $marketAlert->delete();

        return response()->json(['message' => 'Alert deleted successfully.']);
    }
}
