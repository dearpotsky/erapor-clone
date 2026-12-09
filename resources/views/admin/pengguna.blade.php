@extends('layouts.app')
@section('content')
<div class="card card-stat">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
        <h5 class="mb-0 fw-bold">DATA PENGGUNA</h5>
        <div class="d-flex gap-2 flex-wrap">
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bx bx-user-plus me-1"></i>Tambah Pengguna
            </button>
            <form method="POST" action="{{ route('pengguna.generate') }}" class="d-inline" onsubmit="return confirm('Generate pengguna dari data guru & siswa?')">
                @csrf
                <button class="btn btn-primary btn-sm">
                    <i class="bx bxs-user-account me-1"></i>Generate Semua Pengguna
                </button>
            </form>
        </div>
    </div>
    <div class="card-body">
        <ul class="nav nav-tabs mb-3">
            @foreach(['admin' => 'Administrator', 'guru' => 'Guru', 'siswa' => 'Siswa'] as $k => $v)
                <li class="nav-item">
                    <a class="nav-link {{ $tab == $k ? 'active fw-semibold' : '' }}" href="{{ route('pengguna.index', ['tab' => $k]) }}">{{ $v }}</a>
                </li>
            @endforeach
        </ul>

        <div class="table-responsive">
            <table class="table table-sm table-bordered table-striped erapor-dt align-middle">
                <thead class="table-sd">
                    <tr>
                        <th width="45">No</th>
                        <th>Username</th>
                        <th>Nama Pengguna</th>
                        <th>e-mail</th>
                        <th>Level</th>
                        <th>Status Aktif</th>
                        <th width="110">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($users as $i => $u)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $u->username }}</td>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email ?? '-' }}</td>
                        <td>{{ ucfirst($u->role) }}</td>
                        <td>{!! $u->is_aktif ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' !!}</td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="bx bx-cog me-1"></i>Opsi
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#edit{{ $u->id }}"><i class="bx bx-edit me-1"></i>Edit Pengguna</a></li>
                                    <li>
                                        <form method="POST" action="{{ route('pengguna.reset-password', $u) }}" onsubmit="return confirm('Reset password menjadi username?')">
                                            @csrf
                                            <button class="dropdown-item" type="submit"><i class="bx bx-key me-1"></i>Reset Password</button>
                                        </form>
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ route('pengguna.toggle', $u) }}">
                                            @csrf
                                            <button class="dropdown-item" type="submit"><i class="bx bx-power-off me-1"></i>{{ $u->is_aktif ? 'Non Aktifkan' : 'Aktifkan' }}</button>
                                        </form>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('pengguna.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                            @csrf @method('DELETE')
                                            <button class="dropdown-item text-danger" type="submit"><i class="bx bx-trash me-1"></i>Hapus Pengguna</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">No data available in table</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@foreach($users as $u)
<div class="modal fade" id="edit{{ $u->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('pengguna.update', $u) }}">
                @csrf @method('PUT')
                <div class="modal-header card-header-sd">
                    <h5 class="modal-title mb-0">Edit Data Pengguna</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-2 align-items-center"><label class="col-sm-4 col-form-label col-form-label-sm">Nama Lengkap</label><div class="col-sm-8"><input name="name" class="form-control form-control-sm" value="{{ $u->name }}" required></div></div>
                    <div class="row mb-2 align-items-center"><label class="col-sm-4 col-form-label col-form-label-sm">Username</label><div class="col-sm-8"><input name="username" class="form-control form-control-sm" value="{{ $u->username }}" required></div></div>
                    <div class="row mb-2 align-items-center"><label class="col-sm-4 col-form-label col-form-label-sm">Email</label><div class="col-sm-8"><input name="email" class="form-control form-control-sm" value="{{ $u->email }}"></div></div>
                    <div class="row mb-2 align-items-center"><label class="col-sm-4 col-form-label col-form-label-sm">Level Pengguna</label><div class="col-sm-8"><select name="role" class="form-select form-select-sm">@foreach(['admin','guru','walas','siswa'] as $r)<option value="{{ $r }}" @selected($u->role==$r)>{{ ucfirst($r) }}</option>@endforeach</select></div></div>
                    <div class="row mb-2 align-items-center"><label class="col-sm-4 col-form-label col-form-label-sm">Password Baru</label><div class="col-sm-8"><input name="password" class="form-control form-control-sm" type="password" placeholder="Opsional"></div></div>
                    <div class="row mb-2 align-items-center"><div class="col-sm-8 offset-sm-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_aktif" value="1" id="aktif{{ $u->id }}" @checked($u->is_aktif)><label class="form-check-label small" for="aktif{{ $u->id }}">Status Aktif</label></div></div></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('pengguna.store') }}">
                @csrf
                <div class="modal-header card-header-sd">
                    <h5 class="modal-title mb-0">Tambah Data Pengguna</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-2 align-items-center"><label class="col-sm-4 col-form-label col-form-label-sm">Level Pengguna</label><div class="col-sm-8"><select name="role" class="form-select form-select-sm">@foreach(['admin'=>'Administrator','guru'=>'Guru','walas'=>'Wali Kelas','siswa'=>'Siswa'] as $rk=>$rv)<option value="{{ $rk }}">{{ $rv }}</option>@endforeach</select></div></div>
                    <div class="row mb-2 align-items-center"><label class="col-sm-4 col-form-label col-form-label-sm">Username</label><div class="col-sm-8"><input name="username" class="form-control form-control-sm" required></div></div>
                    <div class="row mb-2 align-items-center"><label class="col-sm-4 col-form-label col-form-label-sm">Password</label><div class="col-sm-8"><input name="password" type="password" class="form-control form-control-sm" required></div></div>
                    <div class="row mb-2 align-items-center"><label class="col-sm-4 col-form-label col-form-label-sm">Nama Lengkap</label><div class="col-sm-8"><input name="name" class="form-control form-control-sm" required></div></div>
                    <div class="row mb-2 align-items-center"><label class="col-sm-4 col-form-label col-form-label-sm">Email</label><div class="col-sm-8"><input name="email" class="form-control form-control-sm"></div></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
