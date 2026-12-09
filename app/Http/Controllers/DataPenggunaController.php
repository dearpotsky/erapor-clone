<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DataPenggunaController extends Controller
{
    public function index()
    {
        $tab = request('tab', 'admin');

        if ($tab === 'admin') {
            // Mengikuti e-Rapor asli: tab Administrator tidak menampilkan pengguna admin.
            $users = collect();
        } elseif ($tab === 'guru') {
            // Guru hanya GTK hasil Dapodik yang benar-benar mengajar di rombel pembelajaran.
            $users = User::whereIn('role', ['guru', 'walas'])
                ->whereHas('guru', fn ($q) => $q->whereHas('pembelajarans'))
                ->orderBy('name')
                ->get();
        } elseif ($tab === 'siswa') {
            $users = User::where('role', 'siswa')->orderBy('name')->get();
        } else {
            $users = collect();
        }

        $calonGuru = Guru::whereNull('user_id')
            ->whereRaw('LOWER(COALESCE(jenis_ptk, "")) LIKE ?', ['%guru%'])
            ->orderBy('nama')
            ->get(['id', 'nama', 'nip', 'nuptk', 'email']);
        $calonSiswa = Siswa::whereNull('user_id')->orderBy('nama')->get(['id', 'nama', 'nisn', 'nis']);

        return view('admin.pengguna', compact('users', 'tab', 'calonGuru', 'calonSiswa'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username',
            'email' => 'nullable|email',
            'password' => 'required|min:6',
            'role' => 'required',
        ]);
        $data['password'] = Hash::make($data['password']);
        $data['is_aktif'] = true;
        $user = User::create($data);

        if ($request->filled('guru_id') && in_array($data['role'], ['guru', 'walas'], true)) {
            Guru::where('id', $request->guru_id)->whereNull('user_id')->update(['user_id' => $user->id]);
        } elseif ($request->filled('siswa_id') && $data['role'] === 'siswa') {
            Siswa::where('id', $request->siswa_id)->whereNull('user_id')->update(['user_id' => $user->id]);
        }

        return back()->with('success', 'Pengguna ditambahkan.');
    }

    public function generate()
    {
        // Guru diambil HANYA dari GTK Dapodik yang mengajar di rombel pembelajaran.
        $guruMengajar = Guru::whereHas('pembelajarans')->get();
        $guruMengajarIds = $guruMengajar->pluck('id')->all();

        // Jangan paksa GTK non-pengajar (mis. tendik) menjadi guru. Akun guru
        // yang terlanjur dibuat untuk mereka dilepas dan dihapus.
        $nonPengajar = Guru::whereNotIn('id', $guruMengajarIds)
            ->whereNotNull('user_id')
            ->with('user')
            ->get();
        foreach ($nonPengajar as $g) {
            $u = $g->user;
            $g->update(['user_id' => null]);
            if ($u && in_array($u->role, ['guru', 'walas'], true)) {
                $u->delete();
            }
        }

        $count = 0;
        foreach ($guruMengajar as $g) {
            if ($g->user_id) {
                continue;
            }
            $username = $g->nip ?: $g->nuptk ?: 'guru' . $g->id;
            if (User::where('username', $username)->exists()) {
                $username = $username . '_' . $g->id;
            }
            $u = User::create([
                'name' => $g->nama,
                'username' => $username,
                'email' => $g->email ?: ($username . '@erapor.local'),
                'password' => Hash::make($username),
                'role' => 'guru',
                'is_aktif' => true,
            ]);
            $g->update(['user_id' => $u->id]);
            $count++;
        }

        // GTK pengajar yang sudah punya akun dipastikan berlevel guru, bukan admin.
        foreach ($guruMengajar as $g) {
            if ($g->user_id && $g->user && $g->user->role === 'admin') {
                $g->user->update(['role' => 'guru']);
            }
        }

        foreach (Siswa::whereDoesntHave('user')->get() as $s) {
            $username = $s->nisn ?: $s->nis ?: 'siswa' . $s->id;
            if (User::where('username', $username)->exists()) {
                $username = $username . '_' . $s->id;
            }
            $u = User::create([
                'name' => $s->nama,
                'username' => $username,
                'email' => $username . '@siswa.erapor.local',
                'password' => Hash::make($username),
                'role' => 'siswa',
                'is_aktif' => true,
            ]);
            $s->update(['user_id' => $u->id]);
            $count++;
        }
        return back()->with('success', "Generate selesai. $count pengguna baru dibuat.");
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username,' . $user->id,
            'email' => 'nullable|email',
            'role' => 'required',
            'is_aktif' => 'nullable|boolean',
            'password' => 'nullable|min:6',
        ]);
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $data['is_aktif'] = $request->boolean('is_aktif');
        $user->update($data);
        return back()->with('success', 'Pengguna diperbarui.');
    }

    public function resetPassword(User $user)
    {
        $newPass = $user->username;
        $user->update(['password' => Hash::make($newPass)]);
        return back()->with('success', "Password untuk {$user->name} direset menjadi username ({$newPass}).");
    }

    public function toggle(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['user' => 'Tidak dapat menonaktifkan akun yang sedang login.']);
        }
        $user->update(['is_aktif' => !$user->is_aktif]);
        return back()->with('success', $user->is_aktif ? "Pengguna {$user->name} diaktifkan." : "Pengguna {$user->name} dinonaktifkan.");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['user' => 'Tidak dapat menghapus akun yang sedang login.']);
        }
        $user->delete();
        return back()->with('success', 'Pengguna dihapus.');
    }
}
