<?php

namespace App\Http\Controllers;

use App\Models\KelompokMapel;
use Illuminate\Http\Request;

class KelompokMapelController extends Controller
{
    public function index() {
        $items = KelompokMapel::orderBy('urutan')->get();
        if ($items->isEmpty()) {
            foreach ([['A','Kelompok A',1],['B','Kelompok B',1],['C','Mata Pelajaran Wajib',1],['D','Mata Pelajaran Pilihan',1],['E','Kelompok E',0],['F','Kelompok F',0]] as $i=>$r) {
                KelompokMapel::create(['kode'=>$r[0],'nama'=>$r[1],'is_aktif'=>(bool)$r[2],'urutan'=>$i+1]);
            }
            $items = KelompokMapel::orderBy('urutan')->get();
        }
        return view('referensi.kelompok_mapel', compact('items'));
    }
    public function store(Request $request) {
        foreach ($request->input('items', []) as $id => $row) {
            KelompokMapel::where('id',$id)->update(['nama'=>$row['nama'] ?? '', 'is_aktif'=>!empty($row['is_aktif'])]);
        }
        return back()->with('success','Kelompok mapel disimpan.');
    }
}
