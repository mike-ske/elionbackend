<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('investments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('investment_plan_id')->constrained('investment_plans')->cascadeOnDelete();
            $table->string('reference')->unique();
            $table->decimal('amount', 15, 2);
            $table->decimal('expected_return', 15, 2)->default(0);
            $table->decimal('profit', 15, 2)->default(0);
            $table->decimal('daily_return', 15, 2)->default(0);
            $table->decimal('total_earned', 15, 2)->default(0);
            $table->string('status')->default('active');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('matures_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->date('start_date')->nullable();
            $table->date('maturity_date')->nullable();
            $table->boolean('auto_reinvest')->default(false);
            $table->text('notes')->nullable();
            $table->json('plan_snapshot')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investments');
    }
};
