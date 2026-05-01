<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PositionsSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('testing')) return;
        if (!Schema::hasTable('positions')) return;
        if (DB::table('positions')->count() > 0) return;

        $userIds = DB::table('users')->pluck('id')->toArray();
        if (empty($userIds)) return;

        $investmentIds = Schema::hasTable('investments') ? DB::table('investments')->pluck('id')->toArray() : [];

        $symbols = ['TSLA','AAPL','GOOGL','AMZN','MSFT'];
        $now = now();

        foreach (range(1,50) as $i) {
            $userId = $userIds[array_rand($userIds)];
            $symbol = $symbols[array_rand($symbols)];

            $candidate = [
                'user_id' => $userId,
                'symbol' => $symbol,
                'investment_id' => !empty($investmentIds) ? $investmentIds[array_rand($investmentIds)] : null,
                'side' => $i % 2 === 0 ? 'buy' : 'sell',
                'size' => rand(1,1000),
                'entry_price' => rand(1000,10000) / 100,
                'current_price' => null,
                'pnl' => 0,
                'status' => 'open',
                'metadata' => json_encode(['source' => 'seeder']),
                'created_at' => $now,
                'updated_at' => $now,
            ];

            $data = [];
            foreach ($candidate as $k => $v) {
                if (Schema::hasColumn('positions', $k)) $data[$k] = $v;
            }
            if ($data) DB::table('positions')->insert($data);
        }
    }
}
