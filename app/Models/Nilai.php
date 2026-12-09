<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $guarded = [];

    public function pembelajaran() { return $this->belongsTo(Pembelajaran::class); }
    public function siswa() { return $this->belongsTo(Siswa::class); }
    public function tujuanPembelajaran() { return $this->belongsTo(TujuanPembelajaran::class); }
}
