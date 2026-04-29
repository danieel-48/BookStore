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
        Schema::create('sales', function (Blueprint $table) {
            $table->id('id_sale');
            $table->dateTime('date')->nullable();
            $table->decimal('total', 18, 6)->default(0);
            $table->unsignedBigInteger('id_client');
            $table->unsignedBigInteger('id_user')->nullable();

            $table->foreign('id_client')->references('id_client')->on('clients')->cascadeOnDelete();
            $table->foreign('id_user')->references('id_user')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
