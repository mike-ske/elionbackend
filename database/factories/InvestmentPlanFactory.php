<?php

namespace Database\Factories;

use App\Models\InvestmentPlan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\InvestmentPlan>
 */
class InvestmentPlanFactory extends Factory
{
    protected $model = InvestmentPlan::class;

    public function definition(): array
    {
        $name = 'TSLA ' . fake()->randomElement(['Growth', 'Income', 'Aggressive', 'Balanced']) . ' Plan';

        return [
            'code' => 'TSLA-' . Str::upper(Str::random(6)),
            'slug' => Str::slug($name . '-' . Str::random(4)),
            'name' => $name,
            'subtitle' => 'Tesla-focused investment plan',
            'description' => fake()->sentence(12),
            'lock_days' => fake()->randomElement([30, 60, 90, 180, 365]),
            'withdrawal_frequency' => 'maturity',
            'status' => 'active',
            'min_amount' => 100,
            'max_amount' => 100000,
            'roi_percent' => fake()->randomFloat(2, 5, 25),
            'daily_profit_percent' => fake()->randomFloat(2, 0.1, 1.5),
            'featured' => false,
            'active' => true,
            'risk_level' => fake()->randomElement(['low', 'medium', 'high']),
            'category' => 'tesla',
            'icon' => 'TSLA',
            'order_index' => 0,
        ];
    }
}
