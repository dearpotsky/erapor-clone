<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Pembelajaran;
use App\Models\Siswa;
use App\Models\TujuanPembelajaran;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $rombelId = $request->get('rombel_id');
        $rombels = \App\Models\Rombel::reguler()->orderBy('tingkat')->orderBy('nama')->get();
        $pembelajarans = Pembelajaran::with(['rombel','mataPelajaran','guru'])
            ->withCount('tujuanPembelajarans')
            ->when($rombelId, fn($q) => $q->where('rombel_id', $rombelId))
            ->orderBy('rombel_id')->get();
        return view('penilaian.index', compact('pembelajarans','rombels','rombelId'));
    }

    public function show(Request $request, Pembelajaran $pembelajaran)
    {
        $jenis = $request->get('jenis', 'sumatif');
        if (!in_array($jenis, ['formatif','sumatif','pts','pas','akhir'])) $jenis = 'sumatif';
        $pembelajaran->load(['rombel','mataPelajaran','guru','tujuanPembelajarans' => fn($q)=>$q->orderBy('urutan')]);
        $siswas = Siswa::where('rombel_id', $pembelajaran->rombel_id)->orderBy('nama')->get();
        $nilais = Nilai::where('pembelajaran_id', $pembelajaran->id)->get();
        // map: [siswa_id][jenis][tujuan_pembelajaran_id or 0] => nilai
        $map = [];
        foreach ($nilais as $n) {
            $key = $n->tujuan_pembelajaran_id ?? 0;
            $map[$n->siswa_id][$n->jenis][$key] = $n;
        }
        $tps = $pembelajaran->tujuanPembelajarans;
        return view('penilaian.input', compact('pembelajaran','siswas','map','tps','jenis'));
    }

    public function import(Request $request, Pembelajaran $pembelajaran)
    {
        $data = $request->validate([
            'jenis' => 'required|in:formatif,sumatif,pts,pas,akhir',
            'file' => 'required|file|mimes:csv,txt|max:2048',
        ]);
        $jenis = $data['jenis'];

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        if (!$handle) return back()->withErrors(['file' => 'File CSV tidak bisa dibaca.']);
        $firstLine = fgets($handle); rewind($handle);
        $delimiter = substr_count((string)$firstLine, ';') > substr_count((string)$firstLine, ',') ? ';' : ',';
        $rows = [];
        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            if (isset($row[0])) $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', $row[0]);
            if (count(array_filter($row, fn($v) => trim((string)$v) !== '')) === 0) continue;
            $rows[] = $row;
        }
        fclose($handle);
        if (empty($rows)) return back()->withErrors(['file' => 'File CSV kosong.']);

        $norm = fn($v) => strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '_', (string)$v), '_'));
        $aliases = [
            'nama' => 'nama_siswa', 'nama_siswa' => 'nama_siswa', 'siswa' => 'nama_siswa', 'nama_lengkap' => 'nama_siswa',
            'nisn' => 'nisn', 'nis' => 'nis', 'peserta_didik_id' => 'peserta_didik_id',
            'kode_tp' => 'kode_tp', 'kode' => 'kode_tp', 'tp' => 'kode_tp', 'tp_kode' => 'kode_tp', 'kd_tp' => 'kode_tp',
            'tujuan_pembelajaran_id' => 'tujuan_pembelajaran_id', 'tp_id' => 'tujuan_pembelajaran_id',
            'nilai' => 'nilai', 'score' => 'nilai', 'angka' => 'nilai',
            'deskripsi' => 'deskripsi', 'deskripsi_capaian_kompetensi' => 'deskripsi',
            'capaian_kompetensi' => 'capaian_kompetensi', 'kompetensi' => 'capaian_kompetensi',
        ];
        $first = array_map($norm, $rows[0]);
        $mappedFirst = array_map(fn($h) => $aliases[$h] ?? $h, $first);
        $hasHeader = in_array('nama_siswa', $mappedFirst, true) || in_array('nisn', $mappedFirst, true) || in_array('nis', $mappedFirst, true) || in_array('peserta_didik_id', $mappedFirst, true);
        $header = $hasHeader ? $mappedFirst : null;
        $body = $hasHeader ? array_slice($rows,1) : $rows;

        $siswas = Siswa::where('rombel_id', $pembelajaran->rombel_id)->get();
        $tps = TujuanPembelajaran::where('pembelajaran_id', $pembelajaran->id)->get();
        $saved=0;$skipped=0;$errors=[];

        foreach ($body as $i => $cols) {
            $rec=[];
            if ($header) { foreach ($header as $idx=>$key) $rec[$key]=trim((string)($cols[$idx] ?? '')); }
            else {
                // Nama Siswa,Kode TP,Nilai atau Nama Siswa,Nilai untuk akhir
                if ($jenis === 'akhir') {
                    $rec=['nama_siswa'=>trim((string)($cols[0] ?? '')),'nilai'=>trim((string)($cols[1] ?? '')),'deskripsi'=>trim((string)($cols[2] ?? '')),'capaian_kompetensi'=>trim((string)($cols[3] ?? ''))];
                } else {
                    $rec=['nama_siswa'=>trim((string)($cols[0] ?? '')),'kode_tp'=>trim((string)($cols[1] ?? '')),'nilai'=>trim((string)($cols[2] ?? ''))];
                }
            }

            $nama = trim($rec['nama_siswa'] ?? '');
            $siswa = null;
            if (!empty($rec['peserta_didik_id'])) $siswa = $siswas->firstWhere('peserta_didik_id', $rec['peserta_didik_id']);
            if (!$siswa && !empty($rec['nisn'])) $siswa = $siswas->firstWhere('nisn', $rec['nisn']);
            if (!$siswa && !empty($rec['nis'])) $siswa = $siswas->firstWhere('nis', $rec['nis']);
            if (!$siswa && $nama !== '') $siswa = $siswas->first(fn($s)=>mb_strtolower($s->nama) === mb_strtolower($nama));
            if (!$siswa && ctype_digit($nama)) $siswa = $siswas->firstWhere('id', (int)$nama);
            if (!$siswa) { $skipped++; $errors[]='Baris '.($i+1+($hasHeader?1:0)).': siswa tidak ditemukan.'; continue; }

            $nilaiRaw = trim((string)($rec['nilai'] ?? ''));
            if ($nilaiRaw === '' || !is_numeric($nilaiRaw)) { $skipped++; $errors[]='Baris '.($i+1+($hasHeader?1:0)).': nilai kosong/bukan angka.'; continue; }
            $nilaiVal=(float)$nilaiRaw;

            $tp=null;
            if ($jenis !== 'akhir') {
                if (!empty($rec['tujuan_pembelajaran_id'])) $tp = $tps->firstWhere('id', (int)$rec['tujuan_pembelajaran_id']);
                if (!$tp && !empty($rec['kode_tp'])) {
                    $kode=mb_strtolower(trim($rec['kode_tp']));
                    $tp=$tps->first(fn($t)=>mb_strtolower((string)$t->kode_tp)===$kode || mb_strtolower($t->deskripsi)===$kode || mb_strtolower('TP'.$t->urutan)===$kode);
                }
                if (!$tp && isset($rec['kode_tp']) && ctype_digit($rec['kode_tp'])) $tp=$tps->firstWhere('urutan',(int)$rec['kode_tp']);
                if (!$tp && $tps->count()===1) $tp=$tps->first();
                if (!$tp) { $skipped++; $errors[]='Baris '.($i+1+($hasHeader?1:0)).': TP tidak ditemukan.'; continue; }
            }

            Nilai::updateOrCreate(
                ['pembelajaran_id'=>$pembelajaran->id,'siswa_id'=>$siswa->id,'jenis'=>$jenis,'tujuan_pembelajaran_id'=>$tp?->id],
                ['nilai'=>$nilaiVal, 'deskripsi'=>$rec['deskripsi'] ?? null, 'capaian_kompetensi'=>$rec['capaian_kompetensi'] ?? null]
            );
            $saved++;
        }

        $msg="Impor Nilai selesai: {$saved} disimpan, {$skipped} dilewati.";
        if (!empty($errors)) return back()->with('success',$msg)->withErrors(['file'=>implode(' ',array_slice($errors,0,5))]);
        return back()->with('success',$msg);
    }

    public function store(Request $request, Pembelajaran $pembelajaran)
    {
        $jenis = $request->input('jenis', 'sumatif');
        $nilaiInput = $request->input('nilai', []); // [siswa_id][tp_id or 0] => value
        $deskripsiInput = $request->input('deskripsi', []); // [siswa_id] => text (for akhir)
        $capaianInput = $request->input('capaian_kompetensi', []); // [siswa_id] => text

        foreach ($nilaiInput as $siswaId => $byTp) {
            foreach ($byTp as $tpId => $val) {
                if ($val === null || $val === '') continue;
                $tp = ((int)$tpId === 0) ? null : (int)$tpId;
                Nilai::updateOrCreate(
                    [
                        'pembelajaran_id' => $pembelajaran->id,
                        'siswa_id' => $siswaId,
                        'jenis' => $jenis,
                        'tujuan_pembelajaran_id' => $tp,
                    ],
                    [
                        'nilai' => $val,
                    ]
                );
            }
        }
        // save deskripsi/capaian for jenis 'akhir'
        foreach ($deskripsiInput as $siswaId => $desc) {
            if ($desc === null && !isset($nilaiInput[$siswaId])) continue;
            Nilai::updateOrCreate(
                [
                    'pembelajaran_id' => $pembelajaran->id,
                    'siswa_id' => $siswaId,
                    'jenis' => $jenis,
                    'tujuan_pembelajaran_id' => null,
                ],
                [
                    'deskripsi' => $desc,
                    'capaian_kompetensi' => $capaianInput[$siswaId] ?? null,
                ]
            );
        }

        return redirect()->route('nilai.show', ['pembelajaran' => $pembelajaran->id, 'jenis' => $jenis])->with('success', 'Nilai berhasil disimpan.');
    }
}
