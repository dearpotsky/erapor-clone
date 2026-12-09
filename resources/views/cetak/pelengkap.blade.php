@extends('layouts.app')
@section('content')
<h4 class="mb-3">Pelengkap Rapor (Identitas Peserta Didik)</h4>
<div class="card card-stat mb-3"><div class="card-body">
<form method="GET" class="row g-2 align-items-end">
    <div class="col-md-4"><label class="form-label">Kelas</label><select name="kelas_id" class="form-select" onchange="this.form.submit()"><option value="">Pilih Kelas</option>@foreach($rombels as $r)<option value="{{ $r->id }}" @selected((string)$kelasId===(string)$r->id)>{{ $r->nama }}</option>@endforeach</select></div>
    <div class="col-md-4"><label class="form-label">Siswa</label><select name="siswa_id" class="form-select"><option value="">Pilih Siswa</option>@foreach($siswas as $s)<option value="{{ $s->id }}" @selected((string)$siswaId===(string)$s->id)>{{ $s->nama }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-secondary w-100">Tampilkan</button></div>
    @if($siswa)<div class="col-md-2"><button type="button" onclick="window.print()" class="btn btn-outline-secondary w-100">Cetak</button></div>@endif
</form>
</div></div>
@if($siswa)
<div class="card card-stat"><div class="card-body">
<h5 class="text-center mb-3">IDENTITAS PESERTA DIDIK</h5>
<table class="table table-sm table-borderless" style="max-width:800px">
<tr><td width="260">Nama Peserta Didik</td><td>: {{ $siswa->nama }}</td></tr>
<tr><td>NIS / NISN</td><td>: {{ $siswa->nis ?? '-' }} / {{ $siswa->nisn ?? '-' }}</td></tr>
<tr><td>Tempat, Tanggal Lahir</td><td>: {{ $siswa->tempat_lahir ?? '-' }}, {{ $siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('d-m-Y') : '-' }}</td></tr>
<tr><td>Jenis Kelamin</td><td>: {{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : ($siswa->jenis_kelamin === 'P' ? 'Perempuan' : '-') }}</td></tr>
<tr><td>Agama</td><td>: {{ $siswa->agama ?? '-' }}</td></tr>
<tr><td>Alamat Peserta Didik</td><td>: {{ $siswa->alamat ?? '-' }}</td></tr>
<tr><td>Telepon</td><td>: {{ $siswa->telepon ?? '-' }}</td></tr>
<tr><td>Nama Ayah</td><td>: {{ $siswa->nama_ayah ?? '-' }}</td></tr>
<tr><td>Nama Ibu</td><td>: {{ $siswa->nama_ibu ?? '-' }}</td></tr>
<tr><td>Nama Wali</td><td>: {{ $siswa->nama_wali ?? '-' }}</td></tr>
<tr><td>Kelas</td><td>: {{ $siswa->rombel->nama ?? '-' }}</td></tr>
<tr><td>Sekolah</td><td>: {{ $sekolah->nama ?? '-' }}</td></tr>
<tr><td>Alamat Sekolah</td><td>: {{ $sekolah->alamat ?? '-' }}</td></tr>
</table>
<div class="row mt-4" style="max-width:800px">
    <div class="col-6"></div>
    <div class="col-6 text-center">
        {{ $sekolah->kabupaten ?? '' }}, {{ now()->translatedFormat('d F Y') }}<br>
        Kepala Sekolah<br><br><br><br>
        <b><u>{{ $sekolah->kepala_sekolah ?? '________________________' }}</u></b><br>
        NIP. {{ $sekolah->nip_kepala_sekolah ?? '-' }}
    </div>
</div>
</div></div>
@endif
@endsection
