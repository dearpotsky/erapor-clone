<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rombels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sekolah_id')->nullable()->constrained('sekolahs')->nullOnDelete();
            $table->foreignId('wali_kelas_id')->nullable()->constrained('gurus')->nullOnDelete();
            $table->string('nama'); // contoh: Kelas 1
            $table->string('jenis_rombel')->default('Reguler'); // Reguler, Pilihan, Ekskul
            $table->tinyInteger('tingkat')->nullable(); // 1-6
            $table->string('fase', 5)->nullable(); // A/B/C
            $table->string('tahun_pelajaran', 20)->nullable(); // 2026/2027
            $table->string('semester', 10)->nullable(); // 20261
            $table->string('kurikulum')->nullable(); // Kurikulum SD Merdeka
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rombels');
    }
};
