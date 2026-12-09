<?php

namespace App\Http\Controllers;

use App\Models\TemaKokurikuler;
use Illuminate\Http\Request;

class TemaKokurikulerController extends Controller
{
    public function index() { $items = TemaKokurikuler::orderBy('id')->get(); return view('kokurikuler.tema', compact('items')); }
    public function store(Request $request) { TemaKokurikuler::create($request->validate(['nama'=>'required'])); return back()->with('success','Tema ditambahkan.'); }
    public function destroy(TemaKokurikuler $temaKokurikuler) { $temaKokurikuler->delete(); return back()->with('success','Tema dihapus.'); }
}
