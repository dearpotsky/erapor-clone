<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\CatatanWalas;
use App\Models\Nilai;
use App\Models\Pembelajaran;
use App\Models\Rombel;
use App\Models\Siswa;
use Illuminate\Http\Request;

class StatusPenilaianController extends Controller
{
    public function index(Request $request)
    {
        $rombels = Rombel::reguler()->orderBy('tingkat')->orderBy('nama')->get();
        $kelasId = $request->get('kelas_id');
        $items = collect();
        $walas = null;
        $semester = session('semester', '20261');
        $tahun = session('semester_label') ? explode(' ', session('semester_label'))[0] : '2026/2027';

        if ($kelasId) {
            $siswaCount = Siswa::where('rombel_id', $kelasId)->count();
            $items = Pembelajaran::with(['rombel', 'mataPelajaran', 'guru'])
                ->where('rombel_id', $kelasId)
                ->get()
                ->map(function ($p) use ($siswaCount) {
                    $dinilai = Nilai::where('pembelajaran_id', $p->id)->distinct('siswa_id')->count('siswa_id');
                    $p->siswa_count = $siswaCount;
                    $p->dinilai_count = $dinilai;
                    $p->status_nilai = ($siswaCount > 0 && $dinilai >= $siswaCount) ? 'Lengkap' : ($dinilai > 0 ? 'Proses' : 'Belum');
                    return $p;
                });
            $walas = [
                'absensi' => Absensi::where('rombel_id', $kelasId)->where('semester', $semester)->count(),
                'catatan' => CatatanWalas::where('rombel_id', $kelasId)->where('semester', $semester)->whereNotNull('catatan')->where('catatan','<>','')->count(),
                'siswa' => $siswaCount,
            ];
        }

        return view('monitoring.status_penilaian', compact('rombels', 'kelasId', 'items', 'walas'));
    }
}
