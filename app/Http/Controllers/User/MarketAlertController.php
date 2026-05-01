<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\MarketAlert;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MarketAlertController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json(
            $request->user()->marketAlerts()->latest()->paginate(20)
        );
    }

    public function show(Request $request, MarketAlert $marketAlert): JsonResponse
    {
        abort_unless($marketAlert->user_id === $request->user()->id, 403);

        return response()->json([
            'data' => $marketAlert,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'symbol' => ['required', 'string', 'max:30'],
            'alert_type' => ['required', 'in:above,below,cross,change'],
            'target_price' => ['nullable', 'numeric', 'min:0'],
            'current_price' => ['nullable', 'numeric', 'min:0'],
            'channel' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $alert = $request->user()->marketAlerts()->create([
            'symbol' => strtoupper($validated['symbol']),
            'alert_type' => $validated['alert_type'],
            'target_price' => $validated['target_price'] ?? null,
            'current_price' => $validated['current_price'] ?? null,
            'channel' => $validated['channel'] ?? 'app',
            'status' => 'active',
            'notes' => $validated['notes'] ?? null,
        ]);

        return response()->json([
            'message' => 'Alert created successfully.',
            'data' => $alert,
        ], Response::HTTP_CREATED);
    }

    public function update(Request $request, MarketAlert $marketAlert): JsonResponse
    {
        abort_unless($marketAlert->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'alert_type' => ['sometimes', 'in:above,below,cross,change'],
            'target_price' => ['nullable', 'numeric', 'min:0'],
            'current_price' => ['nullable', 'numeric', 'min:0'],
            'channel' => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', 'in:active,paused,resolved,cancelled'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $marketAlert->update($validated);

        return response()->json([
            'message' => 'Alert updated successfully.',
            'data' => $marketAlert,
        ]);
    }

    public function destroy(Request $request, MarketAlert $marketAlert): JsonResponse
    {
        abort_unless($marketAlert->user_id === $request->user()->id, 403);

        $marketAlert->delete();

        return response()->json([
            'message' => 'Alert deleted successfully.',
        ]);
    }
}