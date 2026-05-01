<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bank_details', function (Blueprint $table): void {
            if (!Schema::hasColumn('bank_details', 'bank_address')) {
                $table->string('bank_address')->nullable();
            }
            if (!Schema::hasColumn('bank_details', 'currency')) {
                $table->string('currency', 10)->default('USD');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bank_details', function (Blueprint $table): void {
            foreach (['currency', 'bank_address'] as $column) {
                if (Schema::hasColumn('bank_details', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
