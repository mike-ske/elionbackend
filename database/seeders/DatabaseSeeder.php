<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Core demo seeders (idempotent and skipped during testing)
        $this->call([
            AdminUserSeeder::class,
            UsersTableSeeder::class,
            BankDetailsSeeder::class,
            InvestmentPlansSeeder::class,
            UploadsSeeder::class,
            DepositsSeeder::class,
            SignalsSeeder::class,
            KycVerificationsSeeder::class,
            PositionsSeeder::class,
            TradesSeeder::class,
            TransactionsSeeder::class,
            TransfersSeeder::class,
            NotificationsSeeder::class,
            AdminNotesSeeder::class,
            ActivityLogSeeder::class,
            WalletTransactionsSeeder::class,
            WithdrawalRequestsSeeder::class,
            WatchlistItemsSeeder::class,
            MarketAlertsSeeder::class,
        ]);

        // Call optional existing seeders if they exist in the project
        $optional = [
            'InvestmentPlanSeeder',
            'SignalSeeder',
            'TransactionSeeder',
        ];

        foreach ($optional as $seedClass) {
            $fqcn = "Database\\Seeders\\{$seedClass}";
            if (class_exists($fqcn)) {
                $this->call([$fqcn]);
            }
        }
    }
}
