@extends('layouts.app')
@section('content')
<div class="card card-stat">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold">DATA TANGGAL RAPOR</h5>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bx bx-plus me-1"></i>Tambah Tanggal</button>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-sm table-bordered table-striped erapor-dt align-middle">
            <thead class="table-sd">
                <tr>
                    <th width="45">No</th>
                    <th>Data Tanggal Rapor</th>
                    <th>Contoh Tampilan TTD Wali Kelas</th>
                    <th>Contoh Tampilan TTD Kepsek</th>
                    <th width="130">Opsi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($items as $i => $t)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>
                        <div><strong>Semester :</strong> {{ $t->semester_label ?? $t->semester }}</div>
                        <div><strong>Tanggal Rapor :</strong> {{ optional($t->tanggal_rapor)->format('Y-m-d') }}</div>
                        <div><strong>Tempat :</strong> {{ $t->tempat }}</div>
                        <div><strong>Semester Ke :</strong> {{ $t->semester_ke }}</div>
                        <div><strong>Isi TTD Wali Kelas Pd Tiap Halaman Kosong :</strong> {{ $t->ttd_tiap_halaman ? 'Ya' : 'Tidak' }}</div>
                    </td>
                    <td class="small">
                        <div>{{ $t->tempat }}, {{ optional($t->tanggal_rapor)->translatedFormat('d F Y') ?? optional($t->tanggal_rapor)->format('d-m-Y') }}</div>
                        <div>Wali Kelas</div>
                        <div class="my-3 text-muted fst-italic">(Tanda Tangan)</div>
                        <div class="fw-semibold">Nama Wali Kelas</div>
                        <div>NIP. xxxxxxxxxxxxxxxxxx</div>
                    </td>
                    <td class="small">
                        <div>Mengetahui</div>
                        <div>Kepala Sekolah</div>
                        <div class="my-3 text-muted fst-italic">(Tanda Tangan)</div>
                        <div class="fw-semibold">Nama Kepala Sekolah</div>
                        <div>NIP. xxxxxxxxxxxxxxxxxx</div>
                    </td>
                    <td class="text-nowrap">
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#edit{{ $t->id }}"><i class="bx bx-edit"></i> Edit</button>
                        <form method="POST" action="{{ route('tanggal-rapor.destroy', $t) }}" class="d-inline" onsubmit="return confirm('Hapus tanggal rapor?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="bx bx-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@foreach($items as $t)
<div class="modal fade" id="edit{{ $t->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('tanggal-rapor.update', $t) }}">
                @csrf @method('PUT')
                <div class="modal-header card-header-sd">
                    <h5 class="modal-title mb-0">Edit Tanggal Rapor</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-2">
                    <div class="col-md-6"><label class="form-label">Semester</label><select name="semester" class="form-select">@foreach(\App\Http\Controllers\AuthController::semesterOptions() as $k=>$v)<option value="{{ $k }}" @selected($t->semester==$k)>{{ $v }}</option>@endforeach</select></div>
                    <div class="col-md-6"><label class="form-label">Tanggal Rapor</label><input type="date" name="tanggal_rapor" class="form-control" value="{{ optional($t->tanggal_rapor)->format('Y-m-d') }}" required></div>
                    <div class="col-md-6"><label class="form-label">Tempat</label><input name="tempat" class="form-control" value="{{ $t->tempat }}" required></div>
                    <div class="col-md-3"><label class="form-label">Semester Ke</label><input type="number" name="semester_ke" class="form-control" value="{{ $t->semester_ke }}"></div>
                    <div class="col-md-3 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="ttd_tiap_halaman" value="1" id="ttdhal{{ $t->id }}" @checked($t->ttd_tiap_halaman)><label class="form-check-label" for="ttdhal{{ $t->id }}">TTD tiap hal</label></div></div>
                </div>
                <div class="modal-footer"><button class="btn btn-primary btn-sm">Simpan</button></div>
            </form>
        </div>
    </div>
</div>
@endforeach

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('tanggal-rapor.store') }}">
                @csrf
                <div class="modal-header card-header-sd">
                    <h5 class="modal-title mb-0">Tambah Tanggal Rapor</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-2">
                    <div class="col-md-6"><label class="form-label">Semester</label><select name="semester" class="form-select">@foreach(\App\Http\Controllers\AuthController::semesterOptions() as $k=>$v)<option value="{{ $k }}" @selected(session('semester')==$k)>{{ $v }}</option>@endforeach</select></div>
                    <div class="col-md-6"><label class="form-label">Tanggal Rapor</label><input type="date" name="tanggal_rapor" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Tempat</label><input name="tempat" class="form-control" required></div>
                    <div class="col-md-3"><label class="form-label">Semester Ke</label><input type="number" name="semester_ke" class="form-control" value="1"></div>
                    <div class="col-md-3 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="ttd_tiap_halaman" value="1" id="ttdhal"><label class="form-check-label" for="ttdhal">TTD tiap hal</label></div></div>
                </div>
                <div class="modal-footer"><button class="btn btn-primary btn-sm">Simpan</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
