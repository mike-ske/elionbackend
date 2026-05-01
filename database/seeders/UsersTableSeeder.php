<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('testing')) {
            return;
        }

        if (DB::table('users')->count() === 0) {
            $now = now();
            DB::table('users')->insert([
                [
                    'name' => 'Elion Admin',
                    'email' => 'admin@teslainvest.com',
                    'password' => bcrypt('admin123'),
                    'email_verified_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Elion User',
                    'email' => 'user@elioncapital.local',
                    'password' => bcrypt('password'),
                    'email_verified_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }
    }
}
