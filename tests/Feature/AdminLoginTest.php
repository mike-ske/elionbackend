<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_when_role_column_marks_account_as_admin(): void
    {
        User::factory()->create([
            'name' => 'Platform SuperAdmin',
            'email' => 'admin@teslainvest.com',
            'password' => Hash::make('admin123'),
            'role' => 'superadmin',
            'status' => 'active',
        ]);

        $response = $this->postJson('/api/auth/admin/login', [
            'email' => 'admin@teslainvest.com',
            'password' => 'admin123',
        ]);

        $response
            ->assertOk()
            ->assertJsonStructure(['token', 'user' => ['id', 'email', 'role']]);
    }
}
