<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InvestmentPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminPlanController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(InvestmentPlan::query()->orderBy('order_index')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'min_amount' => 'nullable|numeric|min:0',
            'max_amount' => 'nullable|numeric|min:0',
            'roi_percent' => 'nullable|numeric|min:0',
            'lock_days' => 'nullable|integer|min:1',
            'withdrawal_frequency' => 'nullable|string|in:daily,weekly,monthly,maturity',
            'risk_level' => 'nullable|string',
            'active' => 'nullable|boolean',
            'order_index' => 'nullable|integer',
        ]);

        // enforce maximum of 30 plans
        $plansCount = InvestmentPlan::count();
        if ($plansCount >= 30) {
            return response()->json(['message' => 'Maximum number of investment plans reached (30).'], 422);
        }

        $plan = InvestmentPlan::create($data);
        // ensure slug is set when not provided
        if (empty($plan->slug)) {
            $plan->makeSlug();
            $plan->save();
        }

        return response()->json(['message' => 'Plan created.', 'data' => $plan], 201);
    }

    public function update(Request $request, InvestmentPlan $plan): JsonResponse
    {
        $data = $request->validate([
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'min_amount' => 'nullable|numeric|min:0',
            'max_amount' => 'nullable|numeric|min:0',
            'roi_percent' => 'nullable|numeric|min:0',
            'lock_days' => 'nullable|integer|min:1',
            'withdrawal_frequency' => 'nullable|string|in:daily,weekly,monthly,maturity',
            'risk_level' => 'nullable|string',
            'active' => 'nullable|boolean',
            'order_index' => 'nullable|integer',
        ]);

        $plan->update($data);

        if (array_key_exists('name', $data) && empty($plan->slug)) {
            $plan->makeSlug();
            $plan->save();
        }

        return response()->json(['message' => 'Plan updated.', 'data' => $plan]);
    }

    public function duplicate(InvestmentPlan $plan): JsonResponse
    {
        $newPlan = $plan->replicate();
        $newPlan->name = $plan->name . ' (Copy)';
        $newPlan->slug = null; // Forces recalculation
        $newPlan->active = false;
        $newPlan->save();
        $newPlan->makeSlug();
        $newPlan->save();

        return response()->json(['message' => 'Plan duplicated.', 'data' => $newPlan], 201);
    }

    public function stats(InvestmentPlan $plan): JsonResponse
    {
        return response()->json([
            'total_investors' => $plan->investments()->distinct('user_id')->count(),
            'active_investments' => $plan->investments()->where('status', 'active')->count(),
            'total_invested' => $plan->investments()->sum('amount'),
            'total_payouts' => $plan->investments()->sum('profit'),
        ]);
    }

    public function destroy(InvestmentPlan $plan): JsonResponse
    {
        $plan->delete();

        return response()->json(['message' => 'Plan deleted.']);
    }
}
