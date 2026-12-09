<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tanggal_rapors', function (Blueprint $table) {
            $table->id();
            $table->string('semester', 10); // e.g. 20261
            $table->string('semester_label')->nullable(); // 2026/2027 Ganjil
            $table->date('tanggal_rapor')->nullable();
            $table->string('tempat')->nullable();
            $table->unsignedTinyInteger('semester_ke')->nullable();
            $table->boolean('ttd_tiap_halaman')->default(false);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('tanggal_rapors'); }
};
