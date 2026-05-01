<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\InvestmentPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InvestmentPlanController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $plans = InvestmentPlan::query()
            ->active()
            ->orderBy('order_index')
            ->orderBy('min_amount')
            ->get();

        return response()->json([
            'data' => $plans,
        ]);
    }

    public function show(InvestmentPlan $plan): JsonResponse
    {
        return response()->json([
            'data' => $plan->loadCount('investments'),
        ]);
    }
}