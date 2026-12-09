<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KelompokKokurikuler extends Model
{
    protected $guarded = [];
    protected $casts = ['anggota' => 'array'];
    public function koordinator() { return $this->belongsTo(Guru::class, 'koordinator_guru_id'); }
}
