<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class WithdrawalRequestsSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('testing')) return;
        if (!Schema::hasTable('withdrawal_requests')) return;
        if (DB::table('withdrawal_requests')->count() > 0) return;

        $userIds = DB::table('users')->pluck('id')->toArray();
        if (empty($userIds)) return;

        $now = now();
        foreach (range(1,50) as $i) {
            $userId = $userIds[array_rand($userIds)];
            DB::table('withdrawal_requests')->insert([
                'user_id' => $userId,
                'amount' => rand(20, 2000),
                'method' => 'crypto',
                'destination' => 'elion_wallet_'.Str::random(8),
                'status' => 'pending',
                'reference' => 'WDR'.time().$i,
                'notes' => null,
                'admin_notes' => null,
                'requested_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
