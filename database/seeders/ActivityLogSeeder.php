<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ActivityLogSeeder extends Seeder
{
    public function run(): void
    {
        // activity log may be in separate connection, be conservative
        if (app()->environment('testing')) return;
        $table = config('activitylog.table_name', 'activity_log');
        if (!Schema::hasTable($table)) return;
        if (DB::table($table)->count() > 0) return;

        $now = now();
        for ($i = 1; $i <= 50; $i++) {
            DB::table($table)->insert([
                'log_name' => 'elion',
                'description' => "Elion activity {$i}",
                'properties' => json_encode([]),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
