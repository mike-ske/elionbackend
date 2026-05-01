<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminNotesSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('testing')) return;
        if (!Schema::hasTable('admin_notes')) return;
        if (DB::table('admin_notes')->count() > 0) return;

        $userIds = DB::table('users')->pluck('id')->toArray();
        if (empty($userIds)) return;

        // pick the first user as admin
        $adminId = $userIds[0];

        $now = now();
        for ($i = 1; $i <= 50; $i++) {
            $userId = $userIds[array_rand($userIds)];
            DB::table('admin_notes')->insert([
                'admin_id' => $adminId,
                'user_id' => $userId,
                'note' => "Elion admin note {$i}",
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
