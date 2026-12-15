<?php

namespace App\Http\Controllers;

use App\Models\Rombel;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FotoSiswaController extends Controller
{
    public function index(Request $request)
    {
        $rombels = Rombel::reguler()->orderBy('tingkat')->orderBy('nama')->get();
        $rombelId = $request->get('rombel_id');
        $siswas = Siswa::with('rombel')
            ->when($rombelId, fn($q) => $q->where('rombel_id', $rombelId))
            ->orderBy('nama')->get();
        return view('referensi.foto_siswa', compact('rombels', 'rombelId', 'siswas'));
    }

    public function upload(Request $request, Siswa $siswa)
    {
        $request->validate(['foto' => 'required|image|mimes:jpg,jpeg,png|max:2048']);
        $file = $request->file('foto');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
            Storage::disk('public')->delete($siswa->foto);
        }
        $path = $file->storeAs('foto-siswa', $siswa->id . '.' . $ext, 'public');
        $siswa->update(['foto' => $path]);
        return back()->with('success', 'Foto ' . $siswa->nama . ' diupload.');
    }

    public function reset(Siswa $siswa)
    {
        if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
            Storage::disk('public')->delete($siswa->foto);
        }
        $siswa->update(['foto' => null]);
        return back()->with('success','Foto ' . $siswa->nama . ' dihapus.');
    }
}
