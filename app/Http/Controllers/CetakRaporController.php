<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\CatatanWalas;
use App\Models\Kenaikan;
use App\Models\Nilai;
use App\Models\NilaiEkstrakurikuler;
use App\Models\Pembelajaran;
use App\Models\Rombel;
use App\Models\Sekolah;
use App\Models\Siswa;
use Illuminate\Http\Request;

class CetakRaporController extends Controller
{
    public function index(Request $request)
    {
        $rombels = Rombel::reguler()->orderBy('tingkat')->orderBy('nama')->get();
        $kelasId = $request->get('kelas_id');
        $siswas = $kelasId ? Siswa::where('rombel_id', $kelasId)->orderBy('nama')->get() : collect();
        return view('cetak.rapor', compact('rombels', 'kelasId', 'siswas'));
    }

    public function show(Request $request, Siswa $siswa)
    {
        $siswa->load('rombel.waliKelas', 'rombel.sekolah');
        $sekolah = $siswa->rombel->sekolah ?? Sekolah::aktif();
        $semester = session('semester', '20261');
        $tahun = session('semester_label') ? explode(' ', session('semester_label'))[0] : '2026/2027';
        $semesterLabel = session('semester_label', $semester);

        $pembelajarans = Pembelajaran::with(['mataPelajaran', 'guru'])
            ->where('rombel_id', $siswa->rombel_id)->get();

        $nilaiRows = [];
        foreach ($pembelajarans as $p) {
            $akhir = Nilai::where('pembelajaran_id', $p->id)->where('siswa_id', $siswa->id)->where('jenis', 'akhir')->first();
            $nilai = $akhir->nilai ?? null;
            $deskripsi = $akhir->deskripsi ?? null;
            if ($nilai === null) {
                $avg = Nilai::where('pembelajaran_id', $p->id)->where('siswa_id', $siswa->id)->where('jenis', 'sumatif')->whereNotNull('nilai')->avg('nilai');
                $nilai = $avg ? round($avg, 0) : null;
            }
            if (!$deskripsi) {
                // generate simple deskripsi from TP achievements
                $tuntas = \App\Models\TujuanPembelajaran::where('pembelajaran_id', $p->id)->orderBy('urutan')->get();
                $parts = [];
                foreach ($tuntas as $tp) {
                    $n = Nilai::where('pembelajaran_id', $p->id)->where('siswa_id', $siswa->id)->where('tujuan_pembelajaran_id', $tp->id)->whereIn('jenis', ['sumatif','formatif'])->avg('nilai');
                    if ($n !== null) {
                        $parts[] = ($n >= 75 ? 'Menunjukkan penguasaan dalam ' : 'Perlu bimbingan dalam ') . lcfirst(rtrim($tp->deskripsi, '.')) . '.';
                    }
                }
                $deskripsi = implode(' ', array_slice($parts, 0, 3));
            }
            $nilaiRows[] = [
                'mapel' => $p->mataPelajaran->nama ?? '-',
                'nilai' => $nilai,
                'deskripsi' => $deskripsi ?: '-',
            ];
        }

        $absensi = Absensi::where('siswa_id', $siswa->id)->where('rombel_id', $siswa->rombel_id)->where('semester', $semester)->first();
        $catatan = CatatanWalas::where('siswa_id', $siswa->id)->where('rombel_id', $siswa->rombel_id)->where('semester', $semester)->first();
        $kenaikan = Kenaikan::where('siswa_id', $siswa->id)->where('rombel_id', $siswa->rombel_id)->where('semester', $semester)->first();
        $ekskuls = NilaiEkstrakurikuler::with('ekstrakurikuler')->where('siswa_id', $siswa->id)->where('rombel_id', $siswa->rombel_id)->where('semester', $semester)->get();

        $num = fn($key, $default) => is_numeric($request->get($key)) ? max(0,(float)$request->get($key)) : $default;
        $print = [
            'kertas' => in_array($request->get('kertas','A4'), ['A4','F4'], true) ? $request->get('kertas','A4') : 'A4',
            'kiri' => $num('kiri', 20),
            'kanan' => $num('kanan', 20),
            'atas' => $num('atas', 20),
            'bawah' => $num('bawah', 10),
            'halawal' => max(1,(int)$num('halawal', 1)),
            'isittd' => $request->get('isittd','Tanpa Tanda Tangan'),
            'posisittdks' => $request->get('posisittdks','Sejajar Wali Kelas'),
            'isiwali' => $request->get('isiwali','Tanpa Nama Wali Kelas'),
            'smtke' => max(1,(int)$num('smtke', 1)),
        ];
        $size = $print['kertas'] === 'F4' ? '215mm 330mm' : 'A4';
        $margin = $print['atas'].'mm '.$print['kanan'].'mm '.$print['bawah'].'mm '.$print['kiri'].'mm';
        $pageCss = "@page { size: {$size}; margin: {$margin}; }";

        return view('cetak.rapor_print', compact('siswa','sekolah','semesterLabel','tahun','nilaiRows','absensi','catatan','kenaikan','ekskuls','print','pageCss'));
    }
}
