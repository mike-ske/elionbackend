<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FiveUsersSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('testing')) {
            return;
        }

        $now = now();

        $users = [
            ['name' => 'Elion User One', 'email' => 'user1@elioncapital.local', 'password' => 'password1'],
            ['name' => 'Elion User Two', 'email' => 'user2@elioncapital.local', 'password' => 'password2'],
            ['name' => 'Elion User Three', 'email' => 'user3@elioncapital.local', 'password' => 'password3'],
            ['name' => 'Elion User Four', 'email' => 'user4@elioncapital.local', 'password' => 'password4'],
            ['name' => 'Elion User Five', 'email' => 'user5@elioncapital.local', 'password' => 'password5'],
        ];

        foreach ($users as $u) {
            DB::table('users')->updateOrInsert(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    // hash the password so DB stores bcrypt
                    'password' => bcrypt($u['password']),
                    'email_verified_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
