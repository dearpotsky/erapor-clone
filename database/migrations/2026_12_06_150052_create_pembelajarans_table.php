<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembelajarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rombel_id')->constrained('rombels')->cascadeOnDelete();
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajarans')->cascadeOnDelete();
            $table->foreignId('guru_id')->nullable()->constrained('gurus')->nullOnDelete();
            $table->string('tahun_pelajaran', 20)->nullable();
            $table->string('semester', 10)->nullable();
            $table->unsignedInteger('kkm')->nullable();
            $table->timestamps();

            $table->unique(['rombel_id', 'mata_pelajaran_id', 'tahun_pelajaran', 'semester'], 'pembelajaran_unik');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembelajarans');
    }
};
