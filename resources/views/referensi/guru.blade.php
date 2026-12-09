@extends('layouts.app')
@section('content')
<div class="card card-stat">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
        <h5 class="mb-0 fw-bold">{{ ($mode ?? '') === 'edit' ? 'EDIT GELAR & NIP GURU' : 'DATA GURU' }}</h5>
        <div class="d-flex gap-2">
            @if(($mode ?? '') === 'edit')
                <a href="{{ route('guru.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bx bx-arrow-back me-1"></i>Kembali</a>
            @else
                <a href="{{ route('guru.index', ['mode' => 'edit']) }}" class="btn btn-warning btn-sm"><i class="bx bx-edit me-1"></i>Edit Gelar Guru</a>
            @endif
        </div>
    </div>
    <div class="card-body">
        @if(($mode ?? '') === 'edit')
            <form method="POST" action="{{ route('guru.bulk-update') }}">
                @csrf
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle">
                        <thead class="table-sd">
                            <tr><th width="45">No</th><th>Nama PTK</th><th width="210">NIP</th><th width="160">Gelar Depan</th><th width="160">Gelar Belakang</th></tr>
                        </thead>
                        <tbody>
                        @forelse($gurus as $i => $g)
                            <tr>
                                <td>{{ $i+1 }}</td>
                                <td class="fw-medium">{{ $g->nama }}</td>
                                <td><input name="gurus[{{ $g->id }}][nip]" class="form-control form-control-sm" value="{{ $g->nip }}"></td>
                                <td><input name="gurus[{{ $g->id }}][gelar_depan]" class="form-control form-control-sm" value="{{ $g->gelar_depan }}"></td>
                                <td><input name="gurus[{{ $g->id }}][gelar_belakang]" class="form-control form-control-sm" value="{{ $g->gelar_belakang }}"></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">Belum ada data guru.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                @if($gurus->count())
                    <button class="btn btn-primary btn-sm mt-2"><i class="bx bx-save me-1"></i>Simpan Perubahan</button>
                @endif
            </form>
        @else
            <form method="GET" class="row g-2 align-items-end mb-3 pb-3 border-bottom">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold mb-1">Cari</label>
                    <input name="q" value="{{ $q ?? '' }}" class="form-control form-control-sm" placeholder="Cari nama / NIP / NUPTK">
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary btn-sm"><i class="bx bx-search me-1"></i>Tampilkan</button>
                    <a href="{{ route('guru.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-striped erapor-dt align-middle">
                    <thead class="table-sd">
                        <tr><th width="45">No</th><th>Nama PTK</th><th>NIP</th><th>NUPTK</th><th>JK</th><th>Jenis PTK</th><th width="130">Opsi</th></tr>
                    </thead>
                    <tbody>
                    @forelse($gurus as $i => $g)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $g->nama }}</td>
                            <td>{{ $g->nip }}</td>
                            <td>{{ $g->nuptk }}</td>
                            <td>{{ $g->jenis_kelamin }}</td>
                            <td>{{ $g->jenis_ptk }}</td>
                            <td class="text-nowrap">
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#edit{{ $g->id }}"><i class="bx bx-edit"></i> Edit</button>
                                <form method="POST" action="{{ route('guru.destroy', $g) }}" class="d-inline" onsubmit="return confirm('Hapus data guru?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm"><i class="bx bx-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Belum ada data guru.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@foreach($gurus as $g)
<div class="modal fade" id="edit{{ $g->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('guru.update', $g) }}">
                @csrf @method('PUT')
                <div class="modal-header card-header-sd">
                    <h5 class="modal-title mb-0">Edit Guru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-2">
                    <div class="col-md-6"><label class="form-label">Nama</label><input name="nama" class="form-control" value="{{ $g->nama }}" required></div>
                    <div class="col-md-3"><label class="form-label">Gelar Depan</label><input name="gelar_depan" class="form-control" value="{{ $g->gelar_depan }}"></div>
                    <div class="col-md-3"><label class="form-label">Gelar Belakang</label><input name="gelar_belakang" class="form-control" value="{{ $g->gelar_belakang }}"></div>
                    <div class="col-md-6"><label class="form-label">NIP</label><input name="nip" class="form-control" value="{{ $g->nip }}"></div>
                    <div class="col-md-6"><label class="form-label">NUPTK</label><input name="nuptk" class="form-control" value="{{ $g->nuptk }}"></div>
                    <div class="col-md-4"><label class="form-label">L/P</label><select name="jenis_kelamin" class="form-select"><option value="">-</option><option value="L" @selected($g->jenis_kelamin=='L')>L</option><option value="P" @selected($g->jenis_kelamin=='P')>P</option></select></div>
                    <div class="col-md-8"><label class="form-label">Jenis PTK</label><input name="jenis_ptk" class="form-control" value="{{ $g->jenis_ptk }}"></div>
                    <div class="col-12"><label class="form-label">Email</label><input name="email" class="form-control" value="{{ $g->email }}"></div>
                </div>
                <div class="modal-footer"><button class="btn btn-primary btn-sm">Simpan</button></div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection
