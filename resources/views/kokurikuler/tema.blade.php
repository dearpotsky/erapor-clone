@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h4 class="mb-0">Tema Kegiatan Kokurikuler</h4>
<form method="POST" action="{{ route('tema-kokurikuler.store') }}" class="d-flex gap-2">@csrf<input name="nama" class="form-control form-control-sm" placeholder="Nama tema" required><button class="btn btn-primary btn-sm">Tambah</button></form></div>
<div class="card card-stat"><div class="card-body table-responsive">
<table class="table table-sm table-bordered"><thead class="table-light"><tr><th>No</th><th>Tema Kegiatan Kokurikuler</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($items as $i=>$t)
<tr><td>{{ $i+1 }}</td><td>{{ $t->nama }}</td><td>{{ $t->is_aktif ? 'Aktif' : 'Nonaktif' }}</td>
<td><form method="POST" action="{{ route('tema-kokurikuler.destroy',$t) }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></td></tr>
@empty<tr><td colspan="4" class="text-center text-muted">Belum ada tema.</td></tr>@endforelse
</tbody></table>
</div></div>
@endsection
