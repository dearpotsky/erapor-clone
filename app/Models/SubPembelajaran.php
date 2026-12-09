<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubPembelajaran extends Model
{
    protected $guarded = [];

    public function pembelajaran() { return $this->belongsTo(Pembelajaran::class); }
    public function mataPelajaran() { return $this->belongsTo(MataPelajaran::class); }
}
