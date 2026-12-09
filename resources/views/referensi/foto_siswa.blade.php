@extends('layouts.app')
@section('content')
<h4 class="mb-3">Data Foto Siswa</h4>
<div class="card card-stat mb-3"><div class="card-body">
<form method="GET" class="row g-2 align-items-end">
    <div class="col-md-4">
        <label class="form-label">Pilih Kelas</label>
        <select name="rombel_id" class="form-select">
            <option value="">-- Semua Kelas --</option>
            @foreach($rombels as $r)
                <option value="{{ $r->id }}" @selected((string)($rombelId ?? '') === (string)$r->id)>{{ $r->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-secondary w-100">Tampilkan</button></div>
</form>
</div></div>
<div class="card card-stat"><div class="card-body table-responsive">
    <p class="text-muted small mb-2">Format JPG/JPEG/PNG, maks 1 MB. Foto disimpan per siswa; upload baru mengganti foto lama.</p>
    <table class="table table-sm table-bordered">
        <thead class="table-light"><tr><th>No</th><th>Foto</th><th>Nama Siswa</th><th>NISN</th><th>NIS</th><th>Kelas</th><th width="260">Upload / Reset</th></tr></thead>
        <tbody>
        @forelse($siswas as $i => $s)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>
                    @if($s->foto)<img src="{{ asset('storage/'.$s->foto) }}" alt="Foto {{ $s->nama }}" style="width:50px;height:60px;object-fit:cover;border:1px solid #ddd">@else<span class="text-muted small">Belum ada</span>@endif
                </td>
                <td>{{ $s->nama }}</td>
                <td>{{ $s->nisn }}</td>
                <td>{{ $s->nis }}</td>
                <td>{{ $s->rombel->nama ?? '-' }}</td>
                <td>
                    <form method="POST" action="{{ route('foto-siswa.upload', $s) }}" enctype="multipart/form-data" class="d-flex gap-1 mb-1">
                        @csrf
                        <input type="file" name="foto" class="form-control form-control-sm" accept=".jpg,.jpeg,.png" required>
                        <button class="btn btn-primary btn-sm" title="Upload">↑</button>
                    </form>
                    @if($s->foto)
                    <form method="POST" action="{{ route('foto-siswa.reset', $s) }}" onsubmit="return confirm('Hapus foto?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm w-100">Reset Foto</button>
                    </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted">Pilih kelas / tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection
