<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class TransactionsSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('testing')) return;
        if (!Schema::hasTable('transactions')) return;
        if (DB::table('transactions')->count() > 0) return;

        $userIds = DB::table('users')->pluck('id')->toArray();
        if (empty($userIds)) return;

        $now = now();
        for ($i = 1; $i <= 50; $i++) {
            $userId = $userIds[array_rand($userIds)];
            DB::table('transactions')->insert([
                'user_id' => $userId,
                'type' => 'deposit',
                'amount' => rand(50, 5000),
                'fee' => 0,
                'reference' => strtoupper(Str::random(10))."-{$i}",
                'description' => 'Elion transaction',
                'method' => 'bank',
                'status' => 'completed',
                'metadata' => null,
                'admin_note' => null,
                'processed_by' => null,
                'processed_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
