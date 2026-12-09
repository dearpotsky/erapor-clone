@extends('layouts.app')
@section('content')
<div class="card card-stat">
    <div class="card-header card-header-sd">
        <h6 class="mb-0">BACKUP DAN RESTORE DATA E-RAPOR</h6>
    </div>
    <div class="card-body">
        <ul class="nav nav-tabs mb-3" role="tablist">
            <li class="nav-item">
                <button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#tabBackup" type="button">
                    <i class="bx bxs-data me-1"></i>Backup Data
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tabRestore" type="button">
                    <i class="bx bx-upload me-1"></i>Restore Data
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tabRestoreSp" type="button">
                    <i class="bx bx-history me-1"></i>Restore Data dari Rapor SP 2025
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="tabBackup">
                <h5 class="fw-bold">Backup Data Aplikasi e-Rapor.</h5>
                <p class="text-muted mb-1">Untuk keamanan, silahkan lakukan proses backup data secara rutin dan simpan hasil backup anda pada tempat yang aman</p>
                <p class="text-muted mb-3">Untuk melakukan backup data, silahkan klik tombol Backup Data dibawah ini, tunggu hingga proses selesai</p>
                <div class="small text-muted mb-3">
                    Driver: <code>{{ $driver ?? 'sqlite' }}</code> &bull;
                    Database: <code>{{ $conn['database'] ?? '-' }}</code>
                </div>
                <div class="text-end">
                    <form method="POST" action="{{ route('backup-restore.backup') }}">
                        @csrf
                        <button class="btn btn-primary btn-sm"><i class="bx bx-download me-1"></i>Backup Data</button>
                    </form>
                </div>
            </div>

            <div class="tab-pane fade" id="tabRestore">
                <h5 class="fw-bold">Restore Hasil Backup Aplikasi e-Rapor.</h5>
                <p class="text-muted">Untuk melakukan Upload dan restore data dari hasil backup Aplikasi e-Rapor, Silahkan Choose File hasil backup yang akan direstore, kemudian klik tombol "Upload dan Restore Data e-Rapor".</p>
                <div class="alert alert-warning small">Restore akan menimpa/menjalankan data ke database aktif. Pastikan file backup valid dan sesuai ({{ ($driver ?? 'sqlite') === 'sqlite' ? '.sqlite / .db' : '.sql' }}).</div>
                <h6 class="fw-semibold">Pilih File Backup yang akan direstore</h6>
                <form method="POST" action="{{ route('backup-restore.restore') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="sql_file" class="form-control mb-3" accept="{{ ($driver ?? 'sqlite') === 'sqlite' ? '.sqlite,.db,.sqlite3' : '.sql,.txt' }}" required>
                    <button class="btn btn-primary btn-sm" onclick="return confirm('Restore akan menimpa database aktif. Lanjutkan?')">
                        <i class="bx bx-upload me-1"></i>Upload dan Restore Data e-Rapor
                    </button>
                </form>
            </div>

            <div class="tab-pane fade" id="tabRestoreSp">
                <h5 class="fw-bold">Restore Hasil Backup Aplikasi Rapor SP 2025.</h5>
                <p class="text-muted mb-1">Untuk melakukan restore data dari hasil backup Aplikasi Rapor SP, Silahkan upload file hasil backup Rapor SP 2025 pada form berikut.</p>
                <p class="text-muted">Silahkan Choose File hasil backup Rapor SP 2025 yang akan direstore, kemudian klik tombol "Upload dan Restore Data Rapor SP".</p>
                <h6 class="fw-semibold">Pilih File Backup Rapor SP yang akan direstore</h6>
                <form method="POST" action="{{ route('backup-restore.restore') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="sql_file" class="form-control mb-3" accept="{{ ($driver ?? 'sqlite') === 'sqlite' ? '.sqlite,.db,.sqlite3,.sql' : '.sql,.txt' }}" required>
                    <button class="btn btn-primary btn-sm" onclick="return confirm('Upload dan Restore Data Rapor SP ke database aktif?')">
                        <i class="bx bx-upload me-1"></i>Upload dan Restore Data Rapor SP
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
