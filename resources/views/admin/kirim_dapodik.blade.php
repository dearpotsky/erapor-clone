@extends('layouts.app')
@section('content')
<h4 class="mb-3">Kirim Data Nilai ke Dapodik</h4>
<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="card card-stat"><div class="card-body"><div class="text-muted small">Pembelajaran</div><div class="fs-5 fw-semibold">{{ $stats['pembelajaran'] ?? 0 }}</div></div></div></div>
    <div class="col-md-3"><div class="card card-stat"><div class="card-body"><div class="text-muted small">Matev / TP</div><div class="fs-5 fw-semibold">{{ $stats['matev'] ?? 0 }}</div></div></div></div>
    <div class="col-md-3"><div class="card card-stat"><div class="card-body"><div class="text-muted small">Semua Nilai</div><div class="fs-5 fw-semibold">{{ $stats['nilai'] ?? 0 }}</div></div></div></div>
    <div class="col-md-3"><div class="card card-stat"><div class="card-body"><div class="text-muted small">Nilai Akhir</div><div class="fs-5 fw-semibold">{{ $stats['nilai_akhir'] ?? 0 }}</div></div></div></div>
</div>
<div class="card card-stat"><div class="card-body">
<form method="POST" action="{{ route('kirim-dapodik.tes') }}">@csrf
<div class="row g-3">
    <div class="col-md-6"><label class="form-label">URL Dapodik</label><input name="ip_dapodik" class="form-control" value="{{ $koneksi->ip_dapodik ?? 'http://localhost:5774' }}"></div>
    <div class="col-md-6"><label class="form-label">Token / Key</label><input name="key" class="form-control" value="{{ $koneksi->key ?? '' }}"></div>
    <div class="col-md-3"><label class="form-label">NPSN</label><input name="npsn" class="form-control" value="{{ $koneksi->npsn ?? '' }}"></div>
    <div class="col-md-4"><label class="form-label">Semester</label><select name="semester" class="form-select">@foreach(\App\Http\Controllers\AuthController::semesterOptions() as $k=>$v)<option value="{{ $k }}" @selected(session('semester')==$k)>{{ $v }}</option>@endforeach</select></div>
</div>
<div class="mt-3 d-flex flex-wrap gap-2">
    <button type="submit" class="btn btn-info" onclick="this.form.action='{{ route('kirim-dapodik.tes') }}'">Tes Koneksi</button>
    <button type="submit" class="btn btn-warning" onclick="this.form.action='{{ route('kirim-dapodik.matev') }}'">Kirim Matev</button>
    <button type="submit" class="btn btn-success" onclick="this.form.action='{{ route('kirim-dapodik.nilai') }}'">Kirim Nilai</button>
    <button type="reset" class="btn btn-outline-secondary">Reset Form Data</button>
</div>
</form>
<div class="alert alert-info mt-3 mb-0 small">
    <b>Tes Koneksi</b> memanggil Dapodik webservice. <b>Kirim Matev</b> mengirim Tujuan Pembelajaran per pembelajaran/TP ke <code>postMatevRapor</code>. <b>Kirim Nilai</b> mengirim nilai per siswa per TP + Nilai Akhir ke <code>postNilai</code> untuk baris nilai yang sudah diisi. Hanya baris yang berhasil Dapodik terima yang ditandai terkirim; kegagalan ditampilkan, tidak disimulasikan.
</div>
</div></div>
@endsection
