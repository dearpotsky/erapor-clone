<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $mode = $request->get('mode');

        // Mengikuti e-Rapor asli: daftar hanya berisi PTK Guru + Kepala Sekolah (tanpa filter jenis PTK).
        $gurus = Guru::query()
            ->when($q, fn($qr) => $qr->where(function ($w) use ($q) {
                $w->whereRaw('LOWER(nama) LIKE ?', ['%' . mb_strtolower($q) . '%'])
                  ->orWhere('nip', 'like', "%$q%")
                  ->orWhere('nuptk', 'like', "%$q%");
            }))
            ->where(function ($w) {
                $w->whereRaw("LOWER(jenis_ptk) LIKE '%guru%'")
                  ->orWhereRaw("LOWER(jenis_ptk) LIKE '%kepala sekolah%'");
            })
            ->orderByRaw("CASE WHEN LOWER(jenis_ptk) LIKE '%kepala sekolah%' THEN 0 WHEN LOWER(jenis_ptk) LIKE '%guru%' THEN 1 ELSE 2 END")
            ->orderBy('nama')
            ->get();

        return view('referensi.guru', compact('gurus', 'q', 'mode'));
    }

    public function update(Request $request, Guru $guru)
    {
        $guru->update($request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|string|max:30',
            'nuptk' => 'nullable|string|max:30',
            'jenis_kelamin' => 'nullable|in:L,P',
            'jenis_ptk' => 'nullable|string|max:100',
            'gelar_depan' => 'nullable|string|max:50',
            'gelar_belakang' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
        ]));
        return back()->with('success', 'Data guru berhasil diperbarui.');
    }

    public function bulkUpdate(Request $request)
    {
        foreach ($request->input('gurus', []) as $id => $row) {
            Guru::where('id', $id)->update([
                'nip' => $row['nip'] ?? null,
                'gelar_depan' => $row['gelar_depan'] ?? null,
                'gelar_belakang' => $row['gelar_belakang'] ?? null,
            ]);
        }
        return redirect()->route('guru.index')->with('success', 'Perubahan gelar dan NIP guru berhasil disimpan.');
    }

    public function destroy(Guru $guru)
    {
        $guru->delete();
        return back()->with('success', 'Data guru dihapus.');
    }
}
