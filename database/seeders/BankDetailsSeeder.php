<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BankDetailsSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('testing')) {
            return;
        }

        if (!Schema::hasTable('bank_details')) {
            return;
        }

        if (DB::table('bank_details')->count() === 0) {
            $data = [
                'bank_name' => 'Elion Bank',
                'account_name' => 'Elion Capital Holdings',
                'account_number' => '1112223334',
            ];

            if (Schema::hasColumn('bank_details', 'routing_number')) {
                $data['routing_number'] = '110000000';
            }

            if (Schema::hasColumn('bank_details', 'iban')) {
                $data['iban'] = null;
            }

                if (Schema::hasColumn('bank_details', 'swift')) {
                    $data['swift'] = 'ELIONUS33';
                } elseif (Schema::hasColumn('bank_details', 'swift_code')) {
                    $data['swift_code'] = 'ELIONUS33';
                }

            if (Schema::hasColumn('bank_details', 'country')) {
                $data['country'] = 'US';
            }

            if (Schema::hasColumn('bank_details', 'active')) {
                $data['active'] = true;
            }

            if (Schema::hasColumn('bank_details', 'created_at')) {
                $data['created_at'] = now();
            }

            if (Schema::hasColumn('bank_details', 'updated_at')) {
                $data['updated_at'] = now();
            }

            DB::table('bank_details')->insert($data);
        }
    }
}
