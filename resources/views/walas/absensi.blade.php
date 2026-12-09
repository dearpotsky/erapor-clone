@extends('layouts.app')
@section('content')
<h4 class="mb-3">Absensi Siswa</h4>
<div class="card card-stat mb-3"><div class="card-body">
<form method="GET" class="row g-2 align-items-end">
    <div class="col-md-4"><label class="form-label">Pilih Kelas</label>
        <select name="rombel_id" class="form-select" onchange="this.form.submit()">
            <option value="">-- Pilih Kelas --</option>
            @foreach($rombels as $r)<option value="{{ $r->id }}" @selected((string)$rombelId===(string)$r->id)>{{ $r->nama }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-secondary w-100">Tampilkan</button></div>
</form>
</div></div>
@if($rombelId)
<form method="POST" action="{{ route('absensi.store') }}">
@csrf
<input type="hidden" name="rombel_id" value="{{ $rombelId }}">
<input type="hidden" name="semester" value="{{ $semester }}">
<input type="hidden" name="tahun_pelajaran" value="{{ $tahun }}">
<div class="card card-stat"><div class="card-body table-responsive">
<table class="table table-sm table-bordered align-middle">
    <thead class="table-light"><tr><th>No</th><th>Nama Siswa</th><th width="120">Sakit</th><th width="120">Izin</th><th width="120">Alpa</th></tr></thead>
    <tbody>
    @forelse($siswas as $i => $s)
        @php $a = $absensis[$s->id] ?? null; @endphp
        <tr>
            <td>{{ $i+1 }}</td><td>{{ $s->nama }}</td>
            <td><input type="number" min="0" name="rows[{{ $s->id }}][sakit]" class="form-control form-control-sm" value="{{ $a->sakit ?? 0 }}"></td>
            <td><input type="number" min="0" name="rows[{{ $s->id }}][izin]" class="form-control form-control-sm" value="{{ $a->izin ?? 0 }}"></td>
            <td><input type="number" min="0" name="rows[{{ $s->id }}][alpa]" class="form-control form-control-sm" value="{{ $a->alpa ?? 0 }}"></td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted">Tidak ada siswa di kelas ini.</td></tr>
    @endforelse
    </tbody>
</table>
@if($siswas->count())<button class="btn btn-primary">Simpan Absensi</button>@endif
</div></div>
</form>
@endif
@endsection
