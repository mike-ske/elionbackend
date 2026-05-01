<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bank_details', function (Blueprint $table): void {
            if (!Schema::hasColumn('bank_details', 'swift')) {
                $table->string('swift')->nullable()->after('iban');
            }
            if (!Schema::hasColumn('bank_details', 'active')) {
                $table->boolean('active')->default(true)->after('country');
            }
        });

        Schema::table('investment_plans', function (Blueprint $table): void {
            if (!Schema::hasColumn('investment_plans', 'withdrawal_frequency')) {
                $table->string('withdrawal_frequency')->default('maturity')->after('lock_days');
            }
            if (!Schema::hasColumn('investment_plans', 'daily_profit_percent')) {
                $table->decimal('daily_profit_percent', 8, 2)->default(0)->after('roi_percent');
            }
            if (!Schema::hasColumn('investment_plans', 'active')) {
                $table->boolean('active')->default(true)->after('status');
            }
            if (!Schema::hasColumn('investment_plans', 'order_index')) {
                $table->unsignedInteger('order_index')->default(0)->after('display_order');
            }
            if (!Schema::hasColumn('investment_plans', 'risk_level')) {
                $table->string('risk_level')->nullable()->after('active');
            }
            if (!Schema::hasColumn('investment_plans', 'metadata')) {
                $table->json('metadata')->nullable();
            }
        });

        if (Schema::hasColumn('bank_details', 'is_active') && Schema::hasColumn('bank_details', 'active')) {
            DB::table('bank_details')->where('active', false)->update(['active' => DB::raw('is_active')]);
        }
    }

    public function down(): void
    {
    }
};
