<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use App\Models\NilaiEkstrakurikuler;
use App\Models\Rombel;
use App\Models\Siswa;
use Illuminate\Http\Request;

class NilaiEkstrakurikulerController extends Controller
{
    public function index(Request $request)
    {
        $rombels = Rombel::reguler()->orderBy('tingkat')->orderBy('nama')->get();
        $ekskuls = Ekstrakurikuler::orderBy('nama')->get();
        $rombelId = $request->get('rombel_id');
        $ekskulId = $request->get('ekstrakurikuler_id');
        $semester = session('semester', '20261');
        $tahun = session('semester_label') ? explode(' ', session('semester_label'))[0] : '2026/2027';
        $siswas = $rombelId ? Siswa::where('rombel_id', $rombelId)->orderBy('nama')->get() : collect();
        $nilais = ($rombelId && $ekskulId) ? NilaiEkstrakurikuler::where('rombel_id', $rombelId)->where('ekstrakurikuler_id', $ekskulId)->where('semester', $semester)->get()->keyBy('siswa_id') : collect();
        return view('walas.nilai_ekskul', compact('rombels','ekskuls','rombelId','ekskulId','siswas','nilais','semester','tahun'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'rombel_id' => 'required|exists:rombels,id',
            'ekstrakurikuler_id' => 'required|exists:ekstrakurikulers,id',
            'semester' => 'required|string',
            'tahun_pelajaran' => 'required|string',
            'rows' => 'required|array',
        ]);
        foreach ($data['rows'] as $siswaId => $row) {
            if (empty($row['predikat']) && empty($row['deskripsi'])) continue;
            NilaiEkstrakurikuler::updateOrCreate(
                ['rombel_id' => $data['rombel_id'], 'ekstrakurikuler_id' => $data['ekstrakurikuler_id'], 'siswa_id' => $siswaId, 'semester' => $data['semester'], 'tahun_pelajaran' => $data['tahun_pelajaran']],
                ['predikat' => $row['predikat'] ?? null, 'deskripsi' => $row['deskripsi'] ?? null]
            );
        }
        return redirect()->route('nilai-ekskul.index', ['rombel_id' => $data['rombel_id'], 'ekstrakurikuler_id' => $data['ekstrakurikuler_id']])->with('success','Nilai ekstrakurikuler disimpan.');
    }
}
