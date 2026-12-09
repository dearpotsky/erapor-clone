<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ekstrakurikuler extends Model
{
    protected $guarded = [];
    public function guru() { return $this->belongsTo(Guru::class); }
    public function nilaiEkstrakurikulers() { return $this->hasMany(NilaiEkstrakurikuler::class); }
}
