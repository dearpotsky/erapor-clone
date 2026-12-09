<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('catatan_walas', function (Blueprint $table) {
            $table->foreignId('rombel_id')->nullable()->constrained('rombels')->cascadeOnDelete();
            $table->foreignId('siswa_id')->nullable()->constrained('siswas')->cascadeOnDelete();
            $table->string('tahun_pelajaran', 20)->nullable();
            $table->string('semester', 10)->nullable();
            $table->text('catatan')->nullable();
            $table->unique(['rombel_id','siswa_id','tahun_pelajaran','semester'], 'catatan_walas_unique');
        });

        Schema::table('kenaikans', function (Blueprint $table) {
            $table->foreignId('rombel_id')->nullable()->constrained('rombels')->cascadeOnDelete();
            $table->foreignId('siswa_id')->nullable()->constrained('siswas')->cascadeOnDelete();
            $table->string('tahun_pelajaran', 20)->nullable();
            $table->string('semester', 10)->nullable();
            $table->string('status', 30)->nullable(); // naik, tinggal, lulus, tidak_lulus
            $table->string('ke_kelas', 50)->nullable();
            $table->text('catatan')->nullable();
            $table->unique(['rombel_id','siswa_id','tahun_pelajaran','semester'], 'kenaikans_unique');
        });

        Schema::create('nilai_ekstrakurikulers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ekstrakurikuler_id')->constrained('ekstrakurikulers')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->foreignId('rombel_id')->nullable()->constrained('rombels')->cascadeOnDelete();
            $table->string('tahun_pelajaran', 20)->nullable();
            $table->string('semester', 10)->nullable();
            $table->string('predikat', 20)->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
            $table->unique(['ekstrakurikuler_id','siswa_id','tahun_pelajaran','semester'], 'nilai_ekskul_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_ekstrakurikulers');
        Schema::table('kenaikans', function (Blueprint $table) {
            $table->dropUnique('kenaikans_unique');
            $table->dropConstrainedForeignId('rombel_id');
            $table->dropConstrainedForeignId('siswa_id');
            $table->dropColumn(['tahun_pelajaran','semester','status','ke_kelas','catatan']);
        });
        Schema::table('catatan_walas', function (Blueprint $table) {
            $table->dropUnique('catatan_walas_unique');
            $table->dropConstrainedForeignId('rombel_id');
            $table->dropConstrainedForeignId('siswa_id');
            $table->dropColumn(['tahun_pelajaran','semester','catatan']);
        });
    }
};
