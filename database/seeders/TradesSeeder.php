<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TradesSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('testing')) return;
        if (!Schema::hasTable('trades')) return;
        if (DB::table('trades')->count() > 0) return;

        $userIds = DB::table('users')->pluck('id')->toArray();
        if (empty($userIds)) return;

        $symbols = ['TSLA','AAPL','GOOGL','AMZN','MSFT'];
        $now = now();

        foreach (range(1,50) as $i) {
            $userId = $userIds[array_rand($userIds)];
            $symbol = $symbols[array_rand($symbols)];

            $candidate = [
                'user_id' => $userId,
                'reference' => 'ELION-TR-' . uniqid(),
                'symbol' => $symbol,
                'side' => (rand(0,1) ? 'buy' : 'sell'),
                'status' => 'open',
                'quantity' => rand(1,100),
                'margin' => rand(10,1000),
                'leverage' => 1,
                'entry_price' => rand(10,1000),
                'current_price' => null,
                'fees' => 0,
                'pnl' => 0,
                'opened_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            $data = [];
            foreach ($candidate as $k => $v) {
                if (Schema::hasColumn('trades', $k)) $data[$k] = $v;
            }
            if ($data) DB::table('trades')->insert($data);
        }
    }
}
