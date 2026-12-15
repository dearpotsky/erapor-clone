@extends('layouts.app')
@section('content')
<div class="card card-stat">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold">WEB SERVICE APLIKASI DAPODIK</h5>
        @if($koneksis->isEmpty())
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bx bx-plus me-1"></i>Tambah Koneksi
            </button>
        @endif
    </div>
    <div class="card-body table-responsive">
        <table class="table table-sm table-bordered table-striped align-middle mb-0">
            <thead class="table-sd">
                <tr>
                    <th width="45">No</th>
                    <th>Nama Koneksi</th>
                    <th>IP Address Server e-Rapor</th>
                    <th>IP Address Server Dapodik</th>
                    <th>Key</th>
                    <th>NPSN Sekolah</th>
                    <th width="190">Opsi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($koneksis as $i => $k)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $k->nama_koneksi }}</td>
                    <td>{{ $k->ip_erapor }}</td>
                    <td>{{ $k->ip_dapodik }}</td>
                    <td>{{ $k->key }}</td>
                    <td>{{ $k->npsn }}</td>
                    <td class="text-nowrap">
                        <form method="POST" action="{{ route('koneksi.tes') }}" class="d-inline">@csrf
                            <input type="hidden" name="ip_dapodik" value="{{ $k->ip_dapodik }}">
                            <input type="hidden" name="key" value="{{ $k->key }}">
                            <input type="hidden" name="npsn" value="{{ $k->npsn }}">
                            <button class="btn btn-info btn-sm text-white"><i class="bx bx-wifi me-1"></i>Tes Koneksi</button>
                        </form>
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#edit{{ $k->id }}"><i class="bx bx-edit"></i></button>
                        <form method="POST" action="{{ route('koneksi.destroy', $k) }}" class="d-inline" onsubmit="return confirm('Hapus koneksi ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="bx bx-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">Belum ada koneksi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@foreach($koneksis as $k)
<div class="modal fade" id="edit{{ $k->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('koneksi.update', $k) }}">
                @csrf @method('PUT')
                <div class="modal-header card-header-sd">
                    <h5 class="modal-title mb-0">Edit Koneksi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-2 align-items-center">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Nama Koneksi</label>
                        <div class="col-sm-8"><input name="nama_koneksi" class="form-control form-control-sm" value="{{ $k->nama_koneksi }}" required></div>
                    </div>
                    <div class="row mb-2 align-items-center">
                        <label class="col-sm-4 col-form-label col-form-label-sm">IP Server e-Rapor</label>
                        <div class="col-sm-8"><input name="ip_erapor" class="form-control form-control-sm" value="{{ $k->ip_erapor }}"></div>
                    </div>
                    <div class="row mb-2 align-items-center">
                        <label class="col-sm-4 col-form-label col-form-label-sm">IP Server Dapodik</label>
                        <div class="col-sm-8"><input name="ip_dapodik" class="form-control form-control-sm" value="{{ $k->ip_dapodik }}"></div>
                    </div>
                    <div class="row mb-2 align-items-center">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Key</label>
                        <div class="col-sm-8"><input name="key" class="form-control form-control-sm" value="{{ $k->key }}"></div>
                    </div>
                    <div class="row mb-2 align-items-center">
                        <label class="col-sm-4 col-form-label col-form-label-sm">NPSN</label>
                        <div class="col-sm-8"><input name="npsn" class="form-control form-control-sm" value="{{ $k->npsn }}"></div>
                    </div>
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('koneksi.store') }}">
                @csrf
                <div class="modal-header card-header-sd">
                    <h5 class="modal-title mb-0">Tambah Koneksi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-2 align-items-center">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Nama Koneksi</label>
                        <div class="col-sm-8"><input name="nama_koneksi" class="form-control form-control-sm" value="Koneksi e-Rapor" required></div>
                    </div>
                    <div class="row mb-2 align-items-center">
                        <label class="col-sm-4 col-form-label col-form-label-sm">IP Server e-Rapor</label>
                        <div class="col-sm-8"><input name="ip_erapor" class="form-control form-control-sm" value="localhost"></div>
                    </div>
                    <div class="row mb-2 align-items-center">
                        <label class="col-sm-4 col-form-label col-form-label-sm">IP Server Dapodik</label>
                        <div class="col-sm-8"><input name="ip_dapodik" class="form-control form-control-sm" value="http://localhost:5774" placeholder="http://localhost:5774"></div>
                    </div>
                    <div class="row mb-2 align-items-center">
                        <label class="col-sm-4 col-form-label col-form-label-sm">Key</label>
                        <div class="col-sm-8"><input name="key" class="form-control form-control-sm"></div>
                    </div>
                    <div class="row mb-2 align-items-center">
                        <label class="col-sm-4 col-form-label col-form-label-sm">NPSN</label>
                        <div class="col-sm-8"><input name="npsn" class="form-control form-control-sm"></div>
                    </div>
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
