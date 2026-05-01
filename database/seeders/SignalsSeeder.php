<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SignalsSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('testing')) return;
        if (!Schema::hasTable('signals')) return;
        if (DB::table('signals')->count() > 0) return;

        $now = now();
        for ($i = 1; $i <= 50; $i++) {
            DB::table('signals')->insert([
                'title' => "Signal #{$i}",
                'asset' => 'TSLA',
                'direction' => $i % 2 === 0 ? 'long' : 'short',
                'strength' => ['weak','moderate','strong'][array_rand([0,1,2])],
                'description' => "Elion signal {$i}",
                'expiry_at' => $now->copy()->addDays(rand(1,30)),
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
