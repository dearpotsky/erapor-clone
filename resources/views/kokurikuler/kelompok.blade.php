@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h4 class="mb-0">Data Kelompok dan Koordinator Kokurikuler</h4></div>
<div class="card card-stat mb-3"><div class="card-header bg-white fw-semibold">Buat Kelompok Kokurikuler</div><div class="card-body">
<form method="POST" action="{{ route('kelompok-kokurikuler.store') }}">
@csrf
<div class="row g-3">
    <div class="col-md-4"><label class="form-label">Nama Kelompok</label><input name="nama" class="form-control" required></div>
    <div class="col-md-2"><label class="form-label">Fase</label><select name="fase" class="form-select" required><option value="">Fase</option>@foreach(['A','B','C'] as $f)<option value="{{ $f }}">{{ $f }}</option>@endforeach</select></div>
    <div class="col-md-6"><label class="form-label">Koordinator</label><select name="koordinator_guru_id" class="form-select"><option value="">-</option>@foreach($gurus as $g)<option value="{{ $g->id }}">{{ $g->nama }}</option>@endforeach</select></div>
    <div class="col-md-12"><label class="form-label">Anggota</label>
        <div class="row g-1 border rounded p-2" style="max-height:180px;overflow:auto">
        @foreach($gurus as $g)
            <div class="col-md-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="anggota[]" value="{{ $g->id }}" id="ang{{ $g->id }}"><label class="form-check-label" for="ang{{ $g->id }}">{{ $g->nama }}</label></div></div>
        @endforeach
        </div>
    </div>
    <div class="col-md-12"><label class="form-label">Keterangan</label><input name="keterangan" class="form-control"></div>
    <div class="col-md-12"><button class="btn btn-primary">Simpan Kelompok</button></div>
</div>
</form>
</div></div>
<div class="card card-stat"><div class="card-body table-responsive">
<table class="table table-sm table-bordered">
<thead class="table-light"><tr><th>No</th><th>Kelompok</th><th>Fase</th><th>Koordinator</th><th>Anggota</th><th>Keterangan</th><th width="70">Aksi</th></tr></thead>
<tbody>
@forelse($items as $i=>$k)
@php $anggotaIds = $k->anggota ?? []; @endphp
<tr><td>{{ $i+1 }}</td><td>{{ $k->nama }}</td><td>{{ $k->fase ?? '-' }}</td><td>{{ $k->koordinator->nama ?? '-' }}</td>
<td>
    @if(count($anggotaIds))
        @foreach($anggotaIds as $gid)<span class="badge bg-light text-dark border me-1">{{ $guruMap[$gid]->nama ?? '-' }}</span>@endforeach
    @else - @endif
</td>
<td>{{ $k->keterangan ?? '-' }}</td>
<td><form method="POST" action="{{ route('kelompok-kokurikuler.destroy', $k) }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></td></tr>
@empty<tr><td colspan="7" class="text-center text-muted">Belum ada kelompok kokurikuler.</td></tr>@endforelse
</tbody></table>
</div></div>
@endsection
