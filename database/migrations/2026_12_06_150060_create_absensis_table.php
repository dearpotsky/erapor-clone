<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rombel_id')->constrained('rombels')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->string('tahun_pelajaran', 20)->nullable();
            $table->string('semester', 10)->nullable();
            $table->unsignedInteger('sakit')->default(0);
            $table->unsignedInteger('izin')->default(0);
            $table->unsignedInteger('alpa')->default(0);
            $table->timestamps();

            $table->unique(['rombel_id', 'siswa_id', 'tahun_pelajaran', 'semester'], 'absensi_unik');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
