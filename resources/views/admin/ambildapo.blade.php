@extends('layouts.app')
@section('content')
<h4 class="mb-3">Ambil Data Dapodik</h4>
<div class="card card-stat"><div class="card-body">
<form method="POST" action="{{ route('ambildapo.proses') }}">@csrf
<div class="row g-3">
    <div class="col-md-6"><label class="form-label">URL Dapodik</label><input name="ip_dapodik" class="form-control" value="{{ old('ip_dapodik', $koneksi->ip_dapodik ?? '') }}" placeholder="contoh: http://localhost:5774" required></div>
    <div class="col-md-6"><label class="form-label">Token / Key Web Service</label><input name="key" class="form-control" value="{{ old('key', $koneksi->key ?? '') }}" placeholder="Token dari Dapodik" autocomplete="off" required></div>
    <div class="col-md-3"><label class="form-label">NPSN</label><input name="npsn" class="form-control" value="{{ old('npsn', $koneksi->npsn ?? '') }}" placeholder="NPSN sekolah" required></div>
    <div class="col-md-4"><label class="form-label">Semester</label>
        <select name="semester" class="form-select" required>
            @foreach(\App\Http\Controllers\AuthController::semesterOptions() as $kode=>$label)
                <option value="{{ $kode }}" @selected(session('semester')==$kode)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-5"><label class="form-label">Proses</label>
        <select name="proses" class="form-select" required>
            <option value="Tes Koneksi Dapodik">Tes Koneksi Dapodik</option>
            <option value="Ambil Semester Saja">Ambil Semester Saja</option>
            <option value="Ambil Semua Data">Ambil Semua Data</option>
        </select>
    </div>
</div>
<div class="mt-3"><button class="btn btn-primary">Proses</button></div>
</form>
<div class="alert alert-info mt-3 mb-0 small">
    <div class="fw-semibold">Cara kerja (sesuai e-Rapor):</div>
    <ul class="mb-0 ps-3">
        <li><b>Tes Koneksi Dapodik</b>: memanggil <code>WebService/getSekolah</code> ke Dapodik lokal (cek token/NPSN).</li>
        <li><b>Ambil Semester Saja</b>: sinkron identitas sekolah untuk semester terpilih.</li>
        <li><b>Ambil Semua Data</b>: tarik & sinkron Sekolah, GTK (guru), Rombel, Peserta Didik, Pembelajaran (mapel+guru pengampu), dan Ekstrakurikuler dari Dapodik.</li>
    </ul>
    <div class="mt-1">Pastikan Dapodik lokal aktif dan Web Service (token) sudah sesuai.</div>
</div>
</div></div>
@endsection
