<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('crypto_deposits')) {
            Schema::create('crypto_deposits', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->decimal('amount', 16, 8)->default(0);
                $table->string('price_currency')->nullable();
                $table->string('pay_currency')->nullable();
                $table->string('payment_id')->nullable();
                $table->string('payment_status')->nullable();
                $table->string('pay_address')->nullable();
                $table->decimal('pay_amount', 32, 16)->nullable();
                $table->decimal('pay_currency_rate', 32, 16)->nullable();
                $table->string('payment_url')->nullable();
                $table->string('order_id')->nullable();
                $table->json('provider_payload')->nullable();
                $table->string('status')->default('pending');
                $table->timestamps();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('crypto_deposits');
    }
};
