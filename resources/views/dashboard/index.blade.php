@extends('layouts.app')
@section('content')
<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card card-stat bg-sd-maroon text-white h-100" style="background:linear-gradient(135deg,#680202,#7c0b0b);">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="fs-1 opacity-75"><i class="bx bx-shield-quarter"></i></div>
                <div class="flex-grow-1">
                    <h6 class="text-white fw-bold mb-1 border-bottom border-light border-opacity-25 pb-2">
                        Selamat Datang di Halaman {{ ucfirst(auth()->user()->role) }}, Aplikasi e-Rapor SD
                    </h6>
                    <div class="small text-white-50">
                        Anda sedang Login Sebagai <strong class="text-white">{{ ucfirst(auth()->user()->role) }}</strong>
                        @if(!empty($sekolah?->dapodik_sekolah_id) && !empty($sekolah?->nama)) pada <strong class="text-white">{{ $sekolah->nama }}</strong>@endif
                        @if(session('semester_label')), Semester <strong class="text-white">{{ session('semester_label') }}</strong>@endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-stat bg-sd-maroon text-white h-100" style="background:linear-gradient(135deg,#680202,#7c0b0b);">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="fs-1 opacity-75"><i class="bx bx-info-circle"></i></div>
                <div class="flex-grow-1">
                    <h6 class="text-white fw-bold mb-2 border-bottom border-light border-opacity-25 pb-2">
                        Input Nilai Oleh Guru dan Wali {{ $inputNilaiBuka ? 'dibuka' : 'ditutup' }}
                    </h6>
                    <form method="POST" action="{{ route('dashboard.toggle-input') }}">
                        @csrf
                        <button class="btn btn-sm {{ $inputNilaiBuka ? 'btn-danger' : 'btn-success' }}">
                            <i class="bx bx-transfer me-1"></i>{{ $inputNilaiBuka ? 'Tutup Input Nilai' : 'Buka Input Nilai' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card card-stat h-100">
            <div class="card-header card-header-sd">
                <h6 class="mb-0">REKAP DATA</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach([
                        ['label' => 'Pengguna', 'value' => $stats['pengguna'], 'icon' => 'bxs-user-account', 'grad' => 'bg-gradient-electric'],
                        ['label' => 'Online', 'value' => $stats['online'] ?? 1, 'icon' => 'bx-wifi', 'grad' => 'bg-gradient-lush'],
                        ['label' => 'Guru & KS', 'value' => $stats['guru'], 'icon' => 'bxs-user-badge', 'grad' => 'bg-gradient-burning'],
                        ['label' => 'Siswa', 'value' => $stats['siswa'], 'icon' => 'bxs-group', 'grad' => 'bg-gradient-blues'],
                        ['label' => 'Rombel', 'value' => $stats['rombel'], 'icon' => 'bxs-building', 'grad' => 'bg-gradient-kyoto'],
                        ['label' => 'Pembelajaran', 'value' => $stats['pembelajaran'], 'icon' => 'bxs-book-open', 'grad' => 'bg-gradient-maroon'],
                    ] as $c)
                    <div class="col-sm-6 col-md-4">
                        <div class="card border-0 text-white radius-10 {{ $c['grad'] }} shadow-sm h-100">
                            <div class="card-body d-flex justify-content-between align-items-center py-3">
                                <div>
                                    <div class="small fw-semibold opacity-90">{{ $c['label'] }}</div>
                                    <div class="fs-3 fw-bold lh-sm mt-1">{{ $c['value'] }}</div>
                                </div>
                                <i class="bx {{ $c['icon'] }} opacity-75" style="font-size:38px;"></i>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-stat h-100">
            <div class="card-header card-header-sd">
                <h6 class="mb-0">LINK FORM PENDATAAN DAN PANDUAN APLIKASI</h6>
            </div>
            <div class="card-body d-flex flex-column justify-content-between gap-2">
                <a href="{{ route('ambildapo.index') }}" class="btn text-white text-start d-flex justify-content-between align-items-center py-3 px-3 rounded-3"
                   style="background:linear-gradient(135deg,#ff416c,#ff4b2b);">
                    <span class="fw-semibold">Ambil Data &amp; Sinkron Dapodik</span>
                    <i class="bx bx-cloud-download fs-3"></i>
                </a>
                @if(!empty($sekolah?->dapodik_sekolah_id))
                <a href="{{ route('cetak-rapor.index') }}" class="btn text-white text-start d-flex justify-content-between align-items-center py-3 px-3 rounded-3"
                   style="background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);">
                    <span class="fw-semibold">Cetak Nilai Rapor &amp; Leger</span>
                    <i class="bx bx-printer fs-3"></i>
                </a>
                <div class="d-flex flex-wrap gap-1 pt-1">
                    <a href="{{ route('koneksi.index') }}" class="btn btn-outline-secondary btn-sm flex-fill">Web Service</a>
                    <a href="{{ route('pengguna.index') }}" class="btn btn-outline-secondary btn-sm flex-fill">Pengguna</a>
                    <a href="{{ route('mapping-mapel.index') }}" class="btn btn-outline-secondary btn-sm flex-fill">Mapping</a>
                    <a href="{{ route('tanggal-rapor.index') }}" class="btn btn-outline-secondary btn-sm flex-fill">Tanggal Rapor</a>
                </div>
                @else
                <a href="{{ route('koneksi.index') }}" class="btn text-white text-start d-flex justify-content-between align-items-center py-3 px-3 rounded-3"
                   style="background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);">
                    <span class="fw-semibold">Atur Web Service Dapodik</span>
                    <i class="bx bxs-cog fs-3"></i>
                </a>
                <div class="small text-muted">Menu lain akan muncul setelah data sekolah berhasil diambil dari Dapodik.</div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card card-stat">
    <div class="card-header card-header-sd">
        <h6 class="mb-0">STATUS KERJA ADMINISTRATOR</h6>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-sm table-striped table-hover mb-0 align-middle">
            <thead class="table-sd">
                <tr>
                    <th style="width:50px" class="text-center">No</th>
                    <th>Jenis Kegiatan Administrator</th>
                    <th style="width:170px">Status Pekerjaan</th>
                    <th style="width:200px">Progress</th>
                </tr>
            </thead>
            <tbody>
            @foreach($checks as $i => $c)
                <tr class="{{ $c['done'] ? '' : 'table-danger bg-opacity-25' }}">
                    <td class="text-center">{{ $i+1 }}</td>
                    <td>
                        <a href="{{ $c['url'] }}" class="text-decoration-none fw-medium {{ $c['done'] ? 'text-dark' : 'text-danger' }}">
                            {{ $c['label'] }}
                        </a>
                    </td>
                    <td>
                        @if($c['done'])
                            <span class="badge bg-success"><i class="bx bx-check me-1"></i>Sudah dikerjakan</span>
                        @else
                            <span class="badge" style="background:#550303;"><i class="bx bx-x me-1"></i>Belum dikerjakan</span>
                        @endif
                    </td>
                    <td>
                        @if($c['done'])
                            <div class="progress" style="height:18px;">
                                <div class="progress-bar progress-bar-striped bg-success fw-semibold" style="width:100%;">100.00%</div>
                            </div>
                        @else
                            <div class="progress" style="height:18px;">
                                <div class="progress-bar bg-secondary" style="width:0%;"></div>
                            </div>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white py-3">
        <div class="small fw-semibold mb-1">Progres Kerja Utama Administrator :</div>
        <div class="progress" style="height:20px;">
            <div class="progress-bar progress-bar-striped bg-warning text-dark fw-bold" style="width:{{ max($overallProgress, 6) }}%;">
                {{ $overallProgress }}%
            </div>
        </div>
    </div>
</div>
@endsection
