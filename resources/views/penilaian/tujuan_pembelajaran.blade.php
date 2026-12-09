@extends('layouts.app')
@section('content')
<h4 class="mb-3">Tujuan Pembelajaran (TP)</h4>
<div class="card card-stat mb-3"><div class="card-body">
<form method="GET" class="row g-2 align-items-end">
    <div class="col-md-8">
        <label class="form-label">Pilih Pembelajaran (Rombel - Mapel - Guru)</label>
        <select name="pembelajaran_id" class="form-select" onchange="this.form.submit()">
            <option value="">-- Pilih Pembelajaran --</option>
            @foreach($pembelajarans as $p)
                <option value="{{ $p->id }}" @selected((string)$pembelajaranId===(string)$p->id)>{{ $p->rombel->nama ?? '-' }} — {{ $p->mataPelajaran->nama ?? '-' }} ({{ $p->guru->nama ?? '-' }})</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-secondary w-100">Tampilkan</button></div>
</form>
</div></div>

@if($selected)
<div class="card card-stat mb-3"><div class="card-header bg-white fw-semibold">Tambah TP — {{ $selected->mataPelajaran->nama ?? '' }} ({{ $selected->rombel->nama ?? '' }})</div>
<div class="card-body">
<form method="POST" action="{{ route('tujuan-pembelajaran.store') }}">
    @csrf
    <input type="hidden" name="pembelajaran_id" value="{{ $selected->id }}">
    <div class="row g-2">
        <div class="col-md-2"><label class="form-label">Kode TP</label><input name="kode_tp" class="form-control" placeholder="TP1"></div>
        <div class="col-md-7"><label class="form-label">Deskripsi Tujuan Pembelajaran</label><textarea name="deskripsi" class="form-control" rows="2" required></textarea></div>
        <div class="col-md-1"><label class="form-label">Urut</label><input name="urutan" type="number" class="form-control" value="{{ $tps->count()+1 }}"></div>
        <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100">Simpan TP</button></div>
    </div>
</form>
</div></div>

<div class="card card-stat mb-3"><div class="card-header bg-white fw-semibold">Impor TP</div><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
        <div class="small text-muted">CSV format: <code>kode_tp,deskripsi,urutan</code>. Bisa juga satu kolom deskripsi. Pemisah koma atau titik koma. Header opsional.</div>
        <a class="btn btn-outline-secondary btn-sm" href="{{ route('tujuan-pembelajaran.template') }}">Download Template</a>
    </div>
    <form method="POST" action="{{ route('tujuan-pembelajaran.import') }}" enctype="multipart/form-data" class="row g-2 align-items-end">
        @csrf
        <input type="hidden" name="pembelajaran_id" value="{{ $selected->id }}">
        <div class="col-md-9"><label class="form-label">File CSV</label><input type="file" name="file" class="form-control" accept=".csv,.txt,text/csv" required></div>
        <div class="col-md-3"><button class="btn btn-success w-100">Impor TP</button></div>
    </form>
</div></div>

<div class="card card-stat"><div class="card-body table-responsive">
<table class="table table-sm table-bordered">
    <thead class="table-light"><tr><th width="60">Urut</th><th width="100">Kode</th><th>Deskripsi TP</th><th width="80">Aksi</th></tr></thead>
    <tbody>
    @forelse($tps as $tp)
        <tr>
            <td>{{ $tp->urutan }}</td>
            <td>{{ $tp->kode_tp }}</td>
            <td>{{ $tp->deskripsi }}</td>
            <td>
                <form method="POST" action="{{ route('tujuan-pembelajaran.destroy', $tp) }}" onsubmit="return confirm('Hapus TP ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted">Belum ada TP untuk pembelajaran ini.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
@endif
@endsection
