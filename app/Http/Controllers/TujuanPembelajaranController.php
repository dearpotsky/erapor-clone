<?php

namespace App\Http\Controllers;

use App\Models\Pembelajaran;
use App\Models\TujuanPembelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class TujuanPembelajaranController extends Controller
{
    public function index(Request $request)
    {
        $pembelajaranId = $request->get('pembelajaran_id');
        $pembelajarans = Pembelajaran::with(['rombel','mataPelajaran','guru'])->orderBy('rombel_id')->get();
        $selected = $pembelajaranId ? Pembelajaran::with(['rombel','mataPelajaran','guru','tujuanPembelajarans' => fn($q)=>$q->orderBy('urutan')])->find($pembelajaranId) : null;
        $tps = $selected ? $selected->tujuanPembelajarans : collect();
        return view('penilaian.tujuan_pembelajaran', compact('pembelajarans','selected','tps','pembelajaranId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pembelajaran_id' => 'required|exists:pembelajarans,id',
            'kode_tp' => 'nullable|string|max:50',
            'deskripsi' => 'required|string',
            'urutan' => 'nullable|integer|min:0',
        ]);
        $data['urutan'] = $data['urutan'] ?? 0;
        TujuanPembelajaran::create($data);
        return redirect()->route('tujuan-pembelajaran.index', ['pembelajaran_id' => $data['pembelajaran_id']])->with('success','Tujuan pembelajaran ditambahkan.');
    }

    public function import(Request $request)
    {
        $data = $request->validate([
            'pembelajaran_id' => 'required|exists:pembelajarans,id',
            'file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $path = $request->file('file')->getRealPath();
        $handle = fopen($path, 'r');
        if (!$handle) return back()->withErrors(['file' => 'File CSV tidak bisa dibaca.']);

        $rows = [];
        $firstLine = fgets($handle);
        rewind($handle);
        $delimiter = substr_count((string)$firstLine, ';') > substr_count((string)$firstLine, ',') ? ';' : ',';
        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            // buang BOM
            if (isset($row[0])) $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', $row[0]);
            if (count(array_filter($row, fn($v) => trim((string)$v) !== '')) === 0) continue;
            $rows[] = $row;
        }
        fclose($handle);
        if (empty($rows)) return back()->withErrors(['file' => 'File CSV kosong.']);

        $norm = fn($v) => strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '_', (string)$v), '_'));
        $aliases = [
            'kode' => 'kode_tp',
            'kode_tp' => 'kode_tp',
            'kd_tp' => 'kode_tp',
            'kode_tujuan_pembelajaran' => 'kode_tp',
            'no' => 'urutan',
            'nomor' => 'urutan',
            'nomor_urut' => 'urutan',
            'urutan' => 'urutan',
            'deskripsi' => 'deskripsi',
            'deskripsi_tp' => 'deskripsi',
            'deskripsi_tujuan_pembelajaran' => 'deskripsi',
            'tujuan_pembelajaran' => 'deskripsi',
            'tp' => 'deskripsi',
            'nama' => 'deskripsi',
        ];

        $first = array_map($norm, $rows[0]);
        $mappedFirst = array_map(fn($h) => $aliases[$h] ?? $h, $first);
        $hasHeader = in_array('deskripsi', $mappedFirst, true) || in_array('kode_tp', $mappedFirst, true);
        $header = $hasHeader ? $mappedFirst : null;
        $body = $hasHeader ? array_slice($rows, 1) : $rows;

        $created = 0; $skipped = 0; $errors = [];
        $nextUrutan = TujuanPembelajaran::where('pembelajaran_id', $data['pembelajaran_id'])->max('urutan') + 1;

        foreach ($body as $i => $cols) {
            $rec = [];
            if ($header) {
                foreach ($header as $idx => $key) $rec[$key] = trim((string)($cols[$idx] ?? ''));
            } else {
                // Format sederhana: kode_tp,deskripsi,urutan atau deskripsi
                if (count($cols) >= 3) {
                    $rec = ['kode_tp' => trim((string)$cols[0]), 'deskripsi' => trim((string)$cols[1]), 'urutan' => trim((string)$cols[2])];
                } elseif (count($cols) === 2) {
                    $rec = ['kode_tp' => trim((string)$cols[0]), 'deskripsi' => trim((string)$cols[1])];
                } else {
                    $rec = ['deskripsi' => trim((string)($cols[0] ?? ''))];
                }
            }

            $deskripsi = trim($rec['deskripsi'] ?? $rec['tujuan_pembelajaran'] ?? '');
            if ($deskripsi === '') { $skipped++; $errors[] = 'Baris ' . ($i + 1 + ($hasHeader ? 1 : 0)) . ': deskripsi kosong.'; continue; }

            $kode = trim($rec['kode_tp'] ?? '');
            $urutan = isset($rec['urutan']) && is_numeric($rec['urutan']) ? (int)$rec['urutan'] : $nextUrutan++;

            // Hindari duplikat kode+deskripsi
            $existsQuery = TujuanPembelajaran::where('pembelajaran_id', $data['pembelajaran_id'])->where('deskripsi', $deskripsi);
            if ($kode !== '') $existsQuery->where('kode_tp', $kode);
            if ($existsQuery->exists()) { $skipped++; continue; }

            TujuanPembelajaran::create([
                'pembelajaran_id' => $data['pembelajaran_id'],
                'kode_tp' => $kode !== '' ? $kode : null,
                'deskripsi' => $deskripsi,
                'urutan' => $urutan,
            ]);
            $created++;
        }

        $msg = "Impor TP selesai: {$created} ditambahkan, {$skipped} dilewati.";
        if (!empty($errors)) return back()->with('success', $msg)->withErrors(['file' => implode(' ', array_slice($errors, 0, 5))]);
        return redirect()->route('tujuan-pembelajaran.index', ['pembelajaran_id' => $data['pembelajaran_id']])->with('success', $msg);
    }

    public function template()
    {
        $content = "kode_tp,deskripsi,urutan\nTP1,\"Siswa dapat menjelaskan konsep...\",1\nTP2,\"Siswa dapat menerapkan...\",2\n";
        return Response::streamDownload(fn() => print($content), 'format_impor_tp.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function destroy(TujuanPembelajaran $tujuanPembelajaran)
    {
        $pid = $tujuanPembelajaran->pembelajaran_id;
        $tujuanPembelajaran->delete();
        return redirect()->route('tujuan-pembelajaran.index', ['pembelajaran_id' => $pid])->with('success','Tujuan pembelajaran dihapus.');
    }
}
