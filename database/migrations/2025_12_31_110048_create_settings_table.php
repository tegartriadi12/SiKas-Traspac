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
        Schema::create('settings', function (Blueprint $table) {
        $table->id();
        // Aplikasi & Desa
        $table->string('app_name')->default('SiKas');
        $table->string('tagline')->nullable();
        $table->string('village_name');
        $table->string('logo')->nullable();
        // Informasi Singkat Desa
        $table->string('district')->nullable();
        $table->string('address')->nullable();
        $table->string('phone')->nullable();

        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
