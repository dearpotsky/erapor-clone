@extends('layouts.app')
@section('content')
<div class="card card-stat mb-3">
    <div class="card-header card-header-sd">
        <h6 class="mb-0">CETAK NILAI RAPOR SISWA</h6>
    </div>
    <div class="card-body">
        <div class="fw-semibold small text-muted mb-2">Pengaturan Hasil Cetak</div>
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label small">Ukuran Kertas:</label>
                <select name="kertas" class="form-select form-select-sm">
                    <option value="A4" @selected(request('kertas','A4')==='A4')>A4</option>
                    <option value="F4" @selected(request('kertas')==='F4')>F4 (Folio)</option>
                </select>
            </div>
            <div class="col-md-1"><label class="form-label small">Margin Kiri (mm):</label><input type="number" name="kiri" class="form-control form-control-sm" value="{{ request('kiri',20) }}"></div>
            <div class="col-md-1"><label class="form-label small">Kanan:</label><input type="number" name="kanan" class="form-control form-control-sm" value="{{ request('kanan',20) }}"></div>
            <div class="col-md-1"><label class="form-label small">Atas:</label><input type="number" name="atas" class="form-control form-control-sm" value="{{ request('atas',20) }}"></div>
            <div class="col-md-1"><label class="form-label small">Bawah:</label><input type="number" name="bawah" class="form-control form-control-sm" value="{{ request('bawah',10) }}"></div>
            <div class="col-md-1"><label class="form-label small">Hal. Pertama:</label><input type="number" name="halawal" class="form-control form-control-sm" value="{{ request('halawal',1) }}"></div>
            <div class="col-md-2">
                <label class="form-label small">Isi Tanda Tangan:</label>
                <select name="isittd" class="form-select form-select-sm">
                    <option value="Tanpa Tanda Tangan" @selected(request('isittd','Tanpa Tanda Tangan')==='Tanpa Tanda Tangan')>Tanpa Tanda Tangan</option>
                    <option value="Isi Tanda Tangan" @selected(request('isittd')==='Isi Tanda Tangan')>Isi Tanda Tangan</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Posisi Tanda Tangan KS:</label>
                <select name="posisittdks" class="form-select form-select-sm">
                    <option value="Sejajar Wali Kelas">Sejajar Wali Kelas</option>
                    <option value="Dibawah Wali Kelas" @selected(request('posisittdks')==='Dibawah Wali Kelas')>Dibawah Wali Kelas</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Tampil Nama Wali:</label>
                <select name="isiwali" class="form-select form-select-sm">
                    <option value="Tanpa Nama Wali Kelas" @selected(request('isiwali','Tanpa Nama Wali Kelas')==='Tanpa Nama Wali Kelas')>Tanpa Nama Walikelas</option>
                    <option value="Isi Nama Wali Kelas" @selected(request('isiwali')==='Isi Nama Wali Kelas')>Isi Nama Wali Kelas</option>
                </select>
            </div>
            <div class="col-md-1"><label class="form-label small">Smt Ke:</label><input type="number" name="smtke" class="form-control form-control-sm" value="{{ request('smtke',1) }}"></div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Pilih Kelas :</label>
                <select name="kelas_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Pilih Kelas</option>
                    @foreach($rombels as $r)<option value="{{ $r->id }}" @selected((string)$kelasId===(string)$r->id)>{{ $r->nama }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-primary btn-sm w-100">Tampilkan</button></div>
        </form>
    </div>
</div>

<div class="card card-stat">
    <div class="card-body table-responsive">
        <table class="table table-sm table-bordered table-striped erapor-dt align-middle">
            <thead class="table-sd">
                <tr><th width="45">No</th><th>Nama Siswa</th><th>NISN</th><th>NIS</th><th width="130">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($siswas as $i => $s)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $s->nama }}</td>
                    <td>{{ $s->nisn }}</td>
                    <td>{{ $s->nis }}</td>
                    <td>
                        <a class="btn btn-primary btn-sm" href="{{ route('cetak-rapor.show', array_merge(['siswa' => $s->id], request()->except(['kelas_id']))) }}" target="_blank">
                            <i class="bx bx-printer me-1"></i>Cetak Rapor
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">Pilih kelas untuk menampilkan siswa.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
