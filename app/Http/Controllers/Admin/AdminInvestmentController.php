<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Investment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminInvestmentController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Investment::query()->with(['user', 'plan'])->latest()->paginate(20));
    }

    public function show(Investment $investment): JsonResponse
    {
        return response()->json(['data' => $investment->load('user','plan','positions')]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'plan_id' => 'required|exists:investment_plans,id',
            'amount' => 'required|numeric|min:0',
            'status' => 'nullable|string|in:active,completed,cancelled',
        ]);

        $investment = Investment::create([
            'user_id' => $data['user_id'],
            'plan_id' => $data['plan_id'],
            'amount' => $data['amount'],
            'status' => $data['status'] ?? 'active',
            'start_date' => now(),
        ]);

        return response()->json(['message' => 'Investment created.', 'data' => $investment->load('user', 'plan')], 201);
    }

    public function update(Request $request, Investment $investment): JsonResponse
    {
        $data = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'plan_id' => 'nullable|exists:investment_plans,id',
            'amount' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|in:active,completed,cancelled,closed',
            'daily_return' => 'nullable|numeric',
            'total_earned' => 'nullable|numeric',
        ]);

        $investment->update($data);

        return response()->json(['message' => 'Investment updated.', 'data' => $investment->fresh()]);
    }

    public function close(Request $request, Investment $investment): JsonResponse
    {
        $investment->update(['status' => 'closed']);
        return response()->json(['message' => 'Investment closed', 'data' => $investment->fresh()]);
    }

    public function destroy(Investment $investment): JsonResponse
    {
        $investment->delete();
        return response()->json(['message' => 'Investment deleted.']);
    }
}
