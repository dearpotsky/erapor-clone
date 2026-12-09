<?php

namespace App\Http\Controllers;

use App\Models\Rombel;
use App\Models\Sekolah;
use App\Models\Siswa;
use Illuminate\Http\Request;

class PelengkapRaporController extends Controller
{
    public function index(Request $request)
    {
        $rombels = Rombel::orderBy('tingkat')->orderBy('nama')->get();
        $kelasId = $request->get('kelas_id');
        $siswaId = $request->get('siswa_id');
        $siswas = $kelasId ? Siswa::where('rombel_id', $kelasId)->orderBy('nama')->get() : collect();
        $siswa = $siswaId ? Siswa::with('rombel.waliKelas')->find($siswaId) : null;
        $sekolah = Sekolah::first();
        return view('cetak.pelengkap', compact('rombels','kelasId','siswas','siswaId','siswa','sekolah'));
    }
}
