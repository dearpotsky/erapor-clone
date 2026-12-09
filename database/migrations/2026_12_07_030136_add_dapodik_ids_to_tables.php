<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sekolahs', function (Blueprint $table) {
            $table->string('dapodik_sekolah_id', 50)->nullable()->index()->after('id');
        });
        Schema::table('gurus', function (Blueprint $table) {
            $table->string('ptk_id', 50)->nullable()->index()->after('id');
            $table->string('ptk_terdaftar_id', 50)->nullable()->after('ptk_id');
        });
        Schema::table('siswas', function (Blueprint $table) {
            $table->string('peserta_didik_id', 50)->nullable()->index()->after('id');
            $table->string('anggota_rombel_id', 50)->nullable()->after('peserta_didik_id');
            $table->unsignedTinyInteger('tingkat')->nullable()->after('rombel_id');
        });
        Schema::table('rombels', function (Blueprint $table) {
            $table->string('rombongan_belajar_id', 50)->nullable()->index()->after('id');
            $table->string('ptk_id', 50)->nullable()->after('wali_kelas_id');
        });
        Schema::table('mata_pelajarans', function (Blueprint $table) {
            $table->string('mata_pelajaran_id_dapodik', 50)->nullable()->index()->after('id');
        });
        Schema::table('pembelajarans', function (Blueprint $table) {
            $table->string('pembelajaran_id_dapodik', 50)->nullable()->index()->after('id');
            $table->string('ptk_id', 50)->nullable()->after('guru_id');
        });
        Schema::table('ekstrakurikulers', function (Blueprint $table) {
            $table->string('ekstrakurikuler_id_dapodik', 50)->nullable()->index()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('sekolahs', function (Blueprint $table) { $table->dropColumn('dapodik_sekolah_id'); });
        Schema::table('gurus', function (Blueprint $table) { $table->dropColumn(['ptk_id','ptk_terdaftar_id']); });
        Schema::table('siswas', function (Blueprint $table) { $table->dropColumn(['peserta_didik_id','anggota_rombel_id','tingkat']); });
        Schema::table('rombels', function (Blueprint $table) { $table->dropColumn(['rombongan_belajar_id','ptk_id']); });
        Schema::table('mata_pelajarans', function (Blueprint $table) { $table->dropColumn('mata_pelajaran_id_dapodik'); });
        Schema::table('pembelajarans', function (Blueprint $table) { $table->dropColumn(['pembelajaran_id_dapodik','ptk_id']); });
        Schema::table('ekstrakurikulers', function (Blueprint $table) { $table->dropColumn('ekstrakurikuler_id_dapodik'); });
    }
};
