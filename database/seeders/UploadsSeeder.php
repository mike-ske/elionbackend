<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UploadsSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('testing')) {
            return;
        }

        if (!Schema::hasTable('uploads')) {
            return;
        }

        if (DB::table('uploads')->count() === 0 && Schema::hasTable('users')) {
            $userId = DB::table('users')->value('id');
            if ($userId) {
                DB::table('uploads')->insert([
                    'user_id' => $userId,
                    'provider' => 'cloudinary',
                    'public_id' => 'elion/verification/id-1',
                    'url' => 'https://res.cloudinary.com/elion/image/upload/v1/elion.jpg',
                    'type' => 'identity',
                    'status' => 'approved',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
