<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\MataPelajaran;
use App\Models\Pembelajaran;
use App\Models\Rombel;
use App\Models\SubPembelajaran;
use Illuminate\Http\Request;

class PembelajaranController extends Controller
{
    public function index(Request $request)
    {
        $pembelajarans = Pembelajaran::with(['rombel', 'mataPelajaran', 'guru', 'subPembelajarans.mataPelajaran'])
            ->get()
            ->sortBy(function ($p) {
                $prioritas = match ($p->mataPelajaran->nama ?? '') {
                    'Pendidikan Agama Islam dan Budi Pekerti' => 0,
                    'Guru Kelas SD/MI/SLB' => 1,
                    'Pendidikan Jasmani, Olahraga, dan Kesehatan' => 2,
                    default => 3,
                };
                return sprintf('%03d-%03d-%d-%s', $p->rombel->tingkat ?? 99, $prioritas, $p->mataPelajaran->urutan ?? 99, $p->id);
            })
            ->values();

        $mapels = MataPelajaran::orderBy('urutan')->orderBy('nama')->get();
        $rombels = Rombel::whereIn('jenis_rombel', ['Reguler', 'Kelas', 'Kelas Reguler'])
            ->orderBy('tingkat')->orderBy('nama')->get();
        $gurus = Guru::orderBy('nama')->get();

        return view('referensi.pembelajaran', compact('pembelajarans', 'mapels', 'rombels', 'gurus'));
    }

    public function store(Request $request)
    {
        Pembelajaran::create($request->validate([
            'rombel_id' => 'required|exists:rombels,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'guru_id' => 'nullable|exists:gurus,id',
            'kkm' => 'nullable|integer',
        ]));
        return back()->with('success', 'Pembelajaran ditambahkan.');
    }

    public function update(Request $request, Pembelajaran $pembelajaran)
    {
        $pembelajaran->update($request->validate([
            'rombel_id' => 'required|exists:rombels,id',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'guru_id' => 'nullable|exists:gurus,id',
            'kkm' => 'nullable|integer',
        ]));
        return back()->with('success', 'Pembelajaran diperbarui.');
    }

    public function storeSub(Request $request, Pembelajaran $pembelajaran)
    {
        $data = $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
        ]);

        $mapel = MataPelajaran::findOrFail($data['mata_pelajaran_id']);
        if ($mapel->nama === 'Guru Kelas SD/MI/SLB') {
            return back()->with('error', 'Mapel Guru Kelas tidak dapat dijadikan sub pembelajaran.');
        }

        $exists = SubPembelajaran::where('pembelajaran_id', $pembelajaran->id)
            ->where('mata_pelajaran_id', $mapel->id)
            ->exists();
        if ($exists) {
            return back()->with('error', 'Mapel tersebut sudah menjadi sub pembelajaran.');
        }

        $urutan = (int) SubPembelajaran::where('pembelajaran_id', $pembelajaran->id)->max('urutan') + 1;
        SubPembelajaran::create([
            'pembelajaran_id' => $pembelajaran->id,
            'mata_pelajaran_id' => $mapel->id,
            'urutan' => $urutan,
        ]);

        return back()->with('success', 'Sub pembelajaran ' . $mapel->nama . ' ditambahkan.');
    }

    public function destroySub(SubPembelajaran $subPembelajaran)
    {
        $nama = $subPembelajaran->mataPelajaran->nama ?? 'Sub pembelajaran';
        $subPembelajaran->delete();
        return back()->with('success', 'Sub pembelajaran ' . $nama . ' dihapus.');
    }

    public function destroy(Pembelajaran $pembelajaran)
    {
        $nama = $pembelajaran->mataPelajaran->nama ?? '';
        if (in_array($nama, ['Pendidikan Agama Islam dan Budi Pekerti', 'Guru Kelas SD/MI/SLB'], true)) {
            return back()->with('error', 'Pembelajaran ' . $nama . ' tidak dapat dihapus.');
        }
        $pembelajaran->delete();
        return back()->with('success', 'Pembelajaran dihapus.');
    }
}
