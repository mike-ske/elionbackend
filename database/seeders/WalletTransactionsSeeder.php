<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class WalletTransactionsSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('testing')) return;
        if (!Schema::hasTable('wallet_transactions')) return;
        if (DB::table('wallet_transactions')->count() > 0) return;

        $userIds = DB::table('users')->pluck('id')->toArray();
        if (empty($userIds)) return;

        $now = now();
        foreach (range(1,50) as $i) {
            $userId = $userIds[array_rand($userIds)];
            $amount = rand(10, 2000);
            $balanceBefore = rand(0, 5000);
            DB::table('wallet_transactions')->insert([
                'user_id' => $userId,
                'reference' => strtoupper(Str::random(12))."-{$i}",
                'type' => 'credit',
                'category' => 'deposit',
                'status' => 'completed',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceBefore + $amount,
                'description' => 'Elion wallet transaction',
                'related_type' => null,
                'related_id' => null,
                'metadata' => null,
                'processed_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
