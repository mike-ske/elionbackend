<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('uploads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('provider')->default('cloudinary');
            $table->string('public_id')->nullable();
            $table->string('url')->nullable();
            $table->string('type')->nullable();
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });

    // ...existing code...
    }

    public function down()
    {
        Schema::dropIfExists('uploads');
    }
};
