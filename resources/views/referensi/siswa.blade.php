@extends('layouts.app')
@section('content')
<div class="card card-stat">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
        <h5 class="mb-0 fw-bold">DATA SISWA</h5>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end mb-3 pb-3 border-bottom">
            <div class="col-md-5">
                <label class="form-label small fw-semibold">Cari Nama / NISN / NIS</label>
                <input name="q" class="form-control form-control-sm" value="{{ $q ?? '' }}" placeholder="Ketik nama atau NISN...">
            </div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><i class="bx bx-search me-1"></i>Tampilkan</button></div>
            <div class="col-auto"><a href="{{ route('siswa.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a></div>
        </form>

        <div class="table-responsive">
            <table class="table table-sm table-bordered table-striped erapor-dt align-middle">
                <thead class="table-sd">
                    <tr><th width="45">No</th><th>Nama Siswa</th><th>NIS</th><th>NISN</th><th>L/P</th><th>Tempat, Tgl Lahir</th><th>Agama</th><th>Tingkat</th><th>Kelas</th><th width="100">Opsi</th></tr>
                </thead>
                <tbody>
                @forelse($siswas as $i => $s)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $s->nama }}</td>
                        <td>{{ $s->nis }}</td>
                        <td>{{ $s->nisn }}</td>
                        <td>{{ $s->jenis_kelamin }}</td>
                        <td>{{ $s->tempat_lahir }}{{ $s->tanggal_lahir ? ', '.$s->tanggal_lahir->format('d-m-Y') : '' }}</td>
                        <td>{{ $s->agama }}</td>
                        <td>{{ $s->rombel->tingkat ?? $s->tingkat ?? '-' }}</td>
                        <td>{{ $s->rombel->nama ?? '-' }}</td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="bx bx-cog me-1"></i>Opsi
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#edit{{ $s->id }}"><i class="bx bx-edit me-1"></i>Edit Siswa</a></li>
                                    <li>
                                        <form method="POST" action="{{ route('siswa.destroy', $s) }}" onsubmit="return confirm('Hapus siswa?')">
                                            @csrf @method('DELETE')
                                            <button class="dropdown-item text-danger" type="submit"><i class="bx bx-trash me-1"></i>Hapus</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="text-center text-muted">Belum ada data siswa.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@foreach($siswas as $s)
<div class="modal fade" id="edit{{ $s->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('siswa.update', $s) }}">
                @csrf @method('PUT')
                <div class="modal-header card-header-sd">
                    <h5 class="modal-title mb-0">Edit Siswa</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-2">
                    <div class="col-md-6"><label class="form-label">Nama</label><input name="nama" class="form-control" value="{{ $s->nama }}" required></div>
                    <div class="col-md-3"><label class="form-label">NIS</label><input name="nis" class="form-control" value="{{ $s->nis }}"></div>
                    <div class="col-md-3"><label class="form-label">NISN</label><input name="nisn" class="form-control" value="{{ $s->nisn }}"></div>
                    <div class="col-md-3"><label class="form-label">L/P</label><select name="jenis_kelamin" class="form-select"><option value="">-</option><option value="L" @selected($s->jenis_kelamin=='L')>L</option><option value="P" @selected($s->jenis_kelamin=='P')>P</option></select></div>
                    <div class="col-md-3"><label class="form-label">Agama</label><input name="agama" class="form-control" value="{{ $s->agama }}"></div>
                    <div class="col-md-3"><label class="form-label">Tempat Lahir</label><input name="tempat_lahir" class="form-control" value="{{ $s->tempat_lahir }}"></div>
                    <div class="col-md-3"><label class="form-label">Tanggal Lahir</label><input type="date" name="tanggal_lahir" class="form-control" value="{{ optional($s->tanggal_lahir)->format('Y-m-d') }}"></div>
                    <div class="col-md-4"><label class="form-label">Rombel</label><select name="rombel_id" class="form-select"><option value="">-</option>@foreach($rombels as $r)<option value="{{ $r->id }}" @selected($s->rombel_id==$r->id)>{{ $r->nama }}</option>@endforeach</select></div>
                    <div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['aktif','lulus','mutasi','keluar'] as $st)<option value="{{ $st }}" @selected($s->status==$st)>{{ ucfirst($st) }}</option>@endforeach</select></div>
                </div>
                <div class="modal-footer"><button class="btn btn-primary btn-sm">Simpan</button></div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection
