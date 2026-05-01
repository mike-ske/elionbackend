<?php

namespace App\Services;

use App\Models\Investment;
use App\Models\InvestmentPlan;
use App\Models\User;
use Illuminate\Support\Str;
use RuntimeException;

class InvestmentService
{
    public function createInvestment(User $user, InvestmentPlan $plan, float $amount, array $data = []): Investment
    {
        if (!$plan->active) {
            throw new RuntimeException('This investment plan is not active.');
        }

        if ($amount < (float) $plan->min_amount) {
            throw new RuntimeException('Investment amount is below the minimum for this plan.');
        }

        if (!is_null($plan->max_amount) && $amount > (float) $plan->max_amount) {
            throw new RuntimeException('Investment amount exceeds the plan maximum.');
        }

        $expectedReturn = $plan->estimatedReturn($amount);
        $profit = round($expectedReturn - $amount, 2);

        return Investment::create([
            'user_id' => $user->id,
            'investment_plan_id' => $plan->id,
            'reference' => $data['reference'] ?? $this->reference(),
            'amount' => round($amount, 2),
            'expected_return' => $expectedReturn,
            'profit' => $profit,
            'status' => $data['status'] ?? 'active',
            'started_at' => $data['started_at'] ?? now(),
            'matures_at' => $data['matures_at'] ?? now()->addDays((int) $plan->duration_days),
            'auto_reinvest' => (bool) ($data['auto_reinvest'] ?? false),
            'notes' => $data['notes'] ?? null,
            'plan_snapshot' => $data['plan_snapshot'] ?? $plan->toArray(),
        ]);
    }

    public function completeInvestment(Investment $investment): float
    {
        $investment->status = 'completed';
        $investment->completed_at = now();

        return (float) $investment->profit;
    }

    public function reference(): string
    {
        return 'INV-' . Str::upper(Str::random(10)) . '-' . now()->format('ymdHis');
    }
}