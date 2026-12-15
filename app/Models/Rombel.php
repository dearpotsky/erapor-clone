<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rombel extends Model
{
    protected $guarded = [];

    /**
     * Hanya kelas reguler. Dapodik juga menyimpan rombel ekstrakurikuler
     * dengan jenis_rombel "Ekstrakurikuler" dan tingkat 0, dan itu tidak boleh
     * muncul di pilihan kelas.
     */
    public function scopeReguler($query)
    {
        return $query->whereIn('jenis_rombel', ['Reguler', 'Kelas', 'Kelas Reguler'])
            ->where('tingkat', '>', 0);
    }

    public function sekolah() { return $this->belongsTo(Sekolah::class); }
    public function waliKelas() { return $this->belongsTo(Guru::class, 'wali_kelas_id'); }
    public function siswas() { return $this->hasMany(Siswa::class); }
    public function pembelajarans() { return $this->hasMany(Pembelajaran::class); }
}
