<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('deposits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->decimal('amount', 16, 2);
            $table->string('currency')->default('USD');
            $table->string('method')->nullable(); // bank, crypto
            $table->string('status')->default('pending');
            $table->string('external_id')->nullable(); // nowpayments id or bank ref
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

    // ...existing code...
    }

    public function down()
    {
        Schema::dropIfExists('deposits');
    }
};
