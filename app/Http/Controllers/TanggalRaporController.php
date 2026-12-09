<?php

namespace App\Http\Controllers;

use App\Models\TanggalRapor;
use Illuminate\Http\Request;

class TanggalRaporController extends Controller
{
    public function index() { $items = TanggalRapor::orderByDesc('semester')->get(); return view('referensi.tanggal_rapor', compact('items')); }
    public function store(Request $request) {
        $data = $request->validate(['semester'=>'required','semester_label'=>'nullable','tanggal_rapor'=>'required|date','tempat'=>'required','semester_ke'=>'nullable|integer','ttd_tiap_halaman'=>'nullable']);
        $data['ttd_tiap_halaman'] = $request->boolean('ttd_tiap_halaman');
        $data['semester_label'] = $data['semester_label'] ?: \App\Http\Controllers\AuthController::semesterLabel($data['semester']);
        TanggalRapor::create($data);
        return back()->with('success','Tanggal rapor ditambahkan.');
    }
    public function update(Request $request, TanggalRapor $tanggalRapor) {
        $data = $request->validate(['semester'=>'required','semester_label'=>'nullable','tanggal_rapor'=>'required|date','tempat'=>'required','semester_ke'=>'nullable|integer','ttd_tiap_halaman'=>'nullable']);
        $data['ttd_tiap_halaman'] = $request->boolean('ttd_tiap_halaman');
        $tanggalRapor->update($data);
        return back()->with('success','Tanggal rapor diperbarui.');
    }
    public function destroy(TanggalRapor $tanggalRapor) { $tanggalRapor->delete(); return back()->with('success','Dihapus.'); }
}
