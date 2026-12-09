@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Input Nilai</h4>
        <div class="text-muted small">{{ $pembelajaran->rombel->nama ?? '-' }} &mdash; {{ $pembelajaran->mataPelajaran->nama ?? '-' }} &mdash; {{ $pembelajaran->guru->nama ?? '-' }}</div>
    </div>
    <a href="{{ route('nilai.index', ['rombel_id' => $pembelajaran->rombel_id]) }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>

@if($tps->isEmpty())
<div class="alert alert-warning">Belum ada Tujuan Pembelajaran (TP) untuk pembelajaran ini. <a href="{{ route('tujuan-pembelajaran.index', ['pembelajaran_id' => $pembelajaran->id]) }}">Tambah TP dulu</a> agar bisa input nilai per TP, atau tetap isi nilai akhir/deskripsi di bawah.</div>
@endif

<div class="card card-stat mb-3"><div class="card-body">
<form method="GET" class="row g-2 align-items-end">
    <div class="col-md-4">
        <label class="form-label">Jenis Penilaian</label>
        <select name="jenis" class="form-select" onchange="this.form.submit()">
            <option value="sumatif" @selected(($jenis ?? 'sumatif')==='sumatif')>Sumatif (per TP)</option>
            <option value="formatif" @selected(($jenis ?? '')==='formatif')>Formatif (per TP)</option>
            <option value="pts" @selected(($jenis ?? '')==='pts')>PTS / Penilaian Tengah Semester</option>
            <option value="pas" @selected(($jenis ?? '')==='pas')>PAS / Penilaian Akhir Semester</option>
            <option value="akhir" @selected(($jenis ?? '')==='akhir')>Nilai Akhir / Deskripsi Rapor</option>
        </select>
    </div>
    <div class="col-md-8 text-muted small d-flex align-items-end">Pilih jenis, isi nilai, lalu klik Simpan. Nilai sumatif/formatif disimpan per TP; nilai akhir menyimpan nilai rapor & deskripsi capaian.</div>
</form>
</div></div>

<form method="POST" action="{{ route('nilai.store', $pembelajaran) }}">
@csrf
<input type="hidden" name="jenis" value="{{ $jenis ?? 'sumatif' }}">

@if(($jenis ?? 'sumatif') !== 'akhir')
<div class="card card-stat mb-3"><div class="card-header bg-white fw-semibold">Nilai {{ ucfirst($jenis ?? 'sumatif') }} per Tujuan Pembelajaran</div>
<div class="card-body table-responsive">
<table class="table table-sm table-bordered align-middle">
    <thead class="table-light">
        <tr>
            <th rowspan="2" width="40">No</th>
            <th rowspan="2">Nama Siswa</th>
            @forelse($tps as $tp)
                <th class="text-center" title="{{ $tp->deskripsi }}">{{ $tp->kode_tp ?: ('TP'.$loop->iteration) }}</th>
            @empty
                <th class="text-center">Nilai</th>
            @endforelse
        </tr>
        <tr>
            @forelse($tps as $tp)
                <th class="small text-muted fw-normal" style="min-width:90px">{{ \Illuminate\Support\Str::limit($tp->deskripsi, 40) }}</th>
            @empty
                <th class="small text-muted fw-normal">Isi nilai (0-100)</th>
            @endforelse
        </tr>
    </thead>
    <tbody>
    @forelse($siswas as $i => $s)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $s->nama }}</td>
            @if($tps->isEmpty())
                @php $existing = $map[$s->id][$jenis ?? 'sumatif'][0] ?? null; @endphp
                <td><input type="number" step="0.01" min="0" max="100" name="nilai[{{ $s->id }}][0]" class="form-control form-control-sm" value="{{ $existing->nilai ?? '' }}"></td>
            @else
                @foreach($tps as $tp)
                    @php $existing = $map[$s->id][$jenis ?? 'sumatif'][$tp->id] ?? null; @endphp
                    <td><input type="number" step="0.01" min="0" max="100" name="nilai[{{ $s->id }}][{{ $tp->id }}]" class="form-control form-control-sm" value="{{ $existing->nilai ?? '' }}"></td>
                @endforeach
            @endif
        </tr>
    @empty
        <tr><td colspan="{{ 2 + max(1,$tps->count()) }}" class="text-center text-muted">Tidak ada siswa di rombel ini.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
@else
<div class="card card-stat mb-3"><div class="card-header bg-white fw-semibold">Nilai Akhir Rapor & Deskripsi Capaian Kompetensi</div>
<div class="card-body table-responsive">
<table class="table table-sm table-bordered align-middle">
    <thead class="table-light"><tr><th width="40">No</th><th>Nama Siswa</th><th width="120">Nilai Akhir</th><th>Deskripsi Capaian Kompetensi</th></tr></thead>
    <tbody>
    @forelse($siswas as $i => $s)
        @php $akhir = $map[$s->id]['akhir'][0] ?? null; @endphp
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $s->nama }}</td>
            <td><input type="number" step="0.01" min="0" max="100" name="nilai[{{ $s->id }}][0]" class="form-control form-control-sm" value="{{ $akhir->nilai ?? '' }}"></td>
            <td>
                <textarea name="deskripsi[{{ $s->id }}]" class="form-control form-control-sm mb-1" rows="2" placeholder="Deskripsi capaian kompetensi...">{{ $akhir->deskripsi ?? '' }}</textarea>
                <textarea name="capaian_kompetensi[{{ $s->id }}]" class="form-control form-control-sm" rows="2" placeholder="Capaian kompetensi tambahan (opsional)...">{{ $akhir->capaian_kompetensi ?? '' }}</textarea>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted">Tidak ada siswa.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
@endif

<div class="d-flex gap-2">
    <button class="btn btn-primary">Simpan Nilai</button>
    <a href="{{ route('tujuan-pembelajaran.index', ['pembelajaran_id' => $pembelajaran->id]) }}" class="btn btn-outline-secondary">Kelola TP</a>
</div>
</form>

<div class="card card-stat mt-3"><div class="card-header bg-white fw-semibold">Impor Nilai</div><div class="card-body">
    <div class="small text-muted mb-2">
        @if(($jenis ?? 'sumatif') === 'akhir') CSV: <code>nama_siswa,nilai,deskripsi,capaian_kompetensi</code>
        @else CSV: <code>nama_siswa,kode_tp,nilai</code>
        @endif
        Header opsional; pemisah koma/titik koma. Nama siswa harus sama; Kode TP bisa kode, urutan, atau TP1.
    </div>
    <form method="POST" action="{{ route('nilai.import', $pembelajaran) }}" enctype="multipart/form-data" class="row g-2 align-items-end">
        @csrf
        <input type="hidden" name="jenis" value="{{ $jenis ?? 'sumatif' }}">
        <div class="col-md-9"><label class="form-label">File CSV</label><input type="file" name="file" class="form-control" accept=".csv,.txt,text/csv" required></div>
        <div class="col-md-3"><button class="btn btn-success w-100">Impor Nilai</button></div>
    </form>
</div></div>
@endsection
