<?php

namespace App\Http\Controllers;

use App\Models\KoneksiDapodik;
use App\Services\DapodikService;
use Illuminate\Http\Request;

class KoneksiDapodikController extends Controller
{
    public function index() { $koneksis = KoneksiDapodik::all(); return view('admin.koneksi', compact('koneksis')); }
    public function store(Request $request) {
        $data = $this->validated($request);
        $data['ip_dapodik'] = DapodikService::normalizeBaseUrl((string) ($data['ip_dapodik'] ?? ''));
        KoneksiDapodik::create($data);
        return back()->with('success','Koneksi disimpan.');
    }
    public function update(Request $request, KoneksiDapodik $koneksiDapodik) {
        $data = $this->validated($request);
        $data['ip_dapodik'] = DapodikService::normalizeBaseUrl((string) ($data['ip_dapodik'] ?? ''));
        $koneksiDapodik->update($data);
        return back()->with('success','Koneksi diperbarui.');
    }
    public function destroy(KoneksiDapodik $koneksiDapodik) { $koneksiDapodik->delete(); return back()->with('success','Koneksi dihapus.'); }

    public function tes(Request $request)
    {
        $koneksi = KoneksiDapodik::first();
        $ip = (string) $request->input('ip_dapodik', $koneksi->ip_dapodik ?? '');
        $key = (string) $request->input('key', $koneksi->key ?? '');
        $npsn = (string) $request->input('npsn', $koneksi->npsn ?? '');
        if ($npsn === '') return back()->withErrors(['koneksi' => 'NPSN belum diisi.']);
        if ($ip === '') return back()->withErrors(['koneksi' => 'URL/IP Dapodik belum diisi.']);
        try {
            $service = DapodikService::fromConfig($ip, $key, $npsn);
            $sekolah = $service->testConnection();
            return back()->with('success', 'Terhubung dengan Dapodik ' . ($sekolah['nama'] ?? '') . ' (NPSN ' . ($sekolah['npsn'] ?? $npsn) . ').');
        } catch (\Throwable $e) {
            return back()->withErrors(['koneksi' => 'Gagal konek: ' . $e->getMessage()]);
        }
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama_koneksi' => 'required',
            'ip_erapor' => 'nullable',
            'ip_dapodik' => 'nullable',
            'key' => 'nullable',
            'npsn' => 'nullable',
        ]);
    }
}
