<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WatchlistItemsSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('testing')) return;
        if (!Schema::hasTable('watchlist_items')) return;
        if (DB::table('watchlist_items')->count() > 0) return;

        $userIds = DB::table('users')->pluck('id')->toArray();
        if (empty($userIds)) return;

        $symbols = ['TSLA','AAPL','GOOGL','AMZN','MSFT','NFLX','NVDA','BTC','ETH','SOL'];
        $now = now();

        foreach (range(1,50) as $i) {
            $userId = $userIds[array_rand($userIds)];
            $symbol = $symbols[array_rand($symbols)];
            DB::table('watchlist_items')->insert([
                'user_id' => $userId,
                'symbol' => $symbol,
                'name' => 'Elion ' . $symbol,
                'exchange' => 'NASDAQ',
                'sector' => 'Technology',
                'notes' => null,
                'is_active' => true,
                'metadata' => json_encode(['source' => 'seeder']),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
