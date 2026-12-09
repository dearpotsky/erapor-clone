@extends('layouts.app')
@section('content')
<h5 class="mb-3 fw-bold">DATA LOGO SEKOLAH, PEMDA DAN TTD</h5>
@if(!$sekolah)
    <div class="alert alert-warning">Data sekolah belum ada.</div>
@else
<div class="row g-3">
@foreach([
  ['field' => 'logo_pemda', 'label' => 'LOGO PEMDA', 'inputLabel' => 'Ganti Logo'],
  ['field' => 'logo_sekolah', 'label' => 'LOGO SEKOLAH', 'inputLabel' => 'Ganti Logo'],
  ['field' => 'ttd_kepsek', 'label' => 'TTD KS DAN STEMPEL SEKOLAH', 'inputLabel' => 'Ganti TTD KS'],
  ['field' => 'kop_sekolah', 'label' => 'KOP SEKOLAH', 'inputLabel' => 'Ganti Kop Sekolah'],
] as $item)
<div class="col-md-6">
    <div class="card card-stat h-100">
        <div class="card-header card-header-sd">
            <h6 class="mb-0">{{ $item['label'] }}</h6>
        </div>
        <div class="card-body">
            <div class="mb-3 text-center bg-light rounded p-3 border" style="min-height:130px;display:flex;align-items:center;justify-content:center;">
                @if($sekolah->{$item['field']})
                    <img src="{{ asset('storage/'.$sekolah->{$item['field']}) }}" alt="{{ $item['label'] }}" style="max-height:110px;max-width:100%">
                @else
                    <span class="text-muted small"><i class="bx bx-image fs-1 d-block mb-1"></i>Belum ada file</span>
                @endif
            </div>
            <form method="POST" action="{{ route('logottd.store') }}" enctype="multipart/form-data">
                @csrf
                <label class="form-label small fw-semibold">{{ $item['inputLabel'] }}:</label>
                <input type="file" name="{{ $item['field'] }}" class="form-control form-control-sm mb-2" accept=".jpg,.jpeg,.png" required>
                <div class="small text-muted mb-2">Format File .jpg | .jpeg | .png | maks size. 1 Mb</div>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary btn-sm"><i class="bx bx-save me-1"></i>Simpan</button>
                    @if($sekolah->{$item['field']})
                        <button type="submit" form="del-{{ $item['field'] }}" class="btn btn-danger btn-sm" onclick="return confirm('Hapus gambar ini?')">
                            <i class="bx bx-trash me-1"></i>Hapus
                        </button>
                    @endif
                </div>
            </form>
            @if($sekolah->{$item['field']})
                <form id="del-{{ $item['field'] }}" method="POST" action="{{ route('logottd.delete', $item['field']) }}" class="d-none">
                    @csrf @method('DELETE')
                </form>
            @endif
        </div>
    </div>
</div>
@endforeach
</div>

<div class="card card-stat mt-3">
    <div class="card-header card-header-sd">
        <h6 class="mb-0"><i class="bx bx-pen me-1"></i>Tanda Tangan Wali Kelas</h6>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-sm table-bordered table-striped erapor-dt align-middle">
            <thead class="table-sd">
                <tr><th width="45">No</th><th>Kelas &amp; Wali Kelas</th><th width="160" class="text-center">Preview TTD</th><th width="340">Ganti Tanda Tangan</th></tr>
            </thead>
            <tbody>
            @forelse($rombels as $i => $r)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>
                        <div class="fw-semibold">{{ $r->nama }}</div>
                        <div class="small text-muted">Wali Kelas : {{ $r->waliKelas->nama ?? '-' }}</div>
                        <div class="small text-muted">{{ $r->waliKelas->nip ?? '' }}</div>
                    </td>
                    <td class="text-center">
                        @if($r->waliKelas && $r->waliKelas->ttd)
                            <img src="{{ asset('storage/'.$r->waliKelas->ttd) }}" alt="TTD Wali Kelas" style="max-height:50px;max-width:130px">
                        @else
                            <span class="text-muted small">Belum ada</span>
                        @endif
                    </td>
                    <td>
                        @if($r->waliKelas)
                            <form method="POST" action="{{ route('logottd.wali', $r->waliKelas) }}" enctype="multipart/form-data">
                                @csrf
                                <div class="d-flex gap-1 mb-1">
                                    <input type="file" name="ttd" class="form-control form-control-sm" accept=".jpg,.jpeg,.png" required>
                                    <button class="btn btn-primary btn-sm text-nowrap"><i class="bx bx-save me-1"></i>Simpan</button>
                                    @if($r->waliKelas->ttd)
                                        <button type="submit" form="del-wali-{{ $r->waliKelas->id }}" class="btn btn-danger btn-sm text-nowrap" onclick="return confirm('Hapus TTD wali kelas?')">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    @endif
                                </div>
                                <div class="small text-muted">Format File .jpg | .jpeg | .png | maks size. 1 Mb</div>
                            </form>
                            @if($r->waliKelas->ttd)
                                <form id="del-wali-{{ $r->waliKelas->id }}" method="POST" action="{{ route('logottd.wali-delete', $r->waliKelas) }}" class="d-none">
                                    @csrf @method('DELETE')
                                </form>
                            @endif
                        @else
                            <span class="text-muted small">Belum ada wali kelas.</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">Belum ada rombel.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
