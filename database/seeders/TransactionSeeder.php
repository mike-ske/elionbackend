<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'user@teslainvest.local')->first();

        if (! $user) {
            return;
        }

        $transactions = [
            [
                'reference' => 'DEP-SEE001',
                'type' => 'deposit',
                'amount' => 12000,
                'description' => 'Wire transfer received',
                'method' => 'bank',
                'status' => 'approved',
            ],
            [
                'reference' => 'WDL-SEE002',
                'type' => 'withdrawal',
                'amount' => 1500,
                'description' => 'USDT payout request',
                'method' => 'crypto',
                'status' => 'processing',
            ],
            [
                'reference' => 'RET-SEE003',
                'type' => 'return',
                'amount' => 220,
                'description' => 'Daily investment credit',
                'method' => 'internal',
                'status' => 'approved',
            ],
        ];

        foreach ($transactions as $transaction) {
            Transaction::updateOrCreate(
                ['reference' => $transaction['reference']],
                [
                    'user_id' => $user->id,
                    'fee' => 0,
                    'metadata' => [],
                    ...$transaction,
                ]
            );
        }
    }
}
