@extends('layouts.app')
@section('content')
<div class="card card-stat mb-3">
    <div class="card-header card-header-sd">
        <h6 class="mb-0">LEGER NILAI RAPOR SISWA PER KELAS</h6>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Pilih Kelas :</label>
                <select name="kelas_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Pilih Kelas</option>
                    @foreach($rombels as $r)
                        <option value="{{ $r->id }}" @selected((string)$kelasId===(string)$r->id)>{{ $r->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-primary btn-sm w-100">Tampilkan</button></div>
        </form>
    </div>
</div>

@if($kelasId)
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="card card-stat h-100">
            <div class="card-body">
                <h5 class="fw-bold">Leger Nilai Rapor Semester</h5>
                <p class="text-muted small">Ini berisi leger data nilai rapor siswa pada semester sekarang disajikan dalam bentuk file excel/csv, silahkan klik tombol di bawah ini untuk membuat dan download leger nilai rapor semester sekarang.</p>
                <a href="{{ route('leger.download', ['kelas_id' => $kelasId]) }}" class="btn btn-primary btn-sm">
                    <i class="bx bx-download me-1"></i>Download Leger Semester ini
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-stat h-100">
            <div class="card-body">
                <h5 class="fw-bold">Cetak / Preview Leger Kelas</h5>
                <p class="text-muted small">Anda juga dapat langsung mencetak tabel rekap leger kelas di bawah ini atau melihat rata-rata nilai rapor per siswa.</p>
                <button onclick="window.print()" class="btn btn-outline-secondary btn-sm">
                    <i class="bx bx-printer me-1"></i>Cetak Halaman Ini
                </button>
            </div>
        </div>
    </div>
</div>
@endif

<div class="card card-stat">
    <div class="card-body table-responsive">
        <table class="table table-sm table-bordered table-striped align-middle">
            <thead class="table-sd">
                <tr>
                    <th width="45">No</th>
                    <th>Nama Siswa</th>
                    <th>NISN</th>
                    @foreach($mapels as $p)
                        <th class="text-center" title="{{ $p->mataPelajaran->nama ?? '' }}">
                            {{ $p->mataPelajaran->nama_singkat ?? \Illuminate\Support\Str::limit($p->mataPelajaran->nama ?? '-', 8, '') }}
                        </th>
                    @endforeach
                    <th class="text-center">Rata2</th>
                </tr>
            </thead>
            <tbody>
            @forelse($siswas as $i => $s)
                @php $vals = []; @endphp
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $s->nama }}</td>
                    <td>{{ $s->nisn }}</td>
                    @foreach($mapels as $p)
                        @php $v = $nilaiMap[$s->id][$p->id] ?? null; if($v !== null) $vals[] = (float)$v; @endphp
                        <td class="text-center">{{ $v !== null ? $v : '-' }}</td>
                    @endforeach
                    <td class="fw-semibold text-center">{{ count($vals) ? round(array_sum($vals)/count($vals), 1) : '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="{{ 4 + $mapels->count() }}" class="text-center text-muted">Pilih kelas untuk menampilkan leger.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="small text-muted mt-2">Nilai diambil dari Nilai Akhir; bila kosong, memakai rata-rata Sumatif per TP.</div>
    </div>
</div>
@endsection
