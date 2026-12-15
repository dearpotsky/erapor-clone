<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Pembelajaran;
use App\Models\Rombel;
use App\Models\Siswa;
use Illuminate\Http\Request;

class PerkembanganNilaiController extends Controller
{
    public function index(Request $request)
    {
        $rombels = Rombel::reguler()->orderBy('tingkat')->orderBy('nama')->get();
        $kelasId = $request->get('kelas_id');
        $siswaId = $request->get('siswa_id');
        $siswas = $kelasId ? Siswa::where('rombel_id', $kelasId)->orderBy('nama')->get() : collect();
        $rows = collect();
        if ($kelasId && $siswaId) {
            $pembelajarans = Pembelajaran::with('mataPelajaran')->where('rombel_id', $kelasId)->get();
            $rows = $pembelajarans->map(function ($p) use ($siswaId) {
                $akhir = Nilai::where('pembelajaran_id',$p->id)->where('siswa_id',$siswaId)->where('jenis','akhir')->whereNotNull('nilai')->avg('nilai');
                $sumatif = Nilai::where('pembelajaran_id',$p->id)->where('siswa_id',$siswaId)->where('jenis','sumatif')->whereNotNull('nilai')->avg('nilai');
                $formatif = Nilai::where('pembelajaran_id',$p->id)->where('siswa_id',$siswaId)->where('jenis','formatif')->whereNotNull('nilai')->avg('nilai');
                return (object)[
                    'mapel' => $p->mataPelajaran->nama ?? '-',
                    'formatif' => $formatif ? round($formatif,1) : null,
                    'sumatif' => $sumatif ? round($sumatif,1) : null,
                    'akhir' => $akhir ? round($akhir,1) : null,
                ];
            });
        }
        return view('monitoring.perkembangan_nilai', compact('rombels','kelasId','siswas','siswaId','rows'));
    }
}
