@extends('layouts.app')
@section('content')
<h4 class="mb-3">Kenaikan Kelas</h4>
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
<form method="POST" action="{{ route('kenaikan.store') }}">
@csrf
<input type="hidden" name="rombel_id" value="{{ $rombelId }}">
<input type="hidden" name="semester" value="{{ $semester }}">
<input type="hidden" name="tahun_pelajaran" value="{{ $tahun }}">
<div class="card card-stat"><div class="card-body table-responsive">
<table class="table table-sm table-bordered align-middle">
    <thead class="table-light"><tr><th>No</th><th>Nama Siswa</th><th width="180">Status</th><th width="160">Ke Kelas</th><th>Catatan</th></tr></thead>
    <tbody>
    @forelse($siswas as $i => $s)
        @php $k = $kenaikans[$s->id] ?? null; @endphp
        <tr>
            <td>{{ $i+1 }}</td><td>{{ $s->nama }}</td>
            <td><select name="rows[{{ $s->id }}][status]" class="form-select form-select-sm">
                <option value="">-</option>
                @foreach(['Naik Kelas','Tinggal di Kelas','Lulus','Tidak Lulus'] as $opt)
                    <option value="{{ $opt }}" @selected(($k->status ?? '')===$opt)>{{ $opt }}</option>
                @endforeach
            </select></td>
            <td><input name="rows[{{ $s->id }}][ke_kelas]" class="form-control form-control-sm" value="{{ $k->ke_kelas ?? '' }}" placeholder="mis. Kelas 5"></td>
            <td><input name="rows[{{ $s->id }}][catatan]" class="form-control form-control-sm" value="{{ $k->catatan ?? '' }}" placeholder="Catatan (opsional)"></td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted">Tidak ada siswa.</td></tr>
    @endforelse
    </tbody>
</table>
@if($siswas->count())<button class="btn btn-primary">Simpan Kenaikan</button>@endif
</div></div>
</form>
@endif
@endsection
