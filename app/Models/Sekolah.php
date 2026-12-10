<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sekolah extends Model
{
    protected $guarded = [];

    /**
     * Sekolah yang sedang dipakai. Utamakan pilihan di session, lalu sekolah
     * hasil sinkron Dapodik. Baris kosong dari seeder hanya dipakai kalau
     * memang belum ada data sama sekali.
     */
    public static function aktif(): ?self
    {
        $id = session('sekolah_id');
        if ($id) {
            $sekolah = static::find($id);
            if ($sekolah) {
                return $sekolah;
            }
        }

        return static::whereNotNull('dapodik_sekolah_id')
            ->where('dapodik_sekolah_id', '<>', '')
            ->first()
            ?? static::first();
    }
}
