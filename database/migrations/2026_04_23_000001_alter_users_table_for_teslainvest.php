<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('phone')->nullable()->after('email');
            $table->string('country')->nullable()->after('phone');
            $table->string('status')->default('active')->after('password');
            $table->decimal('balance', 15, 2)->default(0)->after('status');
            $table->decimal('investment_balance', 15, 2)->default(0)->after('balance');
            $table->text('two_factor_secret')->nullable()->after('investment_balance');
            $table->timestamp('last_login_at')->nullable()->after('two_factor_secret');
            $table->string('referral_code')->nullable()->unique()->after('last_login_at');
            $table->foreignId('referred_by')->nullable()->after('referral_code')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('referred_by');
            $table->dropColumn([
                'phone',
                'country',
                'status',
                'balance',
                'investment_balance',
                'two_factor_secret',
                'last_login_at',
                'referral_code',
            ]);
        });
    }
};
