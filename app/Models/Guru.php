<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $guarded = [];
    protected $casts = ['tanggal_lahir' => 'date', 'is_aktif' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }
    public function rombelWali() { return $this->hasMany(Rombel::class, 'wali_kelas_id'); }
    public function pembelajarans() { return $this->hasMany(Pembelajaran::class); }
    public function getNamaLengkapAttribute(): string
    {
        return trim(($this->gelar_depan ? $this->gelar_depan.' ' : '').$this->nama.($this->gelar_belakang ? ', '.$this->gelar_belakang : ''));
    }
}
