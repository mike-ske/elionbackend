<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('positions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('investment_id')->nullable();
            $table->string('ticker');
            $table->enum('side', ['buy', 'sell']);
            $table->decimal('size', 16, 2); // USD size
            $table->decimal('entry_price', 16, 6);
            $table->decimal('current_price', 16, 6)->nullable();
            $table->decimal('pnl', 16, 2)->default(0);
            $table->string('status')->default('open'); // open/closed
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('investment_id')->references('id')->on('investments')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('positions');
    }
};
