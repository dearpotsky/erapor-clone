<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kenaikan extends Model
{
    protected $guarded = [];
    public function siswa() { return $this->belongsTo(Siswa::class); }
    public function rombel() { return $this->belongsTo(Rombel::class); }
}
