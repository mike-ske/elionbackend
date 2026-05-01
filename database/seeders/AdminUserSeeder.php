<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Super Admin
        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@teslainvest.com'],
            [
                'name' => 'Platform SuperAdmin',
                'password' => Hash::make('admin123'),
                'role' => 'superadmin',
                'status' => 'active',
                'email_verified_at' => now(),
                'wallet_balance' => 0,
            ]
        );

        Role::findOrCreate('superadmin');
        $superAdmin->assignRole('superadmin');

        // Create a Standard Admin to ensure roles are distinct
        $standardAdmin = User::updateOrCreate(
            ['email' => 'staff@elioncapital.local'],
            [
                'name' => 'Elion Staff',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        Role::findOrCreate('admin');
        $standardAdmin->assignRole('admin');
    }
}