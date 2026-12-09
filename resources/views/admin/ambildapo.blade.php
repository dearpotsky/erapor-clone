@extends('layouts.app')
@section('content')
<div class="card card-stat">
    <div class="card-header card-header-sd">
        <h6 class="mb-0">AMBIL DATA DAPODIK</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('ambildapo.proses') }}">
            @csrf
            <div class="row mb-3 align-items-center">
                <label class="col-sm-3 col-form-label col-form-label-sm fw-semibold">URL Dapodik :</label>
                <div class="col-sm-9">
                    <input name="ip_dapodik" class="form-control form-control-sm" value="{{ old('ip_dapodik', $koneksi->ip_dapodik ?? 'http://localhost:5774') }}" required>
                </div>
            </div>
            <div class="row mb-3 align-items-center">
                <label class="col-sm-3 col-form-label col-form-label-sm fw-semibold">Token / Key :</label>
                <div class="col-sm-9">
                    <input name="key" class="form-control form-control-sm" value="{{ old('key', $koneksi->key ?? '') }}" required>
                </div>
            </div>
            <div class="row mb-3 align-items-center">
                <label class="col-sm-3 col-form-label col-form-label-sm fw-semibold">NPSN :</label>
                <div class="col-sm-9">
                    <input name="npsn" class="form-control form-control-sm" value="{{ old('npsn', $koneksi->npsn ?? '') }}" required>
                </div>
            </div>
            <div class="row mb-3 align-items-center">
                <label class="col-sm-3 col-form-label col-form-label-sm fw-semibold">Semester :</label>
                <div class="col-sm-9">
                    <select name="semester" class="form-select form-select-sm" required>
                        @foreach(\App\Http\Controllers\AuthController::semesterOptions() as $kode => $label)
                            <option value="{{ $kode }}" @selected(session('semester') == $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row mb-3 align-items-center">
                <label class="col-sm-3 col-form-label col-form-label-sm fw-semibold">Proses :</label>
                <div class="col-sm-9">
                    <select name="proses" class="form-select form-select-sm" required>
                        <option value="Tes Koneksi Dapodik">Tes Koneksi Dapodik</option>
                        <option value="Ambil Semester Saja">Ambil Semester Saja</option>
                        <option value="Ambil Semua Data">Ambil Semua Data</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-9 offset-sm-3">
                    <button class="btn btn-primary btn-sm"><i class="bx bx-sync me-1"></i>Proses</button>
                </div>
            </div>
        </form>

        <div class="alert alert-info mt-3 mb-0 small">
            <div class="fw-semibold">Cara kerja:</div>
            <ul class="mb-0 ps-3">
                <li><b>Tes Koneksi Dapodik</b>: memanggil <code>WebService/getSekolah</code> ke Dapodik lokal (cek token/NPSN).</li>
                <li><b>Ambil Semester Saja</b>: sinkron identitas sekolah untuk semester terpilih.</li>
                <li><b>Ambil Semua Data</b>: tarik &amp; sinkron Sekolah, GTK (guru), Rombel, Peserta Didik, Pembelajaran (mapel+guru pengampu), dan Ekstrakurikuler dari Dapodik.</li>
            </ul>
        </div>
    </div>
</div>
@endsection
