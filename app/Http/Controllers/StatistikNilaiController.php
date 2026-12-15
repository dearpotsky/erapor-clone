<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Pembelajaran;
use App\Models\Rombel;
use Illuminate\Http\Request;

class StatistikNilaiController extends Controller
{
    public function index(Request $request)
    {
        $rombels = Rombel::reguler()->orderBy('tingkat')->orderBy('nama')->get();
        $kelasId = $request->get('kelas_id');
        $stats = collect();
        if ($kelasId) {
            $pembelajarans = Pembelajaran::with(['mataPelajaran','guru'])->where('rombel_id', $kelasId)->get();
            $stats = $pembelajarans->map(function ($p) {
                $base = Nilai::where('pembelajaran_id', $p->id)->whereNotNull('nilai');
                $akhir = (clone $base)->where('jenis','akhir');
                $use = $akhir->count() ? $akhir : (clone $base)->where('jenis','sumatif');
                return (object)[
                    'mapel' => $p->mataPelajaran->nama ?? '-',
                    'guru' => $p->guru->nama ?? '-',
                    'count' => (clone $use)->distinct('siswa_id')->count('siswa_id'),
                    'avg' => round((float)((clone $use)->avg('nilai') ?? 0), 1),
                    'min' => (clone $use)->min('nilai'),
                    'max' => (clone $use)->max('nilai'),
                ];
            });
        }
        return view('monitoring.statistik_nilai', compact('rombels','kelasId','stats'));
    }
}
