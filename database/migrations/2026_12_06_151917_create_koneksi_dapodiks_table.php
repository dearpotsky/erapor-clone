<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('koneksi_dapodiks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_koneksi')->default('Koneksi e-Rapor');
            $table->string('ip_erapor')->nullable();
            $table->string('ip_dapodik')->nullable();
            $table->string('key')->nullable();
            $table->string('npsn', 20)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('koneksi_dapodiks'); }
};
