<?php

namespace App\Http\Controllers;

use App\Models\Kenaikan;
use App\Models\Rombel;
use App\Models\Siswa;
use Illuminate\Http\Request;

class KenaikanController extends Controller
{
    public function index(Request $request)
    {
        $rombels = Rombel::reguler()->orderBy('tingkat')->orderBy('nama')->get();
        $rombelId = $request->get('rombel_id');
        $semester = session('semester', '20261');
        $tahun = session('semester_label') ? explode(' ', session('semester_label'))[0] : '2026/2027';
        $siswas = $rombelId ? Siswa::where('rombel_id', $rombelId)->orderBy('nama')->get() : collect();
        $kenaikans = $rombelId ? Kenaikan::where('rombel_id', $rombelId)->where('semester', $semester)->get()->keyBy('siswa_id') : collect();
        return view('walas.kenaikan', compact('rombels','rombelId','siswas','kenaikans','semester','tahun'));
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
            Kenaikan::updateOrCreate(
                ['rombel_id' => $data['rombel_id'], 'siswa_id' => $siswaId, 'semester' => $data['semester'], 'tahun_pelajaran' => $data['tahun_pelajaran']],
                ['status' => $row['status'] ?? null, 'ke_kelas' => $row['ke_kelas'] ?? null, 'catatan' => $row['catatan'] ?? null]
            );
        }
        return redirect()->route('kenaikan.index', ['rombel_id' => $data['rombel_id']])->with('success','Kenaikan kelas disimpan.');
    }
}
