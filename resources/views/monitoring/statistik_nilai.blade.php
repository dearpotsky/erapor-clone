@extends('layouts.app')
@section('content')
<h4 class="mb-3">Statistik Nilai Rapor</h4>
<div class="card card-stat mb-3"><div class="card-body">
<form method="GET" class="row g-2 align-items-end">
    <div class="col-md-4"><label class="form-label">Pilih Kelas</label><select name="kelas_id" class="form-select"><option value="">Pilih Kelas</option>@foreach($rombels as $r)<option value="{{ $r->id }}" @selected((string)$kelasId===(string)$r->id)>{{ $r->nama }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-secondary w-100">Tampilkan</button></div>
</form>
</div></div>
<div class="card card-stat"><div class="card-body table-responsive">
<table class="table table-sm table-bordered">
<thead class="table-light"><tr><th>No</th><th>Mata Pelajaran</th><th>Guru</th><th>Jml Siswa Dinilai</th><th>Rata-rata</th><th>Terendah</th><th>Tertinggi</th></tr></thead>
<tbody>
@forelse($stats as $i => $s)
<tr><td>{{ $i+1 }}</td><td>{{ $s->mapel }}</td><td>{{ $s->guru }}</td><td>{{ $s->count }}</td><td>{{ $s->count ? $s->avg : '-' }}</td><td>{{ $s->min ?? '-' }}</td><td>{{ $s->max ?? '-' }}</td></tr>
@empty<tr><td colspan="7" class="text-center text-muted">Pilih kelas untuk melihat statistik.</td></tr>@endforelse
</tbody></table>
</div></div>
@endsection
