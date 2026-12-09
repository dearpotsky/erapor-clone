<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tujuan_pembelajarans', function (Blueprint $table) {
            $table->string('id_evaluasi_dapodik', 50)->nullable()->index()->after('id');
        });
        Schema::table('nilais', function (Blueprint $table) {
            $table->string('nilai_id_dapodik', 50)->nullable()->index()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('nilais', function (Blueprint $table) { $table->dropColumn('nilai_id_dapodik'); });
        Schema::table('tujuan_pembelajarans', function (Blueprint $table) { $table->dropColumn('id_evaluasi_dapodik'); });
    }
};
