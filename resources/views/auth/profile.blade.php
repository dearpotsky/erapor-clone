@extends('layouts.app')
@section('content')
@php
    $u = auth()->user();
    $levelLabel = match($u->role) {
        'admin' => 'Admin',
        'walas' => 'Wali Kelas',
        'guru' => 'Guru',
        'siswa' => 'Siswa',
        default => ucfirst($u->role),
    };
@endphp
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card card-stat h-100">
            <div class="card-header card-header-sd">
                <h6 class="mb-0"><i class="bx bx-id-card me-2"></i>PROFIL PENGGUNA</h6>
            </div>
            <div class="card-body text-center">
                <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm"
                     style="width:96px;height:96px;font-size:36px;background:linear-gradient(135deg,#680202,#b91c1c);">
                    {{ strtoupper(mb_substr($u->name ?? 'A', 0, 1)) }}
                </div>
                <h4 class="mb-1 fw-bold">{{ $u->name }}</h4>
                <div class="text-muted small">Username : <strong>{{ $u->username }}</strong></div>
                <div class="text-muted small mb-3">Level : <span class="badge bg-primary">{{ $levelLabel }}</span></div>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalUbahPassword">
                    <i class="bx bx-lock-alt me-1"></i>Ubah Password
                </button>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card card-stat mb-3">
            <div class="card-header card-header-sd">
                <h6 class="mb-0"><i class="bx bx-user-pin me-2"></i>DETAIL PENGGUNA</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><th width="180" class="text-muted">Nama Lengkap</th><td>: {{ $u->name }}</td></tr>
                    <tr><th class="text-muted">Username</th><td>: {{ $u->username }}</td></tr>
                    <tr><th class="text-muted">Level</th><td>: {{ $levelLabel }}</td></tr>
                    <tr><th class="text-muted">e-Mail</th><td>: {{ $u->email ?? '-' }}</td></tr>
                    <tr><th class="text-muted">Status Akun</th><td>: {!! $u->is_aktif ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' !!}</td></tr>
                    <tr><th class="text-muted">Semester Aktif</th><td>: {{ session('semester_label', '-') }}</td></tr>
                    <tr><th class="text-muted">IP Akses</th><td>: {{ request()->ip() }}</td></tr>
                </table>
            </div>
        </div>

        <div class="card card-stat">
            <div class="card-header bg-white fw-semibold">Ubah Password</div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-4"><label class="form-label">Password Lama</label><input type="password" name="password_lama" class="form-control" required></div>
                        <div class="col-md-4"><label class="form-label">Password Baru</label><input type="password" name="password_baru" class="form-control" required></div>
                        <div class="col-md-4"><label class="form-label">Konfirmasi Password Baru</label><input type="password" name="password_baru_confirmation" class="form-control" required></div>
                    </div>
                    <button class="btn btn-primary btn-sm mt-3"><i class="bx bx-save me-1"></i>Simpan Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalUbahPassword" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                <div class="modal-header card-header-sd">
                    <h5 class="modal-title mb-0">Ubah Password</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label">Password Lama</label><input type="password" name="password_lama" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Password Baru</label><input type="password" name="password_baru" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Konfirmasi Password Baru</label><input type="password" name="password_baru_confirmation" class="form-control" required></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary btn-sm"><i class="bx bx-save me-1"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
