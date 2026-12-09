<?php

namespace App\Http\Controllers;

use App\Models\Sekolah;
use Illuminate\Http\Request;

class SekolahController extends Controller
{
    public function index()
    {
        $sekolah = Sekolah::find(session('sekolah_id')) ?? Sekolah::first();
        return view('referensi.sekolah', compact('sekolah'));
    }

    public function updateKs(Request $request, Sekolah $sekolah)
    {
        $data = $request->validate([
            'kepala_sekolah' => 'required|string|max:255',
            'nip_kepala_sekolah' => 'nullable|string|max:30',
        ]);
        $sekolah->update($data);
        return back()->with('success', 'Data Kepala Sekolah berhasil disimpan.');
    }
}
