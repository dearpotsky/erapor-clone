<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Pembelajaran;
use App\Models\Rombel;
use Illuminate\Http\Request;

class GrafikNilaiController extends Controller
{
    public function index(Request $request)
    {
        $rombels = Rombel::reguler()->orderBy('tingkat')->orderBy('nama')->get();
        $kelasId = $request->get('kelas_id');
        $labels = [];
        $values = [];
        if ($kelasId) {
            $pembelajarans = Pembelajaran::with('mataPelajaran')->where('rombel_id', $kelasId)->get();
            foreach ($pembelajarans as $p) {
                $labels[] = $p->mataPelajaran->nama_singkat ?? $p->mataPelajaran->nama ?? '-';
                $akhir = Nilai::where('pembelajaran_id', $p->id)->where('jenis','akhir')->whereNotNull('nilai');
                $use = $akhir->count() ? $akhir : Nilai::where('pembelajaran_id', $p->id)->where('jenis','sumatif')->whereNotNull('nilai');
                $values[] = round((float)($use->avg('nilai') ?? 0), 1);
            }
        }
        return view('monitoring.grafik_nilai', compact('rombels','kelasId','labels','values'));
    }
}
