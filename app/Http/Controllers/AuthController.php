<?php

namespace App\Http\Controllers;

use App\Models\Sekolah;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        // Tidak menampilkan nama sekolah/semester sampai data diambil dari Dapodik.
        $sekolahs = Sekolah::whereNotNull('dapodik_sekolah_id')
            ->where('dapodik_sekolah_id', '<>', '')
            ->orderBy('nama')->get();
        $semesters = $sekolahs->isNotEmpty() ? $this->semesterOptions() : [];
        return view('auth.login', compact('sekolahs', 'semesters'));
    }

    public function login(Request $request)
    {
        $hasSekolah = Sekolah::whereNotNull('dapodik_sekolah_id')->where('dapodik_sekolah_id', '<>', '')->exists();
        $rules = [
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'semester' => [$hasSekolah ? 'required' : 'nullable', 'string'],
            'sekolah_id' => ['nullable'],
        ];
        $credentials = $request->validate($rules);

        $user = User::where('username', $credentials['username'])->first();
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()->withInput($request->only('username', 'semester', 'sekolah_id'))
                ->withErrors(['username' => 'Username atau password salah.']);
        }
        if (!$user->is_aktif) {
            return back()->withErrors(['username' => 'Akun tidak aktif.']);
        }

        Auth::login($user);
        $request->session()->regenerate();
        $semester = $credentials['semester'] ?? null;
        $request->session()->put('semester', $semester);
        $request->session()->put('semester_label', $semester ? $this->semesterLabel($semester) : null);
        $request->session()->put('sekolah_id', $credentials['sekolah_id'] ?? null);

        return redirect()->route('dashboard')->with('success', 'Login berhasil.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function profile()
    {
        return view('auth.profile');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => ['required'],
            'password_baru' => ['required', 'min:6', 'confirmed'],
        ]);
        $user = $request->user();
        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors(['password_lama' => 'Password lama tidak sesuai.']);
        }
        $user->update(['password' => $request->password_baru]);
        return back()->with('success', 'Password berhasil diubah.');
    }

    public static function semesterOptions(): array
    {
        return [
            '20261' => '2026/2027 Ganjil',
            '20252' => '2025/2026 Genap',
            '20251' => '2025/2026 Ganjil',
            '20242' => '2024/2025 Genap',
        ];
    }

    public static function semesterLabel(string $kode): string
    {
        return static::semesterOptions()[$kode] ?? $kode;
    }
}
