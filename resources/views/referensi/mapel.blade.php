@extends('layouts.app')
@section('content')
<div class="card card-stat">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold text-uppercase">Data Mata Pelajaran</h5>
    </div>
    <div class="card-body">
        <div class="d-flex justify-content-end gap-2 mb-3">
            @if(($mode ?? '') === 'edit')
                <a href="{{ route('mapel.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i>Kembali</a>
            @else
                <a href="{{ route('mapel.index', ['mode' => 'edit']) }}" class="btn btn-sm btn-primary"><i class="bx bx-edit me-1"></i>Edit Mata Pelajaran</a>
                <button class="btn btn-sm btn-warning text-dark" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bx bx-plus me-1"></i>Tambah Mata Pelajaran Lokal</button>
            @endif
        </div>
        <div class="border-top pt-3">
            @if(($mode ?? '') === 'edit')
                <form method="POST" action="{{ route('mapel.bulk-update') }}">
                    @csrf
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-striped align-middle">
                            <thead class="table-sd">
                                <tr><th width="45">No</th><th>Nama Mata Pelajaran</th><th width="220">Nama Singkat</th><th width="180">Mapel Transkrip</th></tr>
                            </thead>
                            <tbody>
                            @forelse($mapels as $i => $m)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td class="fw-medium">{{ $m->nama }}</td>
                                    <td><input name="mapels[{{ $m->id }}][nama_singkat]" class="form-control form-control-sm" value="{{ $m->nama_singkat }}"></td>
                                    <td>
                                        <select name="mapels[{{ $m->id }}][is_transkrip]" class="form-select form-select-sm">
                                            <option value="1" @selected($m->is_transkrip)>Ya</option>
                                            <option value="0" @selected(!$m->is_transkrip)>Tidak</option>
                                        </select>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">Belum ada data mapel.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($mapels->count())
                        <button class="btn btn-primary btn-sm"><i class="bx bx-save me-1"></i>Simpan Perubahan</button>
                    @endif
                </form>
            @else
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-striped align-middle">
                        <thead class="table-sd">
                            <tr><th width="45">No</th><th>Nama Mata Pelajaran</th><th width="240">Nama Singkat</th></tr>
                        </thead>
                        <tbody>
                        @forelse($mapels as $i => $m)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $m->nama }}</td>
                                <td>{{ $m->nama_singkat }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted">Belum ada data mapel.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('mapel.store') }}">
                @csrf
                <div class="modal-header card-header-sd">
                    <h5 class="modal-title mb-0">Tambah Data Mata Pelajaran Lokal</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-2">
                    <div class="col-md-8"><label class="form-label">Nama Mata Pelajaran</label><input name="nama" class="form-control" required></div>
                    <div class="col-md-4"><label class="form-label">Nama Singkat</label><input name="nama_singkat" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label">Kode</label><input name="kode" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label">Kelompok</label><input name="kelompok" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label">Urutan</label><input type="number" name="urutan" class="form-control" value="0"></div>
                </div>
                <div class="modal-footer"><button class="btn btn-primary btn-sm">Simpan</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
