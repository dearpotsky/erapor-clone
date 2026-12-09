<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $guarded = [];
    protected $casts = ['tanggal_lahir' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
    public function rombel() { return $this->belongsTo(Rombel::class); }
    public function nilais() { return $this->hasMany(Nilai::class); }
    public function absensi() { return $this->hasOne(Absensi::class); }
}
