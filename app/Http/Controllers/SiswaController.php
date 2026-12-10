<?php

namespace App\Http\Controllers;

use App\Models\Rombel;
use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        // Daftar rombel tetap disiapkan untuk pilihan pada modal edit siswa.
        $rombels = Rombel::reguler()->orderBy('tingkat')->orderBy('nama')->get();
        $q = $request->get('q');
        $siswas = Siswa::with('rombel')
            ->when($q, fn($qr) => $qr->where(function($w) use ($q) {
                $w->whereRaw('LOWER(nama) LIKE ?', ['%' . mb_strtolower($q) . '%'])
                  ->orWhere('nisn', 'like', "%$q%")
                  ->orWhere('nis', 'like', "%$q%");
            }))
            ->orderBy('nama')->get();
        return view('referensi.siswa', compact('siswas', 'rombels', 'q'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $siswa->update($request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'nullable|string|max:30',
            'nisn' => 'nullable|string|max:30',
            'jenis_kelamin' => 'nullable|in:L,P',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'agama' => 'nullable|string|max:50',
            'rombel_id' => 'nullable|exists:rombels,id',
            'status' => 'nullable|string|max:20',
        ]));
        return back()->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return back()->with('success', 'Data siswa dihapus.');
    }
}
