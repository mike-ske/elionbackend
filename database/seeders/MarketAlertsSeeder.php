<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MarketAlertsSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('testing')) return;
        if (!Schema::hasTable('market_alerts')) return;
        if (DB::table('market_alerts')->count() > 0) return;

        $userIds = DB::table('users')->pluck('id')->toArray();
        if (empty($userIds)) return;

        $symbols = ['TSLA','AAPL','BTC','ETH','NVDA'];
        $now = now();
        foreach (range(1,50) as $i) {
            $candidate = [
                'user_id' => $userIds[array_rand($userIds)],
                'symbol' => $symbols[array_rand($symbols)],
                'alert_type' => 'above',
                'target_price' => rand(100,1000),
                'channel' => 'app',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ];

            $data = [];
            foreach ($candidate as $k => $v) {
                if (Schema::hasColumn('market_alerts', $k)) $data[$k] = $v;
            }
            if ($data) DB::table('market_alerts')->insert($data);
        }
    }
}
