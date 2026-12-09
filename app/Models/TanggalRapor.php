<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TanggalRapor extends Model
{
    protected $guarded = [];
    protected $casts = ['tanggal_rapor' => 'date', 'ttd_tiap_halaman' => 'boolean'];
}
