<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $mode = $request->get('mode');
        $mapels = MataPelajaran::when($q, fn($qr) => $qr->whereRaw('LOWER(nama) LIKE ?', ['%' . mb_strtolower($q) . '%']))
            ->orderByRaw('CASE WHEN urutan IS NULL THEN 1 ELSE 0 END')
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();
        return view('referensi.mapel', compact('mapels', 'q', 'mode'));
    }

    public function store(Request $request)
    {
        MataPelajaran::create($request->validate([
            'nama' => 'required|string|max:255',
            'nama_singkat' => 'nullable|string|max:50',
            'kode' => 'nullable|string|max:30',
            'kelompok' => 'nullable|string|max:50',
            'urutan' => 'nullable|integer',
            'is_muatan_lokal' => 'nullable|boolean',
            'is_transkrip' => 'nullable|boolean',
        ]));
        return back()->with('success', 'Mata pelajaran ditambahkan.');
    }

    public function update(Request $request, MataPelajaran $mataPelajaran)
    {
        $mataPelajaran->update($request->validate([
            'nama' => 'required|string|max:255',
            'nama_singkat' => 'nullable|string|max:50',
            'kode' => 'nullable|string|max:30',
            'kelompok' => 'nullable|string|max:50',
            'urutan' => 'nullable|integer',
            'is_muatan_lokal' => 'nullable|boolean',
            'is_transkrip' => 'nullable|boolean',
        ]));
        return back()->with('success', 'Mata pelajaran diperbarui.');
    }

    public function bulkUpdate(Request $request)
    {
        foreach ($request->input('mapels', []) as $id => $row) {
            MataPelajaran::where('id', $id)->update([
                'nama_singkat' => $row['nama_singkat'] ?? null,
                'is_transkrip' => !empty($row['is_transkrip']),
                'is_aktif' => true,
            ]);
        }
        return redirect()->route('mapel.index')->with('success', 'Perubahan mata pelajaran disimpan.');
    }

    public function destroy(MataPelajaran $mataPelajaran)
    {
        $mataPelajaran->delete();
        return back()->with('success', 'Mata pelajaran dihapus.');
    }
}
