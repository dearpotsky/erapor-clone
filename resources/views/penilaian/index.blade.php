@extends('layouts.app')
@section('content')
<h4 class="mb-3">Input Nilai</h4>
<div class="card card-stat mb-3"><div class="card-body">
<form method="GET" class="row g-2 align-items-end">
    <div class="col-md-4">
        <label class="form-label">Filter Kelas</label>
        <select name="rombel_id" class="form-select">
            <option value="">-- Semua Kelas --</option>
            @foreach($rombels as $r)
                <option value="{{ $r->id }}" @selected((string)$rombelId===(string)$r->id)>{{ $r->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-secondary w-100">Tampilkan</button></div>
</form>
</div></div>
<div class="card card-stat"><div class="card-body table-responsive">
<table class="table table-sm table-bordered table-hover">
    <thead class="table-light"><tr><th>No</th><th>Kelas</th><th>Mata Pelajaran</th><th>Guru</th><th>Jml TP</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($pembelajarans as $i => $p)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $p->rombel->nama ?? '-' }}</td>
            <td>{{ $p->mataPelajaran->nama ?? '-' }}</td>
            <td>{{ $p->guru->nama ?? '-' }}</td>
            <td>{{ $p->tujuan_pembelajarans_count }}</td>
            <td><a class="btn btn-primary btn-sm" href="{{ route('nilai.show', $p) }}">Input Nilai</a></td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted">Tidak ada pembelajaran. Ambil data Dapodik atau tambah pembelajaran manual.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
@endsection
