<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Rombel;
use App\Models\Siswa;
use Illuminate\Http\Request;

class RombelController extends Controller
{
    /** Tab Data Kelas persis seperti e-Rapor asli. */
    private const TABS = ['Reguler', 'Pilihan', 'Ekskul', 'Lainnya'];

    public function index(Request $request)
    {
        $jenis = in_array($request->get('jenis'), self::TABS, true) ? $request->get('jenis') : 'Reguler';

        $base = Rombel::with(['waliKelas', 'siswas' => fn ($q) => $q->orderBy('nama')])
            ->withCount('siswas')
            ->orderBy('tingkat')
            ->orderBy('nama');

        $tabRombels = [
            'Reguler' => (clone $base)->whereIn('jenis_rombel', ['Reguler', 'Kelas', 'Kelas Reguler'])->get(),
            'Pilihan' => (clone $base)->where('jenis_rombel', 'Pilihan')->get(),
            'Ekskul' => (clone $base)->whereIn('jenis_rombel', ['Ekskul', 'Ekstrakurikuler'])->get(),
            'Lainnya' => (clone $base)->whereNotIn('jenis_rombel', [
                'Reguler', 'Kelas', 'Kelas Reguler', 'Pilihan', 'Ekskul', 'Ekstrakurikuler',
            ])->get(),
        ];

        // Dapodik tidak menyediakan daftar anggota rombel ekskul lewat Web Service
        // (getAnggotaRombel 404), jadi semua siswa ditampilkan sebagai anggota.
        $semuaSiswa = Siswa::orderBy('nama')->get();
        $tabRombels['Ekskul']->each(function (Rombel $rombel) use ($semuaSiswa) {
            $rombel->anggota = $rombel->siswas_count > 0 ? $rombel->siswas : $semuaSiswa;
            $rombel->anggota_count = $rombel->anggota->count();
        });

        $gurus = Guru::orderBy('nama')->get();

        return view('referensi.rombel', compact('tabRombels', 'gurus', 'jenis'));
    }

    public function store(Request $request)
    {
        Rombel::create($request->validate([
            'nama' => 'required|string|max:50',
            'tingkat' => 'nullable|integer|min:1|max:6',
            'fase' => 'nullable|string|max:5',
            'kurikulum' => 'nullable|string|max:100',
            'jenis_rombel' => 'nullable|string|max:30',
            'wali_kelas_id' => 'nullable|exists:gurus,id',
            'tahun_pelajaran' => 'nullable|string|max:20',
            'semester' => 'nullable|string|max:10',
        ]));
        return back()->with('success', 'Rombel berhasil ditambahkan.');
    }

    public function update(Request $request, Rombel $rombel)
    {
        $rombel->update($request->validate([
            'nama' => 'required|string|max:50',
            'tingkat' => 'nullable|integer|min:1|max:6',
            'fase' => 'nullable|string|max:5',
            'kurikulum' => 'nullable|string|max:100',
            'jenis_rombel' => 'nullable|string|max:30',
            'wali_kelas_id' => 'nullable|exists:gurus,id',
            'tahun_pelajaran' => 'nullable|string|max:20',
            'semester' => 'nullable|string|max:10',
        ]));
        return back()->with('success', 'Rombel berhasil diperbarui.');
    }

    public function destroy(Rombel $rombel)
    {
        $rombel->delete();
        return back()->with('success', 'Rombel dihapus.');
    }
}
