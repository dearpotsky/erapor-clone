<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rombel extends Model
{
    protected $guarded = [];

    public function sekolah() { return $this->belongsTo(Sekolah::class); }
    public function waliKelas() { return $this->belongsTo(Guru::class, 'wali_kelas_id'); }
    public function siswas() { return $this->hasMany(Siswa::class); }
    public function pembelajarans() { return $this->hasMany(Pembelajaran::class); }
}
