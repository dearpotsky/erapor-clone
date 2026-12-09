<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mapping_mapels', function (Blueprint $table) {
            $table->id();
            $table->string('kurikulum')->nullable();
            $table->unsignedTinyInteger('tingkat')->nullable();
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajarans')->cascadeOnDelete();
            $table->foreignId('kelompok_mapel_id')->nullable()->constrained('kelompok_mapels')->nullOnDelete();
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('mapping_mapels'); }
};
