<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('asset_class')->default('crypto');
            $table->string('symbol');
            $table->enum('side', ['buy', 'sell']);
            $table->decimal('quantity', 20, 8);
            $table->decimal('price', 20, 8);
            $table->decimal('notional', 20, 2);
            $table->enum('status', ['open', 'closed', 'pending', 'cancelled'])->default('open');
            $table->decimal('leverage', 5, 2)->default(1.00);
            $table->decimal('pnl', 20, 2)->nullable();
            $table->decimal('pnl_pct', 10, 4)->nullable();
            $table->decimal('close_price', 20, 8)->nullable();
            $table->timestamp('executed_at')->useCurrent();
            $table->timestamp('closed_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['symbol', 'status']);
            $table->index('executed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trades');
    }
};
