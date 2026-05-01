<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class NotificationsSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('testing')) return;
        if (!Schema::hasTable('notifications')) return;
        if (DB::table('notifications')->count() > 0) return;

        $userIds = DB::table('users')->pluck('id')->toArray();
        if (empty($userIds)) return;

        $now = now();
        for ($i = 1; $i <= 50; $i++) {
            $userId = $userIds[array_rand($userIds)];
            DB::table('notifications')->insert([
                'id' => (string) Str::uuid(),
                'type' => 'App\\Notifications\\GenericSystemNotification',
                'notifiable_type' => 'App\\Models\\User',
                'notifiable_id' => $userId,
                'data' => json_encode(['message' => "Elion notification {$i}"]),
                'read_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
