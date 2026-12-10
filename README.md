# e-Rapor Clone

Clone aplikasi **e-Rapor SD** (referensi: [ditsd.kemendikdasmen.go.id](https://ditsd.kemendikdasmen.go.id)) untuk pengelolaan nilai dan cetak rapor, terintegrasi dengan Web Service Dapodik.

Dibangun dengan **Laravel 12 / PHP 8.2**, **Blade + Bootstrap 5**, dan database **SQLite** (default) atau **PostgreSQL**.

## Dokumentasi

Dokumen acuan kerja ada di [`docs/`](docs/README.md):

- [Arsitektur](docs/01-arsitektur.md)
- [Model Data & ERD](docs/02-model-data.md)
- [Aturan Bisnis](docs/03-aturan-bisnis.md)
- [Konvensi Kode](docs/04-konvensi-kode.md)
- [Roadmap & Checklist](docs/05-roadmap.md)
- [Panduan Kolaborasi](docs/06-kolaborasi.md)
- [Catatan Verifikasi Lapangan](docs/07-catatan-verifikasi.md)

## Quick start

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Force database\database.sqlite | Out-Null
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Akun awal: **`administrator` / `administrator`**.

Setelah login, aplikasi sengaja kosong sampai data Dapodik diambil melalui menu **Web Service Dapodik → Ambil Data Dapodik**.

## Alur singkat

```
Login -> Koneksi Dapodik -> Ambil Data -> Referensi & Mapping
      -> TP & Input Nilai -> Wali Kelas -> Monitoring
      -> Cetak Rapor/Leger -> Kirim Nilai ke Dapodik -> Backup
```

## Kontribusi

Lihat [docs/06-kolaborasi.md](docs/06-kolaborasi.md). Jangan push langsung ke `main`; gunakan branch fitur dan Pull Request.
