<?php

namespace App\Http\Controllers;

use App\Models\CatatanWalas;
use App\Models\Rombel;
use App\Models\Siswa;
use Illuminate\Http\Request;

class CatatanWalasController extends Controller
{
    public function index(Request $request)
    {
        $rombels = Rombel::reguler()->orderBy('tingkat')->orderBy('nama')->get();
        $rombelId = $request->get('rombel_id');
        $semester = session('semester', '20261');
        $tahun = session('semester_label') ? explode(' ', session('semester_label'))[0] : '2026/2027';
        $siswas = $rombelId ? Siswa::where('rombel_id', $rombelId)->orderBy('nama')->get() : collect();
        $catatans = $rombelId ? CatatanWalas::where('rombel_id', $rombelId)->where('semester', $semester)->get()->keyBy('siswa_id') : collect();
        return view('walas.catatan', compact('rombels','rombelId','siswas','catatans','semester','tahun'));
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
            CatatanWalas::updateOrCreate(
                ['rombel_id' => $data['rombel_id'], 'siswa_id' => $siswaId, 'semester' => $data['semester'], 'tahun_pelajaran' => $data['tahun_pelajaran']],
                ['catatan' => $row['catatan'] ?? null]
            );
        }
        return redirect()->route('catatan-walas.index', ['rombel_id' => $data['rombel_id']])->with('success','Catatan wali kelas disimpan.');
    }
}
