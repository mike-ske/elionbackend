<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DepositsSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('testing')) {
            return;
        }

        if (!Schema::hasTable('deposits')) {
            return;
        }

    if (DB::table('deposits')->count() === 0) {
        $userId = DB::table('users')->where('email', 'user@elioncapital.local')->value('id') ?: DB::table('users')->value('id');
            if ($userId) {
                DB::table('deposits')->insert([
                    'user_id' => $userId,
                    'amount' => 500.00,
                    'currency' => 'USD',
                    'method' => 'bank',
                    'status' => 'completed',
            'external_id' => 'ELION-DEP-1',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
