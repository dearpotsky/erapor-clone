<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajarans';
    protected $guarded = [];
    protected $casts = ['is_aktif' => 'boolean', 'is_pai' => 'boolean', 'is_muatan_lokal' => 'boolean'];
}
