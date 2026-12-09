@extends('layouts.app')
@section('content')
<h4 class="mb-3">Perkembangan Nilai Siswa</h4>
<div class="card card-stat mb-3"><div class="card-body">
<form method="GET" class="row g-2 align-items-end">
    <div class="col-md-4"><label class="form-label">Kelas</label><select name="kelas_id" class="form-select" onchange="this.form.submit()"><option value="">Pilih Kelas</option>@foreach($rombels as $r)<option value="{{ $r->id }}" @selected((string)$kelasId===(string)$r->id)>{{ $r->nama }}</option>@endforeach</select></div>
    <div class="col-md-4"><label class="form-label">Siswa</label><select name="siswa_id" class="form-select"><option value="">Pilih Siswa</option>@foreach($siswas as $s)<option value="{{ $s->id }}" @selected((string)$siswaId===(string)$s->id)>{{ $s->nama }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-secondary w-100">Tampilkan</button></div>
</form>
</div></div>
<div class="card card-stat"><div class="card-body table-responsive">
<table class="table table-sm table-bordered">
<thead class="table-light"><tr><th>No</th><th>Mata Pelajaran</th><th>Rata-rata Formatif</th><th>Rata-rata Sumatif</th><th>Nilai Akhir</th></tr></thead>
<tbody>
@forelse($rows as $i => $r)
<tr><td>{{ $i+1 }}</td><td>{{ $r->mapel }}</td><td>{{ $r->formatif ?? '-' }}</td><td>{{ $r->sumatif ?? '-' }}</td><td class="fw-semibold">{{ $r->akhir ?? ($r->sumatif ?? '-') }}</td></tr>
@empty<tr><td colspan="5" class="text-center text-muted">Pilih kelas dan siswa untuk melihat perkembangan nilai.</td></tr>@endforelse
</tbody></table>
</div></div>
@endsection
