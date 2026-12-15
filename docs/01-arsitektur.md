# 01 — Arsitektur Aplikasi

## 1. Fakta kunci

- Framework: **Laravel 12** (`composer.json`), PHP `^8.2`.
- Database default: **SQLite**; jalur PostgreSQL tersedia untuk backup/restore.
- UI: **Blade** + **Bootstrap 5.3 CDN**, ikon Bootstrap Icons & Boxicons.
- Aset lokal: `public/assets/css/erapor.css`, `public/assets/js/erapor.js`, `login.css`, `login.js`.
- Vite + Tailwind 4 terpasang, tetapi **belum dipakai** oleh halaman utama.
- Integrasi eksternal: **Web Service Dapodik** (`app/Services/DapodikService.php`).
- Tidak ada Docker, tidak ada CI, tidak ada test otomatis (folder `tests/` di-ignore).

## 2. Stack dan dependensi

| Lapisan | Komponen | Catatan |
|---|---|---|
| Runtime | PHP 8.2, Laravel 12 | `laravel/framework ^12.0` |
| Database | SQLite / PostgreSQL | `DB_CONNECTION` di `.env` |
| Session | Driver `database` | Butuh tabel `sessions` |
| Queue | Driver `database` | Hampir tidak dipakai |
| Auth | Session guard bawaan | Login via `username` |
| View | Blade | `resources/views` |
| CSS/JS | Bootstrap 5.3 CDN + `public/assets` | Tidak lewat bundler |
| Build | Vite 7 + Tailwind 4 | Opsional |
| HTTP client | Laravel `Http` | Timeout 30 detik ke Dapodik |
| Backup | `pg_dump` / `psql` atau copy file SQLite | Butuh binary PostgreSQL jika mode pgsql |

## 3. Struktur folder

```
app/
  Http/
    Controllers/        37 file controller (1 per menu utama + base Controller)
    Middleware/         EnsureDapodikSynced.php
  Models/               27 model Eloquent (termasuk 5 stub P5/kokurikuler)
  Services/             DapodikService.php (satu-satunya service)
  Providers/            AppServiceProvider.php (masih kosong)
bootstrap/app.php       Konfigurasi middleware/routing Laravel 12 (masih default)
config/erapor.php       Branding aplikasi (judul, versi, footer, medsos)
database/
  migrations/           36 migrasi
  seeders/              DatabaseSeeder (admin + sekolah kosong)
  database.sqlite       (tidak di-commit)
public/
  assets/css|js/        Aset UI utama
  index.php             Front controller standar Laravel
resources/
  views/                40 file Blade
  css/app.css           Tailwind (belum dipakai)
  js/app.js|bootstrap.js
routes/web.php          Seluruh rute web (±110 definisi rute)
storage/                Upload file (disk `public`)
```

## 4. Diagram konteks

```mermaid
flowchart LR
    U[Admin / Guru / Wali Kelas / Siswa] -->|HTTP| R[routes/web.php]
    R --> A[auth middleware]
    A --> S{EnsureDapodikSynced}
    S -->|belum sinkron| AD[Halaman Ambil Data Dapodik]
    S -->|sudah sinkron| C[Controller]
    C --> M[Model Eloquent]
    M --> DB[(SQLite / PostgreSQL)]
    C --> V[Blade View]
    C --> DS[DapodikService]
    DS <-->|HTTP + Bearer token| DW[Web Service Dapodik lokal]
    C --> FS[(storage/app/public)]
```

## 5. Layer dan tanggung jawab

| Layer | Tanggung jawab | Contoh |
|---|---|---|
| Route | Daftar endpoint dan nama rute | `routes/web.php` |
| Middleware | Guard login dan guard data Dapodik | `auth`, `EnsureDapodikSynced` |
| Controller | Orkestrasi request, validasi, query, redirect | `NilaiController`, `AmbilDapodikController` |
| Model | Relasi & cast Eloquent | `Pembelajaran`, `Nilai` |
| Service | Integrasi eksternal | `DapodikService` |
| View | Presentasi Blade | `resources/views/**` |
| JS publik | Interaksi UI generik | `public/assets/js/erapor.js` |

**Pola yang dipakai:** MVC klasik, controller berisi logika domain, tanpa FormRequest, Policy, Repository, atau Action class. Satu-satunya service adalah `DapodikService`.

## 6. Alur request normal

1. Request masuk ke `public/index.php` → `bootstrap/app.php`.
2. Middleware `auth` memastikan user login.
3. `EnsureDapodikSynced` memeriksa `sekolahs.dapodik_sekolah_id`. Jika kosong, redirect ke `ambildapo.index`.
4. Controller mengambil `sekolah_id` dan `semester` dari **session**, lalu query model.
5. Controller mengembalikan `view(...)` yang `@extends('layouts.app')`.
6. Flash message (`success` / `errors`) ditampilkan layout.

## 7. Autentikasi dan otorisasi

### Yang sudah ada
- Tabel `users` punya `username`, `role` (`admin|guru|walas|siswa`), `is_aktif`.
- `User::isAdmin()` dan `User::isGuru()` tersedia.
- Login memakai `username` + `password`, menolak akun `is_aktif = false`.
- Saat login, `semester`, `semester_label`, dan `sekolah_id` disimpan ke session.
- Generate akun guru/siswa: password awal = username (NIP/NISN).

### Yang belum ada (penting)
- **Tidak ada middleware/policy role.** Semua user yang login bisa membuka rute admin.
- Menu sidebar tidak menyembunyikan menu berdasarkan role (hanya berdasarkan status sinkron).
- `User::isAdmin()`/`isGuru()` belum dipakai di controller mana pun.
- Login tidak memvalidasi bahwa `sekolah_id` yang dipilih benar-benar milik user.

## 8. State aplikasi (session)

| Key | Diisi di | Dipakai untuk |
|---|---|---|
| `semester` | `AuthController@login` | Filter periode di hampir semua modul |
| `semester_label` | `AuthController@login` | Judul topbar & cetak |
| `sekolah_id` | `AuthController@login` | Pemilihan sekolah aktif |
| `input_nilai_buka` | `DashboardController@toggleInput` | Hanya tampilan status (belum mengunci input) |
| `backup_done` | `BackupRestoreController` | Checklist dashboard |

Konsekuensi: periode aktif dan sekolah aktif **hilang saat session berakhir**, dan satu instalasi praktis melayani satu sekolah/periode pada satu waktu.

## 9. Peta modul

| Area | Rute utama | Controller | View | Status |
|---|---|---|---|---|
| Dashboard | `/dashboard` | `DashboardController` | `dashboard.index` | Berfungsi |
| Auth & profil | `/login`, `/profile` | `AuthController` | `auth.*` | Berfungsi |
| Koneksi Dapodik | `/koneksi` | `KoneksiDapodikController` | `admin.koneksi` | Berfungsi |
| Ambil data Dapodik | `/ambildapo` | `AmbilDapodikController` | `admin.ambildapo` | Berfungsi (inti) |
| Pengguna | `/data-pengguna` | `DataPenggunaController` | `admin.pengguna` | Berfungsi |
| Data sekolah | `/data-sekolah` | `SekolahController` | `referensi.sekolah` | Hanya edit kepala sekolah |
| Data guru | `/data-guru` | `GuruController` | `referensi.guru` | Berfungsi |
| Data siswa | `/data-siswa` | `SiswaController` | `referensi.siswa` | Berfungsi |
| Data kelas/rombel | `/data-kelas` | `RombelController` | `referensi.rombel` | Berfungsi |
| Mata pelajaran | `/data-mapel` | `MataPelajaranController` | `referensi.mapel` | Berfungsi |
| Pembelajaran & sub | `/data-pembelajaran` | `PembelajaranController` | `referensi.pembelajaran` | Berfungsi |
| Ekstrakurikuler | `/data-ekskul` | `DataEkstrakurikulerController` | `referensi.ekskul` | Berfungsi |
| Kelompok mapel | `/data-kelompok-mapel` | `KelompokMapelController` | `referensi.kelompok_mapel` | Berfungsi |
| Mapping rapor | `/map-mapel` | `MappingMapelController` | `referensi.mapping_mapel` | Berfungsi |
| Logo & TTD | `/data-logottd` | `LogoTtdController` | `referensi.logottd` | Berfungsi |
| Tanggal rapor | `/tanggal-rapor` | `TanggalRaporController` | `referensi.tanggal_rapor` | Berfungsi |
| Foto siswa | `/foto-siswa` | `FotoSiswaController` | `referensi.foto_siswa` | Berfungsi |
| Tema kokurikuler | `/tema-kokurikuler` | `TemaKokurikulerController` | `kokurikuler.tema` | Berfungsi |
| Kegiatan kokurikuler | `/data-kokurikuler` | `KegiatanKokurikulerController` | `kokurikuler.kegiatan` | Berfungsi |
| Kelompok kokurikuler | `/kelompok-kokurikuler` | `KelompokKokurikulerController` | `kokurikuler.kelompok` | Berfungsi |
| Tujuan pembelajaran | `/tujuan-pembelajaran` | `TujuanPembelajaranController` | `penilaian.tujuan_pembelajaran` | Berfungsi + impor CSV |
| Input nilai | `/input-nilai` | `NilaiController` | `penilaian.*` | Berfungsi + impor CSV |
| Absensi | `/absensi` | `AbsensiController` | `walas.absensi` | Berfungsi |
| Catatan wali | `/catatan-walas` | `CatatanWalasController` | `walas.catatan` | Berfungsi |
| Kenaikan kelas | `/kenaikan` | `KenaikanController` | `walas.kenaikan` | Berfungsi |
| Nilai ekskul | `/nilai-ekskul` | `NilaiEkstrakurikulerController` | `walas.nilai_ekskul` | Berfungsi |
| Status penilaian | `/status-penilaian` | `StatusPenilaianController` | `monitoring.status_penilaian` | Berfungsi |
| Statistik nilai | `/statistik-nilai` | `StatistikNilaiController` | `monitoring.statistik_nilai` | Berfungsi |
| Perkembangan nilai | `/perkembangan-nilai` | `PerkembanganNilaiController` | `monitoring.perkembangan_nilai` | Berfungsi |
| Grafik nilai | `/grafik-nilai` | `GrafikNilaiController` | `monitoring.grafik_nilai` | Berfungsi |
| Leger | `/leger` | `LegerController` | `cetak.leger` | Berfungsi + CSV |
| Pelengkap rapor | `/pelengkap-rapor` | `PelengkapRaporController` | `cetak.pelengkap` | Sebagian (read-only) |
| Cetak rapor | `/cetak-rapor` | `CetakRaporController` | `cetak.rapor*` | Berfungsi |
| Kirim Dapodik | `/kirim-dapodik` | `KirimDapodikController` | `admin.kirim_dapodik` | Berfungsi |
| Backup & restore | `/backup-restore` | `BackupRestoreController` | `admin.backup_restore` | Berfungsi |
| P5 | — | — | — | **Belum ada** (model/tabel stub) |

> `DataKelasController.php` ada di folder controller tetapi kosong dan tidak dipakai rute. Rute kelas memakai `RombelController`.

## 10. Front-end

- Layout utama `resources/views/layouts/app.blade.php` memuat Bootstrap & ikon dari CDN, lalu CSS inline besar (tema maroon e-Rapor SD) dan `public/assets/js/erapor.js`.
- Tema (`sd-theme`, `light-theme`, `semi-dark`, `dark-theme`) disimpan di `localStorage` key `erapor_theme`.
- Tabel dengan kelas `erapor-dt` otomatis mendapat toolbar **Copy / CSV / Print**, pencarian, dan paginasi dari `erapor.js` (implementasi ringan pengganti DataTables).
- Halaman cetak (`cetak/rapor_print.blade.php`) memakai CSS `@page` dinamis (A4/F4, margin, posisi TTD) dan `@media print` di layout.
- Upload memakai disk `public` (`storage/app/public`) sehingga **wajib** `php artisan storage:link` di server baru.

## 11. Setup lokal & gotcha

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Force database\database.sqlite | Out-Null   # jika pakai SQLite
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Gotcha:
1. `composer setup` **tidak** membuat `database/database.sqlite`; jika file belum ada, migrasi gagal.
2. `.env.example` masih memakai `APP_NAME=Laravel` dan locale `en`; branding aplikasi diatur di `config/erapor.php`.
3. Login hanya menampilkan pilihan sekolah/semester jika data Dapodik sudah pernah diambil.
4. Tanpa data Dapodik, hampir semua menu tidak muncul dan rute akan redirect ke `ambildapo`.
5. `npm`/Vite tidak diperlukan untuk menjalankan UI saat ini.
6. Untuk mode PostgreSQL, `pg_dump`/`psql` harus tersedia; path kustom bisa lewat `PG_BIN_PATH`.

## 12. Keputusan arsitektur yang perlu dikonfirmasi

| Topik | Kondisi sekarang | Perlu keputusan |
|---|---|---|
| Database produksi | Default SQLite | SQLite vs PostgreSQL? |
| Multi-sekolah | Satu sekolah aktif via session | Perlu dukungan banyak sekolah/user? |
| Otorisasi | Belum ada | Role apa boleh akses apa? |
| Periode | Session string `20261` | Tabel periode/akademik tersendiri? |
| Aset front-end | CDN + public/assets + Vite | Konsolidasi ke Vite atau tetap? |
| Test | Tidak ada | Mulai test fitur untuk alur kritis? |
