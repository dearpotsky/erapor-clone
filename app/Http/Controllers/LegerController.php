<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Pembelajaran;
use App\Models\Rombel;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class LegerController extends Controller
{
    public function index(Request $request)
    {
        [$rombels, $kelasId, $siswas, $mapels, $nilaiMap] = $this->buildLegerData($request);
        return view('cetak.leger', compact('rombels', 'kelasId', 'siswas', 'mapels', 'nilaiMap'));
    }

    public function download(Request $request)
    {
        [$rombels, $kelasId, $siswas, $mapels, $nilaiMap] = $this->buildLegerData($request);
        if (!$kelasId) {
            return back()->withErrors(['kelas_id' => 'Pilih kelas terlebih dahulu.']);
        }
        $rombel = $rombels->firstWhere('id', (int)$kelasId);
        $filename = 'leger_' . preg_replace('/[^a-zA-Z0-9_-]+/', '_', strtolower($rombel->nama ?? 'kelas')) . '.csv';

        return Response::streamDownload(function () use ($siswas, $mapels, $nilaiMap) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            $header = ['No', 'Nama Siswa', 'NISN', 'NIS'];
            foreach ($mapels as $p) {
                $header[] = $p->mataPelajaran->nama_singkat ?: ($p->mataPelajaran->nama ?? '-');
            }
            $header[] = 'Rata-rata';
            fputcsv($out, $header);

            foreach ($siswas as $i => $s) {
                $row = [$i + 1, $s->nama, $s->nisn, $s->nis];
                $vals = [];
                foreach ($mapels as $p) {
                    $v = $nilaiMap[$s->id][$p->id] ?? null;
                    if ($v !== null) $vals[] = (float)$v;
                    $row[] = $v !== null ? $v : '';
                }
                $row[] = count($vals) ? round(array_sum($vals) / count($vals), 1) : '';
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function buildLegerData(Request $request): array
    {
        $rombels = Rombel::reguler()->orderBy('tingkat')->orderBy('nama')->get();
        $kelasId = $request->get('kelas_id');
        $siswas = collect();
        $mapels = collect();
        $nilaiMap = [];

        if ($kelasId) {
            $siswas = Siswa::where('rombel_id', $kelasId)->orderBy('nama')->get();
            $mapels = Pembelajaran::with('mataPelajaran')->where('rombel_id', $kelasId)->get();
            $pembelajaranIds = $mapels->pluck('id');
            $nilais = Nilai::whereIn('pembelajaran_id', $pembelajaranIds)
                ->where('jenis', 'akhir')
                ->whereNotNull('nilai')
                ->get();
            foreach ($nilais as $n) {
                $nilaiMap[$n->siswa_id][$n->pembelajaran_id] = $n->nilai;
            }
            $avg = Nilai::whereIn('pembelajaran_id', $pembelajaranIds)
                ->where('jenis', 'sumatif')
                ->whereNotNull('nilai')
                ->selectRaw('siswa_id, pembelajaran_id, AVG(nilai) as avg_nilai')
                ->groupBy('siswa_id', 'pembelajaran_id')
                ->get();
            foreach ($avg as $a) {
                if (!isset($nilaiMap[$a->siswa_id][$a->pembelajaran_id])) {
                    $nilaiMap[$a->siswa_id][$a->pembelajaran_id] = round((float)$a->avg_nilai, 1);
                }
            }
        }

        return [$rombels, $kelasId, $siswas, $mapels, $nilaiMap];
    }
}
