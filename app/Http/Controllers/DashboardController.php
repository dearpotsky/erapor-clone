<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\KegiatanKokurikuler;
use App\Models\KelompokKokurikuler;
use App\Models\KoneksiDapodik;
use App\Models\MappingMapel;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Pembelajaran;
use App\Models\Rombel;
use App\Models\Sekolah;
use App\Models\Siswa;
use App\Models\TanggalRapor;
use App\Models\TemaKokurikuler;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $sekolah = Sekolah::find(session('sekolah_id'))
            ?? Sekolah::whereNotNull('dapodik_sekolah_id')->first()
            ?? Sekolah::first();
        $semester = session('semester', '20261');

        $stats = [
            'pengguna' => User::count(),
            'online' => 1,
            'guru' => Guru::count(),
            'siswa' => Siswa::count(),
            'rombel' => Rombel::count(),
            'pembelajaran' => Pembelajaran::count(),
            'mapel' => MataPelajaran::count(),
        ];

        $checks = [
            ['label' => 'Menyimpan data koneksi webservice', 'done' => KoneksiDapodik::whereNotNull('key')->where('key', '<>', '')->whereNotNull('npsn')->where('npsn', '<>', '')->count() > 0, 'url' => route('koneksi.index')],
            ['label' => 'Ambil Data Dapodik ' . $semester, 'done' => Sekolah::whereNotNull('dapodik_sekolah_id')->where('dapodik_sekolah_id', '<>', '')->exists() || ($stats['siswa'] > 0 && $stats['rombel'] > 0), 'url' => route('ambildapo.index')],
            ['label' => 'Tambah User Admin', 'done' => User::where('role', 'admin')->count() > 1, 'url' => route('pengguna.index', ['tab' => 'admin'])],
            ['label' => 'Generate User Guru Siswa', 'done' => User::whereIn('role', ['guru', 'walas', 'siswa'])->count() > 0, 'url' => route('pengguna.index', ['tab' => 'guru'])],
            ['label' => 'Edit Data Kepala Sekolah', 'done' => !empty($sekolah?->kepala_sekolah), 'url' => route('sekolah.index')],
            ['label' => 'Update Data Guru', 'done' => $stats['guru'] > 0, 'url' => route('guru.index')],
            ['label' => 'Update Data Siswa', 'done' => $stats['siswa'] > 0, 'url' => route('siswa.index')],
            ['label' => 'Mapping Mapel Rapor', 'done' => MappingMapel::whereNotNull('kelompok_mapel_id')->count() > 0, 'url' => route('mapping-mapel.index')],
            ['label' => 'Update Logo Pemda', 'done' => !empty($sekolah?->logo_pemda), 'url' => route('logottd.index')],
            ['label' => 'Update Logo Sekolah', 'done' => !empty($sekolah?->logo_sekolah), 'url' => route('logottd.index')],
            ['label' => 'Update Kop Sekolah', 'done' => !empty($sekolah?->kop_sekolah), 'url' => route('logottd.index')],
            ['label' => 'Update tanggal rapor', 'done' => TanggalRapor::count() > 0, 'url' => route('tanggal-rapor.index')],
            ['label' => 'Membuat Tema Kokurikuler', 'done' => TemaKokurikuler::count() > 0, 'url' => route('tema-kokurikuler.index')],
            ['label' => 'Membuat Kegiatan Kokurikuler', 'done' => KegiatanKokurikuler::count() > 0, 'url' => route('kokurikuler.index')],
            ['label' => 'Update Profil Lulusan Kokurikuler', 'done' => KegiatanKokurikuler::count() > 0, 'url' => route('kokurikuler.index')],
            ['label' => 'Membuat Kelompok Kokurikuler', 'done' => KelompokKokurikuler::count() > 0, 'url' => route('kelompok-kokurikuler.index')],
            ['label' => 'Membuat Anggota Kelompok Kokurikuler', 'done' => KelompokKokurikuler::whereNotNull('anggota')->count() > 0, 'url' => route('kelompok-kokurikuler.index')],
            ['label' => 'Membuat Daftar Kegiatan Kelompok Kokurikuler', 'done' => KelompokKokurikuler::whereNotNull('keterangan')->where('keterangan', '<>', '')->count() > 0, 'url' => route('kelompok-kokurikuler.index')],
            ['label' => 'Backup Data e-Rapor', 'done' => (bool) session('backup_done', false), 'url' => route('backup-restore.index')],
            ['label' => 'Kirim Nilai Ke Dapodik', 'done' => Nilai::whereNotNull('nilai_id_dapodik')->exists(), 'url' => route('kirim-dapodik.index')],
        ];

        $doneCount = collect($checks)->where('done', true)->count();
        $overallProgress = count($checks) ? (int) round(($doneCount / count($checks)) * 100) : 0;

        $inputNilaiBuka = session('input_nilai_buka', true);
        return view('dashboard.index', compact('sekolah', 'stats', 'checks', 'overallProgress', 'inputNilaiBuka'));
    }

    public function toggleInput()
    {
        $current = session('input_nilai_buka', true);
        session(['input_nilai_buka' => !$current]);
        return back()->with('success', $current ? 'Input nilai ditutup.' : 'Input nilai dibuka.');
    }
}
