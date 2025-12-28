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
        Schema::create('esp_information', function (Blueprint $table) {
            $table->string('id', 8)->primary();
            $table->string('esp_name');
            $table->string('esp_ip_address');
            $table->timestamp('last_activity')->nullable();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('esp_information');
    }
};
