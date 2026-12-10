# Dokumentasi Teknis e-Rapor Clone

Dokumen ini adalah **acuan kerja bersama** untuk pengembangan `erapor-clone`. Isinya merangkum kondisi kode saat ini (bukan cita-cita), aturan bisnis yang sudah tertanam di aplikasi, konvensi kode, backlog prioritas, dan cara berkolaborasi.

> Status dokumen: **living document**. Setiap perubahan arsitektur, skema database, atau aturan bisnis wajib disertai pembaruan dokumen di folder ini pada Pull Request yang sama.

## Daftar dokumen

| Dokumen | Isi | Kapan dibaca |
|---|---|---|
| [01-arsitektur.md](01-arsitektur.md) | Stack, struktur folder, layer, alur request, peta modul, state session, setup lokal | Onboarding & sebelum menambah fitur |
| [02-model-data.md](02-model-data.md) | ERD, kamus tabel, relasi, kolom ID Dapodik, constraint | Sebelum mengubah skema/relasi |
| [03-aturan-bisnis.md](03-aturan-bisnis.md) | Alur sinkron Dapodik, aturan mapel/sub, fase, nilai, cetak, kirim Dapodik | Sebelum mengubah logika domain |
| [04-konvensi-kode.md](04-konvensi-kode.md) | Pola controller, validasi, Blade, JS, upload, migrasi, commit | Setiap kali menulis kode |
| [05-roadmap.md](05-roadmap.md) | Daftar masalah, backlog P0/P1/P2, acceptance criteria, Definition of Done | Saat memilih pekerjaan / review |
| [06-kolaborasi.md](06-kolaborasi.md) | Setup environment, branching, PR, pembagian area, keamanan data | Sebelum mulai berkontribusi |
| [07-catatan-verifikasi.md](07-catatan-verifikasi.md) | Hasil uji nyata dengan data Dapodik asli, temuan lapangan, status tindak lanjut | Setelah sinkronisasi / sebelum uji end-to-end |

## Ringkasan proyek

- **Tujuan**: clone aplikasi e-Rapor SD (Dapodik) untuk pengelolaan nilai dan cetak rapor.
- **Stack**: Laravel 12 / PHP 8.2, Blade + Bootstrap 5 (CDN), SQLite (default) atau PostgreSQL.
- **Integrasi**: Web Service Dapodik via `app/Services/DapodikService.php`.
- **Status repo**: semua commit awal oleh Yudhistira Muslim; branch aktif `main`; belum ada test otomatis.

## Quick start

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
# Pastikan file database SQLite ada (composer setup tidak membuatnya)
New-Item -ItemType File -Force database\database.sqlite | Out-Null
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Akun awal: **`administrator` / `administrator`**.

Build front-end (`npm install && npm run build`) **opsional** untuk menjalankan aplikasi, karena UI utama memakai CDN dan aset di `public/assets`.

## Aturan kontribusi singkat

1. Jangan push langsung ke `main`; gunakan branch fitur dan Pull Request.
2. Satu PR = satu tujuan; sertakan screenshot untuk perubahan UI.
3. Setiap perubahan skema wajib menyertakan migrasi baru (jangan edit migrasi lama yang sudah pernah dijalankan).
4. Jangan commit `.env`, database SQLite, file upload, atau kredensial Dapodik.
5. Perbarui dokumen ini bila perilaku/desain berubah.

Detail lengkap ada di [06-kolaborasi.md](06-kolaborasi.md).
