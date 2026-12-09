<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use App\Models\Guru;
use Illuminate\Http\Request;

class DataEkstrakurikulerController extends Controller
{
    public function index() {
        $items = Ekstrakurikuler::orderBy('nama')->get();
        $gurus = Guru::orderBy('nama')->get();
        return view('referensi.ekskul', compact('items','gurus'));
    }
    public function store(Request $request) {
        Ekstrakurikuler::create($request->validate(['nama'=>'required','nama_singkat'=>'nullable','guru_id'=>'nullable|exists:gurus,id']));
        return back()->with('success','Ekstrakurikuler ditambahkan.');
    }
    public function destroy(Ekstrakurikuler $ekstrakurikuler) { $ekstrakurikuler->delete(); return back()->with('success','Dihapus.'); }
}
