@extends('layouts.app')
@section('content')
<h4 class="mb-3">Nilai Ekstrakurikuler</h4>
<div class="card card-stat mb-3"><div class="card-body">
<form method="GET" class="row g-2 align-items-end">
    <div class="col-md-4"><label class="form-label">Pilih Kelas</label>
        <select name="rombel_id" class="form-select">
            <option value="">-- Pilih Kelas --</option>
            @foreach($rombels as $r)<option value="{{ $r->id }}" @selected((string)$rombelId===(string)$r->id)>{{ $r->nama }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-4"><label class="form-label">Pilih Ekstrakurikuler</label>
        <select name="ekstrakurikuler_id" class="form-select">
            <option value="">-- Pilih Ekskul --</option>
            @foreach($ekskuls as $e)<option value="{{ $e->id }}" @selected((string)$ekskulId===(string)$e->id)>{{ $e->nama }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-secondary w-100">Tampilkan</button></div>
</form>
</div></div>
@if($rombelId && $ekskulId)
<form method="POST" action="{{ route('nilai-ekskul.store') }}">
@csrf
<input type="hidden" name="rombel_id" value="{{ $rombelId }}">
<input type="hidden" name="ekstrakurikuler_id" value="{{ $ekskulId }}">
<input type="hidden" name="semester" value="{{ $semester }}">
<input type="hidden" name="tahun_pelajaran" value="{{ $tahun }}">
<div class="card card-stat"><div class="card-body table-responsive">
<table class="table table-sm table-bordered align-middle">
    <thead class="table-light"><tr><th>No</th><th>Nama Siswa</th><th width="160">Predikat</th><th>Deskripsi</th></tr></thead>
    <tbody>
    @forelse($siswas as $i => $s)
        @php $n = $nilais[$s->id] ?? null; @endphp
        <tr>
            <td>{{ $i+1 }}</td><td>{{ $s->nama }}</td>
            <td><select name="rows[{{ $s->id }}][predikat]" class="form-select form-select-sm">
                <option value="">-</option>
                @foreach(['Sangat Baik','Baik','Cukup','Perlu Bimbingan'] as $p)
                    <option value="{{ $p }}" @selected(($n->predikat ?? '')===$p)>{{ $p }}</option>
                @endforeach
            </select></td>
            <td><input name="rows[{{ $s->id }}][deskripsi]" class="form-control form-control-sm" value="{{ $n->deskripsi ?? '' }}" placeholder="Deskripsi capaian ekskul..."></td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted">Tidak ada siswa.</td></tr>
    @endforelse
    </tbody>
</table>
@if($siswas->count())<button class="btn btn-primary">Simpan Nilai Ekskul</button>@endif
</div></div>
</form>
@endif
@endsection
