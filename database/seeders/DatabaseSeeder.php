<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\KelompokMapel;
use App\Models\KoneksiDapodik;
use App\Models\MataPelajaran;
use App\Models\Rombel;
use App\Models\Sekolah;
use App\Models\Siswa;
use App\Models\TanggalRapor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Kondisi awal seperti e-Rapor asli: hanya admin, tanpa data sekolah/sinkron.
        Sekolah::create([
            'nama' => null,
            'npsn' => null,
            'jenjang' => 'SD',
        ]);

        User::create([
            'name' => 'Administrator',
            'username' => 'administrator',
            'email' => 'adminraporsd@kemendikdasmen.go.id',
            'password' => Hash::make('administrator'),
            'role' => 'admin',
            'is_aktif' => true,
        ]);

        // Koneksi Dapodik tidak dibuat default (diisi manual / lewat Ambil Data Dapodik)
    }
}
