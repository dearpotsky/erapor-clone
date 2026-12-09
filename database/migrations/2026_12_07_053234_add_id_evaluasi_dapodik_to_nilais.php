<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void { Schema::table('nilais', function (Blueprint $table) { $table->string('id_evaluasi_dapodik',50)->nullable()->index(); }); }
    public function down(): void { Schema::table('nilais', function (Blueprint $table) { $table->dropColumn('id_evaluasi_dapodik'); }); }
};
