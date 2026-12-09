<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Rombel;
use App\Models\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LogoTtdController extends Controller
{
    public function index()
    {
        $sekolah = Sekolah::find(session('sekolah_id')) ?? Sekolah::first();
        $rombels = Rombel::with('waliKelas')->orderBy('tingkat')->get();
        return view('referensi.logottd', compact('sekolah', 'rombels'));
    }

    public function store(Request $request)
    {
        $sekolah = Sekolah::find(session('sekolah_id')) ?? Sekolah::first();
        if (!$sekolah) return back()->withErrors(['sekolah' => 'Data sekolah belum ada.']);
        foreach (['logo_pemda', 'logo_sekolah', 'ttd_kepsek', 'kop_sekolah'] as $field) {
            if ($request->hasFile($field)) {
                $request->validate([$field => 'image|mimes:jpg,jpeg,png|max:1024']);
                if ($sekolah->{$field} && Storage::disk('public')->exists($sekolah->{$field})) {
                    Storage::disk('public')->delete($sekolah->{$field});
                }
                $path = $request->file($field)->store('uploads/' . $field, 'public');
                $sekolah->update([$field => $path]);
            }
        }
        return back()->with('success', 'File berhasil diupload.');
    }

    public function deleteField(string $field)
    {
        if (!in_array($field, ['logo_pemda', 'logo_sekolah', 'ttd_kepsek', 'kop_sekolah'], true)) {
            abort(404);
        }
        $sekolah = Sekolah::find(session('sekolah_id')) ?? Sekolah::first();
        if ($sekolah && $sekolah->{$field}) {
            if (Storage::disk('public')->exists($sekolah->{$field})) {
                Storage::disk('public')->delete($sekolah->{$field});
            }
            $sekolah->update([$field => null]);
        }
        return back()->with('success', 'Gambar dihapus.');
    }

    public function uploadWali(Request $request, Guru $guru)
    {
        $request->validate(['ttd' => 'required|image|mimes:jpg,jpeg,png|max:1024']);
        $file = $request->file('ttd');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        if ($guru->ttd && Storage::disk('public')->exists($guru->ttd)) {
            Storage::disk('public')->delete($guru->ttd);
        }
        $path = $file->storeAs('uploads/ttd_wali', $guru->id . '.' . $ext, 'public');
        $guru->update(['ttd' => $path]);
        return back()->with('success', 'TTD wali kelas disimpan.');
    }

    public function deleteWali(Guru $guru)
    {
        if ($guru->ttd && Storage::disk('public')->exists($guru->ttd)) {
            Storage::disk('public')->delete($guru->ttd);
        }
        $guru->update(['ttd' => null]);
        return back()->with('success', 'TTD wali kelas dihapus.');
    }
}
