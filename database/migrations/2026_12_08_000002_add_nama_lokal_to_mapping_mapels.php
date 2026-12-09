<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mapping_mapels', function (Blueprint $table) {
            $table->string('nama_lokal')->nullable()->after('mata_pelajaran_id');
            $table->unique(['kurikulum', 'tingkat', 'mata_pelajaran_id'], 'mapping_mapel_unik');
        });

        Schema::table('mata_pelajarans', function (Blueprint $table) {
            $table->boolean('is_transkrip')->default(false)->after('is_aktif');
        });
    }

    public function down(): void
    {
        Schema::table('mapping_mapels', function (Blueprint $table) {
            $table->dropUnique('mapping_mapel_unik');
            $table->dropColumn('nama_lokal');
        });

        Schema::table('mata_pelajarans', function (Blueprint $table) {
            $table->dropColumn('is_transkrip');
        });
    }
};
