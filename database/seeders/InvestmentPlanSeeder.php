<?php

namespace Database\Seeders;

use App\Models\InvestmentPlan;
use Illuminate\Database\Seeder;

class InvestmentPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            ['name' => 'Starter', 'min_amount' => 500, 'max_amount' => 4999.99, 'roi_percent' => 12, 'lock_days' => 30, 'withdrawal_frequency' => 'monthly', 'display_order' => 1],
            ['name' => 'Growth', 'min_amount' => 5000, 'max_amount' => 49999.99, 'roi_percent' => 22, 'lock_days' => 60, 'withdrawal_frequency' => 'bi-weekly', 'display_order' => 2],
            ['name' => 'Institutional', 'min_amount' => 50000, 'max_amount' => null, 'roi_percent' => 35, 'lock_days' => 90, 'withdrawal_frequency' => 'weekly', 'display_order' => 3],
        ];

        foreach ($plans as $plan) {
            InvestmentPlan::updateOrCreate(['name' => $plan['name']], $plan);
        }
    }
}
