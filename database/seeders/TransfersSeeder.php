<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TransfersSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('testing')) return;
        if (!Schema::hasTable('transfers')) return;
        if (DB::table('transfers')->count() > 0) return;

        $userIds = DB::table('users')->pluck('id')->toArray();
        if (count($userIds) < 2) return;

        $now = now();
        for ($i = 1; $i <= 50; $i++) {
            $sender = $userIds[array_rand($userIds)];
            $receiver = $sender;
            while ($receiver === $sender) {
                $receiver = $userIds[array_rand($userIds)];
            }

            DB::table('transfers')->insert([
                'sender_id' => $sender,
                'receiver_id' => $receiver,
                'amount' => rand(10, 2000),
                'note' => 'Elion transfer',
                'reference' => 'TRF'.now()->timestamp.$i,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
