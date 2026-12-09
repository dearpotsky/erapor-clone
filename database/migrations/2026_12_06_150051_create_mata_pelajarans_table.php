<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mata_pelajarans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->nullable()->index();
            $table->string('nama');
            $table->string('nama_singkat')->nullable();
            $table->string('kelompok')->nullable(); // A, B, muatan lokal, dll
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('is_pai')->default(false);
            $table->boolean('is_muatan_lokal')->default(false);
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mata_pelajarans');
    }
};
