<?php

namespace App\Http\Controllers;

use App\Models\KoneksiDapodik;
use App\Services\DapodikService;
use Illuminate\Http\Request;

class KoneksiDapodikController extends Controller
{
    public function index() { $koneksis = KoneksiDapodik::all(); return view('admin.koneksi', compact('koneksis')); }
    public function store(Request $request) {
        KoneksiDapodik::create($request->validate(['nama_koneksi'=>'required','ip_erapor'=>'nullable','ip_dapodik'=>'nullable','key'=>'nullable','npsn'=>'nullable']));
        return back()->with('success','Koneksi disimpan.');
    }
    public function update(Request $request, KoneksiDapodik $koneksiDapodik) {
        $koneksiDapodik->update($request->validate(['nama_koneksi'=>'required','ip_erapor'=>'nullable','ip_dapodik'=>'nullable','key'=>'nullable','npsn'=>'nullable']));
        return back()->with('success','Koneksi diperbarui.');
    }
    public function destroy(KoneksiDapodik $koneksiDapodik) { $koneksiDapodik->delete(); return back()->with('success','Koneksi dihapus.'); }
    public function tes(Request $request)
    {
        $koneksi = KoneksiDapodik::first();
        $ip = $request->input('ip_dapodik', $koneksi->ip_dapodik ?? '');
        $key = $request->input('key', $koneksi->key ?? '');
        $npsn = $request->input('npsn', $koneksi->npsn ?? '');
        if (!$npsn) return back()->withErrors(['koneksi' => 'NPSN belum diisi.']);
        if (!$ip) return back()->withErrors(['koneksi' => 'URL/IP Dapodik belum diisi.']);
        try {
            $service = DapodikService::fromConfig($ip, $key, $npsn);
            $sekolah = $service->testConnection();
            return back()->with('success', 'Terhubung dengan Dapodik ' . ($sekolah['nama'] ?? '') . ' (NPSN ' . ($sekolah['npsn'] ?? $npsn) . ').');
        } catch (\Throwable $e) {
            return back()->withErrors(['koneksi' => 'Gagal konek: ' . $e->getMessage()]);
        }
    }
}
