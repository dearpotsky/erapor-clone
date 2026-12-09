<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatatanWalas extends Model
{
    protected $table = 'catatan_walas';
    protected $guarded = [];
    public function siswa() { return $this->belongsTo(Siswa::class); }
    public function rombel() { return $this->belongsTo(Rombel::class); }
}
