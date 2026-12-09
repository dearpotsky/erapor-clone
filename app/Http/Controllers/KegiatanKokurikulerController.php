<?php

namespace App\Http\Controllers;

use App\Models\KegiatanKokurikuler;
use App\Models\TemaKokurikuler;
use Illuminate\Http\Request;

class KegiatanKokurikulerController extends Controller
{
    public function index(Request $request) {
        $temas = TemaKokurikuler::where('is_aktif', true)->orderBy('nama')->get();
        $temaId = $request->get('tema_id');
        $fase = $request->get('fase');
        $items = KegiatanKokurikuler::with('tema')
            ->when($temaId, fn($q) => $q->where('tema_kokurikuler_id', $temaId))
            ->when($fase, fn($q) => $q->where('fase', $fase))
            ->orderBy('fase')->orderBy('kelas')->get();
        return view('kokurikuler.kegiatan', compact('temas','temaId','fase','items'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'tema_id' => 'required|exists:tema_kokurikulers,id',
            'fase' => 'required|in:A,B,C',
            'kelas' => 'nullable|string|max:50',
            'deskripsi' => 'required|string',
        ]);
        KegiatanKokurikuler::create([
            'tema_kokurikuler_id' => $data['tema_id'],
            'fase' => $data['fase'],
            'kelas' => $data['kelas'] ?? null,
            'deskripsi' => $data['deskripsi'],
        ]);
        return back()->with('success','Kegiatan kokurikuler disimpan.');
    }

    public function destroy(KegiatanKokurikuler $kokurikuler) {
        $kokurikuler->delete();
        return back()->with('success','Kegiatan kokurikuler dihapus.');
    }
}
