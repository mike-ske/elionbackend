<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('investment_plans', function (Blueprint $table): void {
            $table->id();
            $table->string('code')->nullable()->unique();
            $table->string('slug')->nullable()->unique();
            $table->string('name');
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->decimal('min_amount', 15, 2);
            $table->decimal('max_amount', 15, 2)->nullable();
            $table->decimal('roi_percent', 8, 2);
            $table->decimal('daily_profit_percent', 8, 2)->default(0);
            $table->unsignedInteger('lock_days');
            $table->string('withdrawal_frequency')->default('maturity');
            $table->string('status')->default('active');
            $table->boolean('active')->default(true);
            $table->boolean('featured')->default(false);
            $table->string('risk_level')->nullable();
            $table->string('category')->default('tesla');
            $table->string('icon')->nullable();
            $table->string('banner_url')->nullable();
            $table->unsignedInteger('display_order')->default(0);
            $table->unsignedInteger('order_index')->default(0);
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investment_plans');
    }
};
