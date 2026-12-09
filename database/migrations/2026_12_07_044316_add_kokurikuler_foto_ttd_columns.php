<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kegiatan_kokurikulers', function (Blueprint $table) {
            $table->foreignId('tema_kokurikuler_id')->nullable()->constrained('tema_kokurikulers')->cascadeOnDelete();
            $table->string('fase', 10)->nullable();
            $table->string('kelas')->nullable();
            $table->text('deskripsi')->nullable();
        });
        Schema::table('kelompok_kokurikulers', function (Blueprint $table) {
            $table->string('nama')->nullable();
            $table->string('fase', 10)->nullable();
            $table->foreignId('koordinator_guru_id')->nullable()->constrained('gurus')->nullOnDelete();
            $table->json('anggota')->nullable(); // array of guru ids
            $table->text('keterangan')->nullable();
        });
        Schema::table('siswas', function (Blueprint $table) { $table->string('foto')->nullable(); });
        Schema::table('gurus', function (Blueprint $table) { $table->string('ttd')->nullable(); });
    }

    public function down(): void
    {
        Schema::table('gurus', function (Blueprint $table) { $table->dropColumn('ttd'); });
        Schema::table('siswas', function (Blueprint $table) { $table->dropColumn('foto'); });
        Schema::table('kelompok_kokurikulers', function (Blueprint $table) {
            $table->dropConstrainedForeignId('koordinator_guru_id');
            $table->dropColumn(['nama','fase','anggota','keterangan']);
        });
        Schema::table('kegiatan_kokurikulers', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tema_kokurikuler_id');
            $table->dropColumn(['fase','kelas','deskripsi']);
        });
    }
};
