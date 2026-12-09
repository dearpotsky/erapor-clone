<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ekstrakurikulers', function (Blueprint $table) {
            $table->string('nama')->nullable()->after('id');
            $table->string('nama_singkat')->nullable()->after('nama');
            $table->foreignId('guru_id')->nullable()->after('nama_singkat')->constrained('gurus')->nullOnDelete();
            $table->boolean('is_aktif')->default(true)->after('guru_id');
        });
    }

    public function down(): void
    {
        Schema::table('ekstrakurikulers', function (Blueprint $table) {
            $table->dropConstrainedForeignId('guru_id');
            $table->dropColumn(['nama','nama_singkat','is_aktif']);
        });
    }
};
