<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Rombel;
use App\Models\Siswa;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $rombels = Rombel::reguler()->orderBy('tingkat')->orderBy('nama')->get();
        $rombelId = $request->get('rombel_id');
        $semester = session('semester', '20261');
        $tahun = session('semester_label') ? explode(' ', session('semester_label'))[0] : '2026/2027';
        $siswas = $rombelId ? Siswa::where('rombel_id', $rombelId)->orderBy('nama')->get() : collect();
        $absensis = $rombelId ? Absensi::where('rombel_id', $rombelId)->where('semester', $semester)->get()->keyBy('siswa_id') : collect();
        return view('walas.absensi', compact('rombels','rombelId','siswas','absensis','semester','tahun'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'rombel_id' => 'required|exists:rombels,id',
            'semester' => 'required|string',
            'tahun_pelajaran' => 'required|string',
            'rows' => 'required|array',
        ]);
        foreach ($data['rows'] as $siswaId => $row) {
            Absensi::updateOrCreate(
                ['rombel_id' => $data['rombel_id'], 'siswa_id' => $siswaId, 'semester' => $data['semester'], 'tahun_pelajaran' => $data['tahun_pelajaran']],
                ['sakit' => (int)($row['sakit'] ?? 0), 'izin' => (int)($row['izin'] ?? 0), 'alpa' => (int)($row['alpa'] ?? 0)]
            );
        }
        return redirect()->route('absensi.index', ['rombel_id' => $data['rombel_id']])->with('success','Absensi disimpan.');
    }
}
