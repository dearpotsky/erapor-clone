<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TujuanPembelajaran extends Model
{
    protected $table = 'tujuan_pembelajarans';
    protected $guarded = [];
    public function pembelajaran() { return $this->belongsTo(Pembelajaran::class); }
}
