<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>e-Rapor SD - Aplikasi e-Rapor Jenjang Sekolah Dasar | Direktorat SD</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        body {
            min-height: 100vh;
            font-family: 'Roboto', sans-serif;
            font-size: 14px;
            display: flex;
            flex-direction: column;
            background: linear-gradient(135deg, #f3e5e5 0%, #ead6d6 50%, #f5ecec 100%);
        }
        .login-topbar {
            background: #680202;
            color: #fff;
            padding: 10px 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .login-topbar a {
            color: #f8d7da;
            text-decoration: none;
            font-weight: 500;
            font-size: 13.5px;
        }
        .login-topbar a:hover {
            color: #ffc107;
        }
        .login-main {
            flex: 1 1 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .login-shell {
            width: 100%;
            max-width: 1120px;
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 14px 36px rgba(104, 2, 2, 0.18);
        }
        .hero-left {
            background: linear-gradient(155deg, #741111 0%, #9b1b1b 45%, #580202 100%);
            color: #fff;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 460px;
            overflow: hidden;
        }
        .hero-left::before {
            content: "";
            position: absolute;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            border: 3px solid rgba(255,255,255,0.18);
            right: -60px;
            top: 50%;
            transform: translateY(-50%);
        }
        .hero-left::after {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            left: -60px;
            bottom: -60px;
        }
        .hero-header {
            background: rgba(0, 0, 0, 0.22);
            padding: 16px 22px;
            position: relative;
            z-index: 2;
        }
        .hero-body {
            padding: 28px 28px;
            position: relative;
            z-index: 2;
        }
        .hero-badge {
            display: inline-block;
            background: rgba(255,255,255,0.92);
            color: #3b0101;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 15px;
        }
        .hero-footer {
            background: rgba(0, 0, 0, 0.35);
            padding: 10px 20px;
            font-size: 12px;
            position: relative;
            z-index: 2;
        }
        .login-form-panel {
            padding: 32px 28px;
            background: #fff;
        }
        .login-title {
            color: #3b0101;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .divider-text {
            display: flex;
            align-items: center;
            text-align: center;
            color: #8c8c8c;
            font-size: 12.5px;
            margin: 14px 0 18px 0;
        }
        .divider-text::before, .divider-text::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e5e5e5;
        }
        .divider-text:not(:empty)::before { margin-right: 10px; }
        .divider-text:not(:empty)::after { margin-left: 10px; }
        .input-group-label {
            min-width: 92px;
            justify-content: flex-start;
            background: #f1f3f5;
            color: #3b0101;
            font-weight: 500;
            font-size: 13px;
        }
        .btn-sd-login {
            background: #680202;
            border-color: #550303;
            color: #fff;
            font-weight: 600;
            padding: 10px;
        }
        .btn-sd-login:hover {
            background: #840808;
            border-color: #550303;
            color: #fff;
        }
        .login-footer {
            background: linear-gradient(270deg, #680202, #c91818, #680202);
            background-size: 400% 400%;
            animation: gradientMove 15s ease infinite;
            color: #fff;
            text-align: center;
            padding: 9px 16px;
            font-size: 13px;
        }
    </style>
</head>
<body>
<header class="login-topbar d-flex justify-content-between align-items-center flex-wrap gap-2">
    <a href="{{ route('login') }}" class="d-flex align-items-center gap-2 text-white fw-bold fs-5">
        <i class="bx bxs-book-reader fs-3"></i>
        <span>e-Rapor SD</span>
    </a>
    <nav class="d-flex align-items-center gap-4">
        <a href="{{ route('login') }}"><i class="bx bxs-lock-open me-1"></i>Masuk</a>
        <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#modalPanduan"><i class="bx bx-book-open me-1"></i>Panduan Aplikasi</a>
        <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#modalLupaPass"><i class="bx bx-key me-1"></i>Reset Password</a>
    </nav>
</header>

<main class="login-main">
    <div class="login-shell">
        <div class="row g-0">
            <div class="col-lg-7 hero-left">
                <div class="hero-header d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-white text-danger d-flex align-items-center justify-content-center fw-bold" style="width:46px;height:46px;flex-shrink:0;">
                        <i class="bx bxs-graduation fs-3"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-6">Direktorat Sekolah Dasar</div>
                        <div class="small opacity-75">Direktorat Jenderal PAUD, Pendidikan Dasar, dan Pendidikan Menengah</div>
                        <div class="small opacity-75">Kementerian Pendidikan Dasar dan Menengah</div>
                    </div>
                </div>

                <div class="hero-body my-auto">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-white bg-opacity-15 border border-light border-opacity-25 rounded-4 p-3">
                            <i class="bx bxs-book-bookmark" style="font-size:46px;color:#fff;"></i>
                        </div>
                        <div>
                            <h1 class="fw-bold mb-0" style="font-size:2.3rem;">e-Rapor SD</h1>
                            <div class="opacity-75 small">Sistem Pengolahan Hasil Belajar Sekolah Dasar</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <span class="hero-badge">Aplikasi Laporan Hasil Belajar Jenjang SD</span>
                    </div>
                    <div class="fw-bold" style="font-size:2rem;text-shadow:0 2px 6px rgba(0,0,0,.3);">Versi 2025.1</div>
                </div>

                <div class="hero-footer d-flex flex-wrap gap-3 align-items-center">
                    <span><i class="bx bx-globe me-1"></i>https://ditpsd.kemdikbud.go.id</span>
                    <span><i class="bx bxl-instagram me-1"></i>@ditpsd</span>
                    <span><i class="bx bxl-youtube me-1"></i>ditpsdtv</span>
                </div>
            </div>

            <div class="col-lg-5 login-form-panel d-flex flex-column justify-content-center">
                <div class="text-center">
                    <h5 class="login-title mb-0"><i class="bx bx-log-in-circle me-1"></i>MASUK</h5>
                </div>
                <div class="divider-text">Silahkan Masuk Untuk Memulai Aplikasi</div>

                @if($errors->any())
                    <div class="alert alert-danger py-2 small">
                        <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="input-group mb-3">
                        <span class="input-group-text input-group-label">Username</span>
                        <input type="text" name="username" class="form-control" value="{{ old('username') }}" placeholder="Isi dengan pengguna" required autofocus>
                    </div>

                    <div class="input-group mb-3">
                        <span class="input-group-text input-group-label">Password</span>
                        <input type="password" name="password" id="loginPassword" class="form-control" placeholder="Ketikkan Kata Sandi" required>
                        <button class="btn btn-secondary" type="button" id="togglePassBtn" title="Lihat/Sembunyikan Password" style="background:#680202;border-color:#550303;">
                            <i class="bx bx-hide" id="togglePassIcon"></i>
                        </button>
                    </div>

                    @if($sekolahs->isNotEmpty())
                    <div class="input-group mb-3">
                        <span class="input-group-text input-group-label">Sekolah :</span>
                        <select name="sekolah_id" class="form-select">
                            <option value="">-- Pilih Sekolah --</option>
                            @foreach($sekolahs as $s)
                                <option value="{{ $s->id }}" @selected(old('sekolah_id', $sekolahs->first()?->id) == $s->id)>{{ $s->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="input-group mb-2">
                        <span class="input-group-text input-group-label">Semester</span>
                        <select name="semester" class="form-select" required>
                            <option value="">Pilih Semester</option>
                            @foreach($semesters as $kode => $label)
                                <option value="{{ $kode }}" @selected(old('semester') == $kode)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    @else
                    <div class="alert alert-warning small py-2 mb-3">
                        <i class="bx bx-info-circle me-1"></i>Data sekolah/semester akan muncul setelah <b>Ambil Data Dapodik</b> berhasil.
                    </div>
                    @endif

                    <div class="text-end mb-3">
                        <a href="javascript:;" class="small text-primary" data-bs-toggle="modal" data-bs-target="#modalLupaPass">Lupa Password ?</a>
                    </div>

                    <button class="btn btn-sd-login w-100">
                        <i class="bx bxs-lock-open-alt me-1"></i>Masuk
                    </button>
                </form>

                <div class="divider-text mb-1">Isi User &amp; Password dengan benar</div>
                <div class="text-muted small text-center">Default Admin: <code>administrator</code> / <code>administrator</code></div>
            </div>
        </div>
    </div>
</main>

<footer class="login-footer">
    Aplikasi e-Rapor SD | <strong>Versi 2025.1</strong> | Direktorat Sekolah Dasar | Ditjen PAUD Dikdasmen | Kemendikdasmen
</footer>

<div class="modal fade" id="modalLupaPass" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background:#680202;">
                <h5 class="modal-title mb-0"><i class="bx bx-key me-1"></i>Reset Password</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                Untuk mereset password akun Guru atau Siswa, silakan login sebagai <strong>Administrator</strong> lalu buka menu <strong>Data Pengguna &rarr; Opsi &rarr; Reset Password / Edit</strong>.
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button></div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPanduan" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background:#680202;">
                <h5 class="modal-title mb-0"><i class="bx bx-book-open me-1"></i>Alur Penggunaan e-Rapor SD</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                <ol class="mb-0 ps-3">
                    <li>Login sebagai Administrator dan atur koneksi Web Service Dapodik.</li>
                    <li>Jalankan <strong>Ambil Data Dapodik</strong> untuk menyinkronkan sekolah, guru, rombel, siswa, dan pembelajaran.</li>
                    <li>Generate pengguna Guru &amp; Siswa, lengkapi data Kepala Sekolah, Mapping Mapel Rapor, Logo/TTD, dan Tanggal Rapor.</li>
                    <li>Input Tujuan Pembelajaran &amp; Nilai, lengkapi data Wali Kelas &amp; Kokurikuler, lalu cetak Leger dan Nilai Rapor.</li>
                </ol>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('togglePassBtn')?.addEventListener('click', function () {
    const input = document.getElementById('loginPassword');
    const icon = document.getElementById('togglePassIcon');
    if (!input) return;
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bx bx-show';
    } else {
        input.type = 'password';
        icon.className = 'bx bx-hide';
    }
});
</script>
</body>
</html>
