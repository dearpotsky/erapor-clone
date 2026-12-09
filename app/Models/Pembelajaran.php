<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembelajaran extends Model
{
    protected $guarded = [];

    public function rombel() { return $this->belongsTo(Rombel::class); }
    public function mataPelajaran() { return $this->belongsTo(MataPelajaran::class); }
    public function guru() { return $this->belongsTo(Guru::class); }
    public function subPembelajarans() { return $this->hasMany(SubPembelajaran::class)->orderBy('urutan'); }
    public function tujuanPembelajarans() { return $this->hasMany(TujuanPembelajaran::class); }
    public function nilais() { return $this->hasMany(Nilai::class); }
}
