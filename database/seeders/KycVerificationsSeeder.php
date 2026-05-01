<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KycVerificationsSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('testing')) return;
        if (!Schema::hasTable('kyc_verifications')) return;
        if (DB::table('kyc_verifications')->count() > 0) return;

        $userIds = DB::table('users')->pluck('id')->toArray();
        if (empty($userIds)) return;

        $now = now();
        for ($i = 1; $i <= 50; $i++) {
            $userId = $userIds[array_rand($userIds)];
            DB::table('kyc_verifications')->insert([
                'user_id' => $userId,
                'id_type' => 'passport',
                'id_front' => 'elion/id_front_'.$i.'.jpg',
                'id_back' => null,
                'selfie' => 'elion/selfie_'.$i.'.jpg',
                'status' => $i % 5 === 0 ? 'rejected' : 'approved',
                'rejection_reason' => $i % 5 === 0 ? 'Blurry image' : null,
                'reviewed_by' => null,
                'reviewed_at' => $i % 5 === 0 ? $now : null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
