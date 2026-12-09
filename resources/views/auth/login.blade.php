<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('erapor.app_title') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/login.css') }}" rel="stylesheet">
</head>

<body>
    <header class="login-topbar d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="{{ route('login') }}" class="d-flex align-items-center gap-2 text-white fw-bold fs-5">
            <i class="bx bxs-book-reader fs-3"></i>
            <span>e-Rapor SD</span>
        </a>
    </header>

    <main class="login-main">
        <div class="login-shell">
            <div class="row g-0">
                <div class="col-lg-7 hero-left">
                    <div class="hero-header d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-white text-danger d-flex align-items-center justify-content-center fw-bold"
                            style="width:46px;height:46px;flex-shrink:0;">
                            <i class="bx bxs-graduation fs-3"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-6">{{ config('erapor.org_name') }}</div>
                        </div>
                    </div>

                    <div class="hero-body my-auto">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="bg-white bg-opacity-15 border border-light border-opacity-25 rounded-4 p-3">
                                <i class="bx bxs-book-bookmark" style="font-size:46px;color:#fff;"></i>
                            </div>
                            <div>
                                <h1 class="fw-bold mb-0" style="font-size:2.3rem;">{{ config('erapor.app_title') }}</h1>
                                <div class="opacity-75 small">{{ config('erapor.org_sub1') }}</div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <span class="hero-badge">{{ config('erapor.org_sub2') }}</span>
                        </div>
                        <div class="fw-bold" style="font-size:2rem;text-shadow:0 2px 6px rgba(0,0,0,.3);">
                            {{ config('erapor.version') }}
                        </div>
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
                            <input type="text" name="username" class="form-control" value="{{ old('username') }}"
                                placeholder="Isi dengan pengguna" required autofocus>
                        </div>

                        <div class="input-group mb-3">
                            <span class="input-group-text input-group-label">Password</span>
                            <input type="password" name="password" id="loginPassword" class="form-control"
                                placeholder="Ketikkan Kata Sandi" required>
                            <button class="btn btn-secondary" type="button" id="togglePassBtn"
                                title="Lihat/Sembunyikan Password" style="background:#680202;border-color:#550303;">
                                <i class="bx bx-hide" id="togglePassIcon"></i>
                            </button>
                        </div>

                        @if($sekolahs->isNotEmpty())
                        <div class="input-group mb-3">
                            <span class="input-group-text input-group-label">Sekolah :</span>
                            <select name="sekolah_id" class="form-select">
                                <option value="">-- Pilih Sekolah --</option>
                                @foreach($sekolahs as $s)
                                <option value="{{ $s->id }}" @selected(old('sekolah_id', $sekolahs->first()?->id) ==
                                    $s->id)>{{ $s->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="input-group mb-2">
                            <span class="input-group-text input-group-label">Semester</span>
                            <select name="semester" class="form-select" required>
                                <option value="">Pilih Semester</option>
                                @foreach($semesters as $kode => $label)
                                <option value="{{ $kode }}" @selected(old('semester')==$kode)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        @else
                        <div class="alert alert-warning small py-2 mb-3">
                            <i class="bx bx-info-circle me-1"></i>Data sekolah/semester akan muncul setelah <b>Ambil
                                Data Dapodik</b> berhasil.
                        </div>
                        @endif

                        <div class="text-end mb-3">
                            <a href="javascript:;" class="small text-primary" data-bs-toggle="modal"
                                data-bs-target="#modalLupaPass">Lupa Password ?</a>
                        </div>

                        <button class="btn btn-sd-login w-100">
                            <i class="bx bxs-lock-open-alt me-1"></i>Masuk
                        </button>
                    </form>

                    <div class="divider-text mb-1">Isi User &amp; Password dengan benar</div>
                </div>
            </div>
        </div>
    </main>

    <footer class="login-footer">
        {{ config('erapor.footer') }}
    </footer>

    <div class="modal fade" id="modalLupaPass" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header text-white" style="background:#680202;">
                    <h5 class="modal-title mb-0"><i class="bx bx-key me-1"></i>Reset Password</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body small">
                    Untuk mereset password akun Guru atau Siswa, silakan login sebagai <strong>Administrator</strong>
                    lalu buka menu <strong>Data Pengguna &rarr; Opsi &rarr; Reset Password / Edit</strong>.
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal">Tutup</button></div>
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
                        <li>Jalankan <strong>Ambil Data Dapodik</strong> untuk menyinkronkan sekolah, guru, rombel,
                            siswa, dan pembelajaran.</li>
                        <li>Generate pengguna Guru &amp; Siswa, lengkapi data Kepala Sekolah, Mapping Mapel Rapor,
                            Logo/TTD, dan Tanggal Rapor.</li>
                        <li>Input Tujuan Pembelajaran &amp; Nilai, lengkapi data Wali Kelas &amp; Kokurikuler, lalu
                            cetak Leger dan Nilai Rapor.</li>
                    </ol>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal">Tutup</button></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/login.js') }}"></script>
</body>

</html>