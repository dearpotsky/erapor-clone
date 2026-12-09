@extends('layouts.app')
@section('content')
<div class="card card-stat mb-3">
    <div class="card-header card-header-sd">
        <h6 class="mb-0">STATUS PENILAIAN OLEH GURU MAPEL</h6>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Pilih Kelas :</label>
                <select name="kelas_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Pilih Kelas</option>
                    @foreach($rombels as $r)<option value="{{ $r->id }}" @selected((string)$kelasId===(string)$r->id)>{{ $r->nama }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-primary btn-sm w-100">Tampilkan</button></div>
        </form>
    </div>
</div>

@if($walas)
<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card card-stat"><div class="card-body"><div class="text-muted small">Absensi terisi</div><div class="fs-5 fw-semibold">{{ $walas['absensi'] }} / {{ $walas['siswa'] }} siswa</div></div></div></div>
    <div class="col-md-4"><div class="card card-stat"><div class="card-body"><div class="text-muted small">Catatan walas terisi</div><div class="fs-5 fw-semibold">{{ $walas['catatan'] }} / {{ $walas['siswa'] }} siswa</div></div></div></div>
</div>
@endif

<div class="card card-stat">
    <div class="card-body table-responsive">
        <table class="table table-sm table-bordered table-striped align-middle">
            <thead class="table-sd">
                <tr><th width="45">No</th><th>Nama Mapel</th><th>Rombel</th><th>Guru</th><th>Nilai Rapor</th><th>Status</th></tr>
            </thead>
            <tbody>
            @forelse($items as $i => $p)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $p->mataPelajaran->nama ?? '-' }}</td>
                    <td>{{ $p->rombel->nama ?? '-' }}</td>
                    <td>{{ $p->guru->nama ?? '-' }}</td>
                    <td>{{ $p->dinilai_count }} / {{ $p->siswa_count }} Data</td>
                    <td>
                        @if($p->status_nilai==='Lengkap') <span class="badge bg-success">Lengkap</span>
                        @elseif($p->status_nilai==='Proses') <span class="badge bg-warning text-dark">Proses</span>
                        @else <span class="badge bg-secondary">Belum</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Pilih kelas untuk melihat status penilaian.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
