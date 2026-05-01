<?php

namespace Tests\Feature;

use App\Models\Investment;
use App\Models\InvestmentPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvestmentFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_investment_and_wallet_is_debited()
    {
        // Arrange: create a plan and a user with sufficient wallet balance
        $plan = InvestmentPlan::factory()->create([
            'name' => 'Test Plan',
            'duration_days' => 30,
            'min_amount' => 100,
            'max_amount' => 100000,
            'roi_percent' => 10,
            'daily_profit_percent' => 0.33,
        ]);

        $user = User::factory()->create([
            'wallet_balance' => 5000,
        ]);

        $this->actingAs($user, 'sanctum');

        // Act: open an investment
        $response = $this->postJson('/api/investments', [
            'investment_plan_id' => $plan->id,
            'amount' => 1200,
            'auto_reinvest' => false,
        ]);

        // Assert: response created and investment exists
        $response->assertStatus(201);
        $this->assertDatabaseHas('investments', [
            'user_id' => $user->id,
            'investment_plan_id' => $plan->id,
            'amount' => 1200,
        ]);

        // Wallet should be debited
        $user->refresh();
        $this->assertEquals(5000 - 1200, (float) $user->wallet_balance);
    }
}
