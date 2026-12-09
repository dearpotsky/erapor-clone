<!doctype html>
<html lang="id" class="sd-theme">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'e-Rapor SD - Aplikasi e-Rapor Jenjang Sekolah Dasar | Direktorat SD' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        @keyframes gradientMove {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        :root {
            --sd-maroon-dark: #680202;
            --sd-maroon: #741111;
            --sd-maroon-deep: #2d0000;
            --sd-heading: #3b0101;
            --sd-accent: #e3ff00;
            --sd-sidebar-w: 250px;
            --sd-sidebar-mini: 70px;
            --sd-header-h: 60px;
        }

        html,
        body {
            height: 100%;
        }

        body {
            font-family: 'Roboto', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 14px;
            color: #4c5258;
            letter-spacing: 0.2px;
            background-color: #f4f4f4;
            overflow-x: hidden;
        }

        html.sd-theme body {
            background-color: hsla(0, 98%, 19%, 0.14);
        }

        html.dark-theme body {
            background-color: #121820;
            color: #d6dce5;
        }

        html.light-theme body {
            background-color: #f4f6f9;
        }

        a {
            text-decoration: none;
        }

        .wrapper {
            width: 100%;
            min-height: 100vh;
            position: relative;
        }

        /* ================= SIDEBAR ================= */
        .sidebar-wrapper {
            width: var(--sd-sidebar-w);
            height: 100vh;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            background: #fff;
            z-index: 1030;
            display: flex;
            flex-direction: column;
            box-shadow: 0 0.3rem 0.8rem rgba(0, 0, 0, 0.14);
            transition: width 0.2s ease-out, left 0.2s ease-out;
        }

        html.sd-theme .sidebar-wrapper {
            background: var(--sd-maroon-dark);
            border-right: 1px solid rgba(45, 0, 0, 0.4);
        }

        html.semi-dark .sidebar-wrapper,
        html.dark-theme .sidebar-wrapper {
            background: #171f29;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar-header {
            width: 100%;
            height: var(--sd-header-h);
            flex: 0 0 var(--sd-header-h);
            display: flex;
            align-items: center;
            padding: 0 15px;
            background: #fff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            z-index: 2;
        }

        html.sd-theme .sidebar-header {
            background: linear-gradient(270deg, #680202, #e00000, #ef9797, #680202, #e00000);
            background-size: 800% 800%;
            animation: gradientMove 10s ease infinite;
        }

        html.semi-dark .sidebar-header,
        html.dark-theme .sidebar-header {
            background: #171f29;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .logo-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.16);
            color: #fff;
            font-size: 20px;
            flex-shrink: 0;
        }

        html.light-theme .logo-icon {
            background: #0d6efd;
            color: #fff;
        }

        .logo-text {
            font-size: 20px;
            font-weight: 700;
            margin-left: 10px;
            margin-bottom: 0;
            letter-spacing: 0.5px;
            color: #0d6efd;
            white-space: nowrap;
        }

        html.sd-theme .sidebar-header .logo-text,
        html.semi-dark .sidebar-header .logo-text,
        html.dark-theme .sidebar-header .logo-text {
            color: #f3f4f6;
        }

        .toggle-icon {
            font-size: 22px;
            cursor: pointer;
            color: #0d6efd;
            line-height: 1;
            padding: 4px;
            border-radius: 6px;
        }

        html.sd-theme .sidebar-header .toggle-icon,
        html.semi-dark .sidebar-header .toggle-icon,
        html.dark-theme .sidebar-header .toggle-icon {
            color: #f3f4f6;
        }

        .toggle-icon:hover {
            background: rgba(255, 255, 255, 0.14);
        }

        /* Dedicated scrollable area inside sidebar */
        .sidebar-scroll {
            flex: 1 1 auto;
            min-height: 0;
            height: calc(100vh - var(--sd-header-h));
            overflow-y: auto;
            overflow-x: hidden;
            overscroll-behavior: contain;
            scrollbar-gutter: stable;
            padding: 8px 10px 24px 10px;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 7px;
        }

        .sidebar-scroll::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.12);
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: rgba(238, 162, 162, 0.68);
            border-radius: 99px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 220, 220, 0.9);
        }

        html.light-theme .sidebar-scroll::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.22);
        }

        .sidebar-user-mini {
            padding: 10px 12px;
            margin-bottom: 6px;
            border-radius: 8px;
            background: rgba(0, 0, 0, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: rgba(255, 255, 255, 0.85);
            font-size: 12px;
        }

        html.light-theme .sidebar-user-mini {
            background: #f8f9fa;
            border-color: #e9ecef;
            color: #495057;
        }

        .metismenu {
            padding: 0;
            margin: 0;
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .metismenu ul {
            padding: 4px 0;
            margin: 4px 0 2px 0;
            list-style: none;
            border-radius: 6px;
            border: 1px solid #ededed;
            background: #fff;
            border-left: 2px solid #6588fc;
            border-bottom: 2px solid #6588fc;
        }

        html.sd-theme .metismenu ul {
            border: 1px solid rgba(255, 255, 255, 0.06);
            background: rgba(255, 255, 255, 0.08);
            border-left: 2px solid #2d0000;
            border-bottom: 2px solid #2d0000;
        }

        html.semi-dark .metismenu ul,
        html.dark-theme .metismenu ul {
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(255, 255, 255, 0.05);
            border-left: 2px solid #0d6efd;
        }

        .metismenu a {
            position: relative;
            display: flex;
            align-items: center;
            padding: 8px 12px;
            font-size: 14px;
            color: #5f5f5f;
            border: 1px solid transparent;
            border-radius: 8px;
            transition: all 0.2s ease-out;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        html.sd-theme .metismenu a {
            color: #d0c7c7;
        }

        html.semi-dark .metismenu a,
        html.dark-theme .metismenu a {
            color: #b7c2d0;
        }

        .metismenu a .parent-icon {
            font-size: 20px;
            width: 24px;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .metismenu a .menu-title {
            margin-left: 10px;
            flex: 1 1 auto;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .metismenu a .menu-arrow {
            font-size: 17px;
            margin-left: 6px;
            transition: transform 0.25s ease;
            flex-shrink: 0;
        }

        .metismenu a[aria-expanded="true"] .menu-arrow {
            transform: rotate(-90deg);
        }

        .metismenu ul a {
            padding: 7px 12px 7px 14px;
            font-size: 13.5px;
            border: 0;
            border-radius: 6px;
            margin: 1px 4px;
        }

        .metismenu ul a i {
            margin-right: 8px;
            font-size: 15px;
            flex-shrink: 0;
        }

        .metismenu>li.mm-active>a,
        .metismenu a.active,
        .metismenu a:hover,
        .metismenu a:focus {
            color: #0d6efd;
            background: rgba(13, 110, 253, 0.12);
        }

        html.sd-theme .metismenu>li.mm-active>a,
        html.sd-theme .metismenu a.active,
        html.sd-theme .metismenu a:hover,
        html.sd-theme .metismenu a[aria-expanded="true"] {
            color: var(--sd-accent);
            background: rgba(54, 1, 1, 0.42);
            border-radius: 8px;
            border-left: 5px solid var(--sd-maroon-deep);
            border-top: 2px solid var(--sd-maroon-deep);
        }

        html.sd-theme .metismenu ul a.active,
        html.sd-theme .metismenu ul a:hover {
            color: var(--sd-accent);
            background: rgba(45, 0, 0, 0.48);
            border-left: 3px solid var(--sd-accent);
            border-top: 0;
        }

        html.semi-dark .metismenu>li.mm-active>a,
        html.semi-dark .metismenu a.active,
        html.semi-dark .metismenu a:hover,
        html.dark-theme .metismenu>li.mm-active>a,
        html.dark-theme .metismenu a.active,
        html.dark-theme .metismenu a:hover {
            color: #fff;
            background: rgba(13, 110, 253, 0.25);
        }

        .menu-label {
            padding: 14px 10px 4px 10px;
            text-transform: uppercase;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.7px;
            color: #9ba3ab;
        }

        html.sd-theme .menu-label {
            color: rgba(255, 215, 215, 0.65);
        }

        /* ================= TOPBAR ================= */
        .topbar {
            position: fixed;
            top: 0;
            left: var(--sd-sidebar-w);
            right: 0;
            height: var(--sd-header-h);
            background: #fff;
            z-index: 1020;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.08);
            transition: left 0.2s ease-out;
        }

        html.sd-theme .topbar {
            background: linear-gradient(270deg, #680202, #e00000, #680202, #e00000, #680202, #ef9797);
            background-size: 800% 800%;
            animation: gradientMove 20s ease infinite;
        }

        html.dark-theme .topbar {
            background: #171f29;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .topbar .navbar {
            width: 100%;
            height: var(--sd-header-h);
            padding: 0 24px;
        }

        .topbar-title {
            font-weight: 700;
            font-size: 18px;
            color: #fff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        html.light-theme .topbar-title {
            color: #212529;
        }

        .mobile-toggle-menu {
            display: none;
            font-size: 26px;
            color: #fff;
            cursor: pointer;
            margin-right: 12px;
            line-height: 1;
        }

        html.light-theme .mobile-toggle-menu {
            color: #333;
        }

        .user-box {
            display: flex;
            align-items: center;
            height: var(--sd-header-h);
            border-left: 1px solid rgba(255, 255, 255, 0.18);
            padding-left: 14px;
            margin-left: 12px;
        }

        html.light-theme .user-box {
            border-left-color: #e9ecef;
        }

        .user-avatar-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.55);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 15px;
            overflow: hidden;
            flex-shrink: 0;
        }

        html.light-theme .user-avatar-circle {
            background: #0d6efd;
            border-color: #cfe2ff;
        }

        .user-info .user-name {
            font-size: 14px;
            font-weight: 500;
            color: #fff;
            line-height: 1.2;
        }

        .user-info .designation {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.2;
        }

        html.light-theme .user-info .user-name {
            color: #212529;
        }

        html.light-theme .user-info .designation {
            color: #6c757d;
        }

        /* ================= CONTENT & FOOTER ================= */
        .page-wrapper {
            margin-top: var(--sd-header-h);
            margin-left: var(--sd-sidebar-w);
            padding-bottom: 52px;
            min-height: calc(100vh - var(--sd-header-h));
            transition: margin-left 0.2s ease-out;
        }

        .page-content {
            padding: 1.35rem 1.5rem 1rem 1.5rem;
        }

        .page-footer {
            position: fixed;
            left: var(--sd-sidebar-w);
            right: 0;
            bottom: 0;
            text-align: center;
            padding: 7px 14px;
            font-size: 13px;
            background: #fff;
            border-top: 1px solid #e4e4e4;
            z-index: 1015;
            transition: left 0.2s ease-out;
        }

        html.sd-theme .page-footer {
            color: #fff;
            border-top: 1px solid rgba(88, 4, 4, 0.25);
            background: linear-gradient(270deg, #680202, #e00000, #680202, #e00000, #680202, #ef9797);
            background-size: 800% 800%;
            animation: gradientMove 20s ease infinite;
        }

        html.dark-theme .page-footer {
            background: #171f29;
            color: #adb5bd;
            border-top-color: rgba(255, 255, 255, 0.08);
        }

        /* ================= SD THEME COMPONENTS ================= */
        .card-stat {
            border: 0;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        html.dark-theme .card,
        html.dark-theme .card-stat {
            background: #1e2733;
            color: #e4e8ef;
            border-color: rgba(255, 255, 255, 0.08);
        }

        html.sd-theme h4,
        html.sd-theme h5,
        html.sd-theme h6 {
            color: var(--sd-heading);
        }

        html.sd-theme .sidebar-wrapper h4,
        html.sd-theme .bg-sd-maroon h5,
        html.sd-theme .bg-sd-maroon h6,
        html.sd-theme .card-header-sd h5,
        html.sd-theme .card-header-sd h6 {
            color: #fff;
        }

        html.sd-theme .btn-primary {
            background-color: var(--sd-maroon);
            border-color: #550303;
            color: #fff;
        }

        html.sd-theme .btn-primary:hover,
        html.sd-theme .btn-primary:focus {
            background-color: #5a0a0a;
            border-color: #3f0101;
            color: #fff;
        }

        html.sd-theme .bg-primary {
            background-color: var(--sd-maroon) !important;
        }

        html.sd-theme .table thead.table-sd th,
        html.sd-theme .table thead.table-light th {
            background-color: var(--sd-maroon);
            color: #fff;
            border-color: rgba(255, 255, 255, 0.15);
            font-weight: 500;
        }

        .card-header-sd {
            background-color: #741111 !important;
            color: #fff !important;
            font-weight: 600;
            letter-spacing: 0.4px;
            border-top-left-radius: 10px !important;
            border-top-right-radius: 10px !important;
        }

        html.light-theme .card-header-sd,
        html.semi-dark .card-header-sd {
            background-color: #0d6efd !important;
        }

        .table-sm td,
        .table-sm th {
            vertical-align: middle;
        }

        .bg-gradient-electric {
            background: linear-gradient(to right, #6a11cb, #2575fc) !important;
        }

        .bg-gradient-lush {
            background: linear-gradient(to right, #11998e, #38ef7d) !important;
        }

        .bg-gradient-burning {
            background: linear-gradient(to right, #ff416c, #ff4b2b) !important;
        }

        .bg-gradient-blues {
            background: linear-gradient(to right, #2f80ed, #56ccf2) !important;
        }

        .bg-gradient-kyoto {
            background: linear-gradient(to right, #f7971e, #ffd200) !important;
        }

        .bg-gradient-maroon {
            background: linear-gradient(to right, #680202, #9e1b1b) !important;
        }

        /* DataTable toolbar */
        .erapor-dt-toolbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .erapor-dt-footer {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
            font-size: 13px;
        }

        /* ================= COLLAPSED / RESPONSIVE ================= */
        @media screen and (min-width: 1025px) {

            .wrapper.toggled .topbar,
            .wrapper.toggled .page-footer {
                left: var(--sd-sidebar-mini);
            }

            .wrapper.toggled .page-wrapper {
                margin-left: var(--sd-sidebar-mini);
            }

            .wrapper.toggled:not(.sidebar-hovered) .sidebar-wrapper {
                width: var(--sd-sidebar-mini);
            }

            .wrapper.toggled:not(.sidebar-hovered) .sidebar-header {
                justify-content: center;
                padding: 0 8px;
            }

            .wrapper.toggled:not(.sidebar-hovered) .logo-text,
            .wrapper.toggled:not(.sidebar-hovered) .toggle-icon,
            .wrapper.toggled:not(.sidebar-hovered) .sidebar-user-mini,
            .wrapper.toggled:not(.sidebar-hovered) .metismenu .menu-title,
            .wrapper.toggled:not(.sidebar-hovered) .metismenu .menu-arrow,
            .wrapper.toggled:not(.sidebar-hovered) .metismenu .menu-label,
            .wrapper.toggled:not(.sidebar-hovered) .metismenu ul {
                display: none !important;
            }

            .wrapper.toggled:not(.sidebar-hovered) .metismenu a {
                justify-content: center;
                padding: 10px 8px;
            }
        }

        .overlay {
            display: none;
        }

        @media screen and (max-width: 1024px) {

            .topbar,
            .page-footer {
                left: 0 !important;
            }

            .page-wrapper {
                margin-left: 0 !important;
            }

            .mobile-toggle-menu {
                display: inline-flex;
            }

            .sidebar-wrapper {
                left: -270px;
            }

            .wrapper.toggled .sidebar-wrapper {
                left: 0;
            }

            .wrapper.toggled .overlay {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.55);
                z-index: 1025;
            }
        }

        @media print {

            .sidebar-wrapper,
            .topbar,
            .page-footer,
            .no-print {
                display: none !important;
            }

            .page-wrapper {
                margin: 0 !important;
                padding: 0 !important;
            }

            body {
                background: #fff !important;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    @php
        $user = auth()->user();
        $semesterLabel = session('semester_label', '');
        $sekolahAktif = \App\Models\Sekolah::find(session('sekolah_id')) ?? \App\Models\Sekolah::first();
        $sudahSinkron = $sekolahAktif && !empty($sekolahAktif->dapodik_sekolah_id);
        $sekolahNama = $sudahSinkron ? ($sekolahAktif->nama ?? '') : '';
        $isActive = function ($patterns) {
            foreach ((array) $patterns as $p) {
                if (request()->routeIs($p) || request()->is($p))
                    return true;
            }
            return false;
        };
        $navActive = fn($p) => $isActive($p) ? 'active' : '';
        $refOpen = $isActive(['sekolah.*', 'guru.*', 'siswa.*', 'rombel.*', 'mapel.*', 'pembelajaran.*', 'ekskul.*', 'kelompok-mapel.*', 'mapping-mapel.*', 'logottd.*', 'tanggal-rapor.*', 'foto-siswa.*']);
        $kokuOpen = $isActive(['tema-kokurikuler.*', 'kokurikuler.*', 'kelompok-kokurikuler.*']);
        $nilaiOpen = $isActive(['tujuan-pembelajaran.*', 'nilai.*']);
        $walasOpen = $isActive(['absensi.*', 'catatan-walas.*', 'kenaikan.*', 'nilai-ekskul.*']);
        $monOpen = $isActive(['status-penilaian.*', 'statistik-nilai.*']);
        $devOpen = $isActive(['perkembangan-nilai.*', 'grafik-nilai.*']);
        $cetakOpen = $isActive(['leger.*', 'pelengkap-rapor.*', 'cetak-rapor.*']);
        $roleLabel = match ($user->role) {
            'admin' => 'Admin',
            'walas' => 'Wali Kelas',
            'guru' => 'Guru',
            'siswa' => 'Siswa',
            default => ucfirst($user->role),
        };
    @endphp

    <div class="wrapper" id="appWrapper">
        <!-- Sidebar -->
        <aside class="sidebar-wrapper" id="sidebarWrapper">
            <div class="sidebar-header">
                <div class="logo-icon"><i class="bx bxs-book-reader"></i></div>
                <h4 class="logo-text">e-Rapor SD</h4>
                <div class="toggle-icon ms-auto" id="sidebarToggleBtn" title="Ciutkan / Lebarkan Menu">
                    <i class="bx bx-arrow-to-left"></i>
                </div>
            </div>

            <div class="sidebar-scroll" id="sidebarScroll">

                <ul class="metismenu" id="menu">
                    <li class="{{ $isActive('dashboard') ? 'mm-active' : '' }}">
                        <a href="{{ route('dashboard') }}" class="{{ $navActive('dashboard') }}">
                            <div class="parent-icon"><i class="bx bxs-dashboard"></i></div>
                            <div class="menu-title">Dashboard</div>
                        </a>
                    </li>
                    <li class="{{ $isActive('profile*') ? 'mm-active' : '' }}">
                        <a href="{{ route('profile') }}" class="{{ $navActive('profile*') }}">
                            <div class="parent-icon"><i class="bx bx-id-card"></i></div>
                            <div class="menu-title">Profile</div>
                        </a>
                    </li>
                    <li class="{{ $isActive('koneksi.*') ? 'mm-active' : '' }}">
                        <a href="{{ route('koneksi.index') }}" class="{{ $navActive('koneksi.*') }}">
                            <div class="parent-icon"><i class="bx bxs-cog"></i></div>
                            <div class="menu-title">Web Service Dapodik</div>
                        </a>
                    </li>
                    <li class="{{ $isActive('ambildapo.*') ? 'mm-active' : '' }}">
                        <a href="{{ route('ambildapo.index') }}" class="{{ $navActive('ambildapo.*') }}">
                            <div class="parent-icon"><i class="bx bxs-data"></i></div>
                            <div class="menu-title">Ambil Data Dapodik</div>
                        </a>
                    </li>

                    @if($sudahSinkron)
                        <li class="{{ $isActive('pengguna.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('pengguna.index') }}" class="{{ $navActive('pengguna.*') }}">
                                <div class="parent-icon"><i class="bx bxs-user-account"></i></div>
                                <div class="menu-title">Data Pengguna</div>
                            </a>
                        </li>

                        <li class="{{ $refOpen ? 'mm-active' : '' }}">
                            <a href="javascript:;" class="has-arrow" data-bs-toggle="collapse" data-bs-target="#menuRef"
                                aria-expanded="{{ $refOpen ? 'true' : 'false' }}">
                                <div class="parent-icon"><i class="bx bx-laptop"></i></div>
                                <div class="menu-title">Data Referensi</div>
                                <i class="bx bx-chevron-left menu-arrow"></i>
                            </a>
                            <ul class="collapse {{ $refOpen ? 'show' : '' }}" id="menuRef">
                                <li><a class="{{ $navActive('sekolah.*') }}" href="{{ route('sekolah.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Data Sekolah</a></li>
                                <li><a class="{{ $navActive('guru.*') }}" href="{{ route('guru.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Data Guru</a></li>
                                <li><a class="{{ $navActive('siswa.*') }}" href="{{ route('siswa.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Data Siswa</a></li>
                                <li><a class="{{ $navActive('rombel.*') }}" href="{{ route('rombel.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Data Kelas</a></li>
                                <li><a class="{{ $navActive('mapel.*') }}" href="{{ route('mapel.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Data Mata Pelajaran</a></li>
                                <li><a class="{{ $navActive('pembelajaran.*') }}"
                                        href="{{ route('pembelajaran.index') }}"><i class="bx bx-right-arrow-alt"></i>Data
                                        Pembelajaran</a></li>
                                <li><a class="{{ $navActive('ekskul.*') }}" href="{{ route('ekskul.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Data Ekstrakurikuler</a></li>
                                <li><a class="{{ $navActive('kelompok-mapel.*') }}"
                                        href="{{ route('kelompok-mapel.index') }}"><i class="bx bx-right-arrow-alt"></i>Data
                                        Kelompok Mapel</a></li>
                                <li><a class="{{ $navActive('mapping-mapel.*') }}"
                                        href="{{ route('mapping-mapel.index') }}"><i class="bx bx-right-arrow-alt"></i>Data
                                        Mapping Rapor</a></li>
                                <li><a class="{{ $navActive('logottd.*') }}" href="{{ route('logottd.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Data Logo dan TTD</a></li>
                                <li><a class="{{ $navActive('tanggal-rapor.*') }}"
                                        href="{{ route('tanggal-rapor.index') }}"><i class="bx bx-right-arrow-alt"></i>Data
                                        Tanggal Rapor</a></li>
                                <li><a class="{{ $navActive('foto-siswa.*') }}" href="{{ route('foto-siswa.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Foto Siswa</a></li>
                            </ul>
                        </li>

                        <li class="{{ $kokuOpen ? 'mm-active' : '' }}">
                            <a href="javascript:;" class="has-arrow" data-bs-toggle="collapse" data-bs-target="#menuKoku"
                                aria-expanded="{{ $kokuOpen ? 'true' : 'false' }}">
                                <div class="parent-icon"><i class="bx bx-book"></i></div>
                                <div class="menu-title">Data Kokurikuler</div>
                                <i class="bx bx-chevron-left menu-arrow"></i>
                            </a>
                            <ul class="collapse {{ $kokuOpen ? 'show' : '' }}" id="menuKoku">
                                <li><a class="{{ $navActive('tema-kokurikuler.*') }}"
                                        href="{{ route('tema-kokurikuler.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Daftar Tema</a></li>
                                <li><a class="{{ $navActive('kokurikuler.*') }}" href="{{ route('kokurikuler.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Kegiatan Kokurikuler</a></li>
                                <li><a class="{{ $navActive('kelompok-kokurikuler.*') }}"
                                        href="{{ route('kelompok-kokurikuler.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Kelompok Kokurikuler</a></li>
                            </ul>
                        </li>

                        <li class="{{ $nilaiOpen ? 'mm-active' : '' }}">
                            <a href="javascript:;" class="has-arrow" data-bs-toggle="collapse" data-bs-target="#menuNilai"
                                aria-expanded="{{ $nilaiOpen ? 'true' : 'false' }}">
                                <div class="parent-icon"><i class="bx bx-edit"></i></div>
                                <div class="menu-title">Penilaian</div>
                                <i class="bx bx-chevron-left menu-arrow"></i>
                            </a>
                            <ul class="collapse {{ $nilaiOpen ? 'show' : '' }}" id="menuNilai">
                                <li><a class="{{ $navActive('tujuan-pembelajaran.*') }}"
                                        href="{{ route('tujuan-pembelajaran.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Tujuan Pembelajaran</a></li>
                                <li><a class="{{ $navActive('nilai.*') }}" href="{{ route('nilai.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Input Nilai</a></li>
                            </ul>
                        </li>

                        <li class="{{ $walasOpen ? 'mm-active' : '' }}">
                            <a href="javascript:;" class="has-arrow" data-bs-toggle="collapse" data-bs-target="#menuWalas"
                                aria-expanded="{{ $walasOpen ? 'true' : 'false' }}">
                                <div class="parent-icon"><i class="bx bx-user-check"></i></div>
                                <div class="menu-title">Wali Kelas</div>
                                <i class="bx bx-chevron-left menu-arrow"></i>
                            </a>
                            <ul class="collapse {{ $walasOpen ? 'show' : '' }}" id="menuWalas">
                                <li><a class="{{ $navActive('absensi.*') }}" href="{{ route('absensi.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Absensi</a></li>
                                <li><a class="{{ $navActive('catatan-walas.*') }}"
                                        href="{{ route('catatan-walas.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Catatan Wali Kelas</a></li>
                                <li><a class="{{ $navActive('kenaikan.*') }}" href="{{ route('kenaikan.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Kenaikan Kelas</a></li>
                                <li><a class="{{ $navActive('nilai-ekskul.*') }}"
                                        href="{{ route('nilai-ekskul.index') }}"><i class="bx bx-right-arrow-alt"></i>Nilai
                                        Ekstrakurikuler</a></li>
                            </ul>
                        </li>

                        <li class="{{ $monOpen ? 'mm-active' : '' }}">
                            <a href="javascript:;" class="has-arrow" data-bs-toggle="collapse" data-bs-target="#menuMon"
                                aria-expanded="{{ $monOpen ? 'true' : 'false' }}">
                                <div class="parent-icon"><i class="bx bxs-graduation"></i></div>
                                <div class="menu-title">Status Penilaian</div>
                                <i class="bx bx-chevron-left menu-arrow"></i>
                            </a>
                            <ul class="collapse {{ $monOpen ? 'show' : '' }}" id="menuMon">
                                <li><a class="{{ $navActive('status-penilaian.*') }}"
                                        href="{{ route('status-penilaian.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Status Penilaian</a></li>
                                <li><a class="{{ $navActive('statistik-nilai.*') }}"
                                        href="{{ route('statistik-nilai.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Statistik Nilai Rapor</a></li>
                            </ul>
                        </li>

                        <li class="{{ $devOpen ? 'mm-active' : '' }}">
                            <a href="javascript:;" class="has-arrow" data-bs-toggle="collapse" data-bs-target="#menuDev"
                                aria-expanded="{{ $devOpen ? 'true' : 'false' }}">
                                <div class="parent-icon"><i class="bx bx-trending-up"></i></div>
                                <div class="menu-title">Perkembangan Nilai</div>
                                <i class="bx bx-chevron-left menu-arrow"></i>
                            </a>
                            <ul class="collapse {{ $devOpen ? 'show' : '' }}" id="menuDev">
                                <li><a class="{{ $navActive('perkembangan-nilai.*') }}"
                                        href="{{ route('perkembangan-nilai.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Perkembangan Nilai</a></li>
                                <li><a class="{{ $navActive('grafik-nilai.*') }}"
                                        href="{{ route('grafik-nilai.index') }}"><i class="bx bx-right-arrow-alt"></i>Grafik
                                        Nilai Rapor</a></li>
                            </ul>
                        </li>

                        <li class="{{ $cetakOpen ? 'mm-active' : '' }}">
                            <a href="javascript:;" class="has-arrow" data-bs-toggle="collapse" data-bs-target="#menuCetak"
                                aria-expanded="{{ $cetakOpen ? 'true' : 'false' }}">
                                <div class="parent-icon"><i class="bx bx-printer"></i></div>
                                <div class="menu-title">Cetak Nilai</div>
                                <i class="bx bx-chevron-left menu-arrow"></i>
                            </a>
                            <ul class="collapse {{ $cetakOpen ? 'show' : '' }}" id="menuCetak">
                                <li><a class="{{ $navActive('leger.*') }}" href="{{ route('leger.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Leger Rapor</a></li>
                                <li><a class="{{ $navActive('pelengkap-rapor.*') }}"
                                        href="{{ route('pelengkap-rapor.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Pelengkap Rapor</a></li>
                                <li><a class="{{ $navActive('cetak-rapor.*') }}" href="{{ route('cetak-rapor.index') }}"><i
                                            class="bx bx-right-arrow-alt"></i>Nilai Rapor</a></li>
                            </ul>
                        </li>

                        <li class="{{ $isActive('kirim-dapodik.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('kirim-dapodik.index') }}" class="{{ $navActive('kirim-dapodik.*') }}">
                                <div class="parent-icon"><i class="bx bx-upload"></i></div>
                                <div class="menu-title">Kirim Nilai Ke Dapodik</div>
                            </a>
                        </li>

                        <li class="{{ $isActive('backup-restore.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('backup-restore.index') }}" class="{{ $navActive('backup-restore.*') }}">
                                <div class="parent-icon"><i class="bx bxs-data"></i></div>
                                <div class="menu-title">Backup & Restore</div>
                            </a>
                        </li>
                    @endif

                    <li class="menu-label">KELUAR</li>
                    <li>
                        <a href="#"
                            onclick="event.preventDefault(); document.getElementById('logoutFormSidebar').submit();">
                            <div class="parent-icon"><i class="bx bx-log-out"></i></div>
                            <div class="menu-title">Keluar</div>
                        </a>
                        <form id="logoutFormSidebar" method="POST" action="{{ route('logout') }}" class="d-none">@csrf
                        </form>
                    </li>
                </ul>
            </div>
        </aside>

        <!-- Mobile Overlay -->
        <div class="overlay" id="sidebarOverlay"></div>

        <!-- Topbar -->
        <header>
            <div class="topbar d-flex align-items-center">
                <nav class="navbar navbar-expand">
                    <div class="mobile-toggle-menu" id="mobileToggleBtn"><i class="bx bx-menu"></i></div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="topbar-title">
                            Aplikasi e-Rapor
                            @if($semesterLabel)| {{ $semesterLabel }}@endif
                            @if($sekolahNama)
                                <span class="fw-normal fs-6 opacity-75 d-none d-md-inline">&mdash; {{ $sekolahNama }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="user-box dropdown">
                        <a class="d-flex align-items-center nav-link dropdown-toggle dropdown-toggle-nocaret" href="#"
                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="user-avatar-circle">
                                @if(!empty($user->foto))
                                    <img src="{{ asset('storage/' . $user->foto) }}" alt="Avatar"
                                        style="width:100%;height:100%;object-fit:cover;">
                                @else
                                    {{ strtoupper(mb_substr($user->name ?? 'A', 0, 1)) }}
                                @endif
                            </div>
                            <div class="user-info ps-2 d-none d-sm-block">
                                <div class="user-name mb-0">{{ $user->name }}</div>
                                <div class="designation mb-0">{{ $roleLabel }}</div>
                            </div>
                            <i class="bx bx-chevron-down ms-2 text-white-50 d-none d-sm-inline"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li><a class="dropdown-item" href="{{ route('profile') }}"><i
                                        class="bx bx-user me-2"></i>Profil</a></li>
                            <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="offcanvas"
                                    data-bs-target="#themeSwitcherDrawer"><i class="bx bx-palette me-2"></i>Ubah
                                    Tampilan</a></li>
                            <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal"
                                    data-bs-target="#infoAplikasiModal"><i class="bx bx-info-circle me-2"></i>Info
                                    Aplikasi</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item text-danger" href="#"
                                    onclick="event.preventDefault(); document.getElementById('logoutFormSidebar').submit();">
                                    <i class="bx bx-log-out-circle me-2"></i>Keluar
                                </a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </header>

        <!-- Main Content -->
        <div class="page-wrapper">
            <div class="page-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
                        <i class="bx bx-check-circle me-1"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
                        <ul class="mb-0 ps-3">@foreach($errors->all() as $e)
                        <li>{{ $e }}</li>@endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @yield('content')
            </div>
        </div>

        <!-- Footer -->
        <footer class="page-footer">
            Aplikasi e-Rapor SD | <strong>Versi 2025.1</strong> | Direktorat Sekolah Dasar | Ditjen PAUD Dikdasmen |
            Kemendikdasmen
        </footer>
    </div>

    <!-- Theme Switcher Drawer (Ubah Tampilan) -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="themeSwitcherDrawer" aria-labelledby="themeSwitcherLabel"
        style="width:280px;">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold" id="themeSwitcherLabel">UBAH TAMPILAN</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <h6 class="mb-3">Gaya Tampilan</h6>
            <div class="form-check mb-2">
                <input class="form-check-input theme-radio" type="radio" name="appTheme" id="themeDefault"
                    value="sd-theme" checked>
                <label class="form-check-label" for="themeDefault">Default (e-Rapor SD)</label>
            </div>
            <div class="form-check mb-2">
                <input class="form-check-input theme-radio" type="radio" name="appTheme" id="themeLight"
                    value="light-theme">
                <label class="form-check-label" for="themeLight">Terang</label>
            </div>
            <div class="form-check mb-2">
                <input class="form-check-input theme-radio" type="radio" name="appTheme" id="themeSemi"
                    value="semi-dark">
                <label class="form-check-label" for="themeSemi">Semi</label>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input theme-radio" type="radio" name="appTheme" id="themeDark"
                    value="dark-theme">
                <label class="form-check-label" for="themeDark">Gelap</label>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary w-100" id="resetThemeBtn">Reset ke
                Default</button>
        </div>
    </div>

    <!-- Info Aplikasi Modal -->
    <div class="modal fade" id="infoAplikasiModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header card-header-sd">
                    <h5 class="modal-title mb-0"><i class="bx bx-info-circle me-2"></i>Info Aplikasi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="fw-bold fs-5 mb-1">Aplikasi e-Rapor SD</div>
                    <div class="text-muted mb-3">Versi 2025.1 (Laravel)</div>
                    <table class="table table-sm table-bordered mb-0">
                        <tr>
                            <th width="140">Jenjang</th>
                            <td>Sekolah Dasar (SD)</td>
                        </tr>
                        <tr>
                            <th>Direktorat</th>
                            <td>Direktorat Sekolah Dasar &bull; Ditjen PAUD Dikdasmen &bull; Kemendikdasmen</td>
                        </tr>
                        <tr>
                            <th>Semester Aktif</th>
                            <td>{{ $semesterLabel ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Sekolah</th>
                            <td>{{ $sekolahNama ?: '-' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const wrapper = document.getElementById('appWrapper');
            const sidebar = document.getElementById('sidebarWrapper');
            const sidebarScroll = document.getElementById('sidebarScroll');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const mobileBtn = document.getElementById('mobileToggleBtn');
            const overlay = document.getElementById('sidebarOverlay');

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    wrapper.classList.toggle('toggled');
                    const icon = toggleBtn.querySelector('i');
                    if (icon) {
                        icon.className = wrapper.classList.contains('toggled') ? 'bx bx-arrow-to-right' : 'bx bx-arrow-to-left';
                    }
                });
            }
            if (mobileBtn) {
                mobileBtn.addEventListener('click', function () {
                    wrapper.classList.toggle('toggled');
                });
            }
            if (overlay) {
                overlay.addEventListener('click', function () {
                    wrapper.classList.remove('toggled');
                });
            }
            if (sidebar) {
                sidebar.addEventListener('mouseenter', function () {
                    if (wrapper.classList.contains('toggled')) wrapper.classList.add('sidebar-hovered');
                });
                sidebar.addEventListener('mouseleave', function () {
                    wrapper.classList.remove('sidebar-hovered');
                });
            }

            // Keep active menu item visible and scroll smoothly when a dropdown opens
            if (sidebarScroll) {
                const activeItem = sidebarScroll.querySelector('a.active');
                if (activeItem) {
                    setTimeout(() => activeItem.scrollIntoView({ block: 'nearest' }), 60);
                }
                sidebarScroll.querySelectorAll('.collapse').forEach(function (el) {
                    el.addEventListener('shown.bs.collapse', function () {
                        const parentLi = el.closest('li');
                        if (parentLi) {
                            const rect = parentLi.getBoundingClientRect();
                            const sRect = sidebarScroll.getBoundingClientRect();
                            if (rect.bottom > sRect.bottom) {
                                sidebarScroll.scrollBy({ top: Math.min(rect.bottom - sRect.bottom + 16, 260), behavior: 'smooth' });
                            }
                        }
                    });
                });
            }

            // Theme switcher persistence
            const html = document.documentElement;
            const savedTheme = localStorage.getItem('erapor_theme') || 'sd-theme';
            function applyTheme(theme) {
                html.classList.remove('sd-theme', 'light-theme', 'semi-dark', 'dark-theme');
                html.classList.add(theme);
                localStorage.setItem('erapor_theme', theme);
                document.querySelectorAll('.theme-radio').forEach(r => { r.checked = (r.value === theme); });
            }
            applyTheme(savedTheme);
            document.querySelectorAll('.theme-radio').forEach(r => {
                r.addEventListener('change', () => applyTheme(r.value));
            });
            const resetBtn = document.getElementById('resetThemeBtn');
            if (resetBtn) resetBtn.addEventListener('click', () => applyTheme('sd-theme'));

            // Lightweight DataTables-style Search, Show Rows, Pagination & CSV Export for .erapor-dt tables
            document.querySelectorAll('table.erapor-dt').forEach(function (table) {
                const tbody = table.querySelector('tbody');
                if (!tbody) return;
                const allRows = Array.from(tbody.querySelectorAll('tr')).filter(tr => !tr.querySelector('td[colspan]'));
                if (allRows.length === 0) return;

                let pageSize = parseInt(table.dataset.pageSize || '15', 10);
                let currentPage = 1;
                let query = '';

                const toolbar = document.createElement('div');
                toolbar.className = 'erapor-dt-toolbar no-print';
                toolbar.innerHTML = `
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button type="button" class="btn btn-sm btn-outline-secondary dt-copy">Copy</button>
                <button type="button" class="btn btn-sm btn-outline-success dt-csv">Excel/CSV</button>
                <button type="button" class="btn btn-sm btn-outline-dark dt-print">Print</button>
                <select class="form-select form-select-sm dt-len" style="width:auto;">
                    <option value="15" ${pageSize === 15 ? 'selected' : ''}>Show 15 rows</option>
                    <option value="25" ${pageSize === 25 ? 'selected' : ''}>Show 25 rows</option>
                    <option value="50" ${pageSize === 50 ? 'selected' : ''}>Show 50 rows</option>
                    <option value="100" ${pageSize === 100 ? 'selected' : ''}>Show 100 rows</option>
                    <option value="-1">Show all</option>
                </select>
            </div>
            <div class="d-flex align-items-center gap-2">
                <label class="small mb-0">Search:</label>
                <input type="search" class="form-control form-control-sm dt-search" placeholder="Cari data..." style="width:200px;">
            </div>
        `;

                const footer = document.createElement('div');
                footer.className = 'erapor-dt-footer no-print';
                footer.innerHTML = `<div class="text-muted dt-info"></div><nav><ul class="pagination pagination-sm mb-0 dt-pager"></ul></nav>`;

                const container = table.closest('.table-responsive') || table.parentElement;
                container.parentElement.insertBefore(toolbar, container);
                container.parentElement.insertBefore(footer, container.nextSibling);

                const lenSelect = toolbar.querySelector('.dt-len');
                const searchInput = toolbar.querySelector('.dt-search');
                const infoEl = footer.querySelector('.dt-info');
                const pagerEl = footer.querySelector('.dt-pager');

                function filteredRows() {
                    if (!query) return allRows;
                    const q = query.toLowerCase();
                    return allRows.filter(tr => tr.textContent.toLowerCase().includes(q));
                }

                function render() {
                    const rows = filteredRows();
                    const total = rows.length;
                    const size = pageSize === -1 ? Math.max(total, 1) : pageSize;
                    const totalPages = Math.max(1, Math.ceil(total / size));
                    if (currentPage > totalPages) currentPage = totalPages;
                    const start = (currentPage - 1) * size;
                    const end = start + size;

                    allRows.forEach(tr => tr.style.display = 'none');
                    rows.slice(start, end).forEach(tr => tr.style.display = '');

                    const showFrom = total === 0 ? 0 : start + 1;
                    const showTo = Math.min(end, total);
                    infoEl.textContent = `Showing ${showFrom} to ${showTo} of ${total} entries`;

                    pagerEl.innerHTML = '';
                    const mkBtn = (label, page, disabled, active) => {
                        const li = document.createElement('li');
                        li.className = 'page-item' + (disabled ? ' disabled' : '') + (active ? ' active' : '');
                        const a = document.createElement('a');
                        a.className = 'page-link';
                        a.href = '#';
                        a.textContent = label;
                        a.addEventListener('click', e => {
                            e.preventDefault();
                            if (!disabled && page !== currentPage) { currentPage = page; render(); }
                        });
                        li.appendChild(a);
                        return li;
                    };
                    pagerEl.appendChild(mkBtn('Prev', currentPage - 1, currentPage <= 1, false));
                    const maxButtons = 5;
                    let pStart = Math.max(1, currentPage - 2);
                    let pEnd = Math.min(totalPages, pStart + maxButtons - 1);
                    pStart = Math.max(1, pEnd - maxButtons + 1);
                    for (let p = pStart; p <= pEnd; p++) {
                        pagerEl.appendChild(mkBtn(String(p), p, false, p === currentPage));
                    }
                    pagerEl.appendChild(mkBtn('Next', currentPage + 1, currentPage >= totalPages, false));
                }

                lenSelect.addEventListener('change', () => { pageSize = parseInt(lenSelect.value, 10); currentPage = 1; render(); });
                searchInput.addEventListener('input', () => { query = searchInput.value.trim(); currentPage = 1; render(); });

                function tableToArray() {
                    const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.innerText.trim());
                    const rows = filteredRows().map(tr => Array.from(tr.children).map(td => td.innerText.replace(/\s+/g, ' ').trim()));
                    return [headers, ...rows];
                }

                toolbar.querySelector('.dt-copy').addEventListener('click', () => {
                    const txt = tableToArray().map(r => r.join('\t')).join('\n');
                    navigator.clipboard?.writeText(txt);
                });
                toolbar.querySelector('.dt-csv').addEventListener('click', () => {
                    const csv = tableToArray().map(r => r.map(c => '"' + c.replace(/"/g, '""') + '"').join(',')).join('\n');
                    const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
                    const a = document.createElement('a');
                    a.href = URL.createObjectURL(blob);
                    a.download = (document.title.split('-')[0].trim() || 'export') + '.csv';
                    a.click();
                });
                toolbar.querySelector('.dt-print').addEventListener('click', () => window.print());

                render();
            });
        })();
    </script>
    @stack('scripts')
</body>

</html>