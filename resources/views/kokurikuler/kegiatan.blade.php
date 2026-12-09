@extends('layouts.app')
@section('content')
<h4 class="mb-3">Data Kegiatan Kokurikuler</h4>
<div class="card card-stat mb-3"><div class="card-body">
<form method="GET" class="row g-2 align-items-end">
    <div class="col-md-5"><label class="form-label">Pilih Tema Kokurikuler</label><select name="tema_id" class="form-select"><option value="">Pilih Tema Kokurikuler</option>@foreach($temas as $t)<option value="{{ $t->id }}" @selected((string)$temaId===(string)$t->id)>{{ $t->nama }}</option>@endforeach</select></div>
    <div class="col-md-3"><label class="form-label">Pilih Fase</label><select name="fase" class="form-select"><option value="">Pilih Fase</option>@foreach(['A','B','C'] as $f)<option value="{{ $f }}" @selected($fase===$f)>{{ $f }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-secondary w-100">Tampilkan</button></div>
</form>
</div></div>
<div class="card card-stat mb-3"><div class="card-header bg-white fw-semibold">Tambah Kegiatan</div><div class="card-body">
<form method="POST" action="{{ route('kokurikuler.store') }}">
@csrf
<div class="row g-2">
    <div class="col-md-4"><label class="form-label">Tema</label><select name="tema_id" class="form-select" required><option value="">Pilih Tema</option>@foreach($temas as $t)<option value="{{ $t->id }}">{{ $t->nama }}</option>@endforeach</select></div>
    <div class="col-md-2"><label class="form-label">Fase</label><select name="fase" class="form-select" required><option value="">Fase</option>@foreach(['A','B','C'] as $f)<option value="{{ $f }}">{{ $f }}</option>@endforeach</select></div>
    <div class="col-md-3"><label class="form-label">Kelas/Rombel</label><input name="kelas" class="form-control" placeholder="Semua kelas / Kelas 4"></div>
    <div class="col-md-12"><label class="form-label">Deskripsi Kegiatan</label><textarea name="deskripsi" class="form-control" rows="2" required></textarea></div>
    <div class="col-md-12"><button class="btn btn-primary">Simpan Kegiatan</button></div>
</div>
</form>
</div></div>
<div class="card card-stat"><div class="card-body table-responsive">
<table class="table table-sm table-bordered">
<thead class="table-light"><tr><th>No</th><th>Tema</th><th>Fase</th><th>Kelas</th><th>Kegiatan</th><th width="70">Aksi</th></tr></thead>
<tbody>
@forelse($items as $i=>$k)
<tr><td>{{ $i+1 }}</td><td>{{ $k->tema->nama ?? '-' }}</td><td>{{ $k->fase }}</td><td>{{ $k->kelas ?? '-' }}</td><td>{{ $k->deskripsi }}</td>
<td><form method="POST" action="{{ route('kokurikuler.destroy', $k) }}" onsubmit="return confirm('Hapus kegiatan ini?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></td></tr>
@empty<tr><td colspan="6" class="text-center text-muted">Belum ada kegiatan. Tambahkan tema terlebih dahulu bila daftar tema kosong.</td></tr>@endforelse
</tbody>
</table>
</div></div>
@endsection
