<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('bank_details')) {
            Schema::create('bank_details', function (Blueprint $table) {
                $table->id();
                $table->string('bank_name');
                $table->string('account_name');
                $table->string('account_number');
                $table->string('routing_number')->nullable();
                $table->string('iban')->nullable();
                $table->string('swift')->nullable();
                $table->string('country')->default('US');
                $table->boolean('active')->default(true);
                $table->json('metadata')->nullable();
                $table->timestamps();
            });
        }

    // ...existing code...
    }

    public function down()
    {
        Schema::dropIfExists('bank_details');
    }
};
