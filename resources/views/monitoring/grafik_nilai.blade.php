@extends('layouts.app')
@section('content')
<h4 class="mb-3">Grafik Nilai Rapor</h4>
<div class="card card-stat mb-3"><div class="card-body">
<form method="GET" class="row g-2 align-items-end">
    <div class="col-md-4"><label class="form-label">Pilih Kelas</label><select name="kelas_id" class="form-select"><option value="">Pilih Kelas</option>@foreach($rombels as $r)<option value="{{ $r->id }}" @selected((string)$kelasId===(string)$r->id)>{{ $r->nama }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-secondary w-100">Tampilkan</button></div>
</form>
</div></div>
<div class="card card-stat"><div class="card-body">
@if($kelasId && count($labels))
    <canvas id="chartNilai" height="120"></canvas>
@else
    <div class="text-muted">Pilih kelas untuk menampilkan grafik.</div>
@endif
</div></div>
@if($kelasId && count($labels))
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chartNilai'), {
    type: 'bar',
    data: {
        labels: @json($labels),
        datasets: [{ label: 'Rata-rata Nilai', data: @json($values), backgroundColor: '#4e73df' }]
    },
    options: { scales: { y: { beginAtZero: true, max: 100 } } }
});
</script>
@endpush
@endif
@endsection
