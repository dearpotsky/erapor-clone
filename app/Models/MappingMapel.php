<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MappingMapel extends Model
{
    protected $guarded = [];
    public function mataPelajaran() { return $this->belongsTo(MataPelajaran::class); }
    public function kelompokMapel() { return $this->belongsTo(KelompokMapel::class); }
}
