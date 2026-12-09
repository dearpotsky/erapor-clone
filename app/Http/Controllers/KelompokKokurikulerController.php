<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\KelompokKokurikuler;
use Illuminate\Http\Request;

class KelompokKokurikulerController extends Controller
{
    public function index(Request $request)
    {
        $items = KelompokKokurikuler::with('koordinator')->orderBy('fase')->orderBy('nama')->get();
        $gurus = Guru::orderBy('nama')->get();
        $guruMap = $gurus->keyBy('id');
        return view('kokurikuler.kelompok', compact('items','gurus','guruMap'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'fase' => 'required|in:A,B,C',
            'koordinator_guru_id' => 'nullable|exists:gurus,id',
            'anggota' => 'nullable|array',
            'anggota.*' => 'exists:gurus,id',
            'keterangan' => 'nullable|string',
        ]);
        KelompokKokurikuler::create($data);
        return back()->with('success','Kelompok kokurikuler disimpan.');
    }

    public function destroy(KelompokKokurikuler $kelompokKokurikuler)
    {
        $kelompokKokurikuler->delete();
        return back()->with('success','Kelompok kokurikuler dihapus.');
    }
}
