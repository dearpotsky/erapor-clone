# 06 — Panduan Kolaborasi

Dokumen ini mengatur cara bekerja bersama di repositori `erapor-clone` agar perubahan tidak saling menimpa dan kualitas tetap terjaga.

## 1. Setup environment masing-masing

Lakukan sekali di awal:

```powershell
git clone <url-repo> erapor-clone
cd erapor-clone
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Force database\database.sqlite | Out-Null
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Tambahan:
- Gunakan **database lokal sendiri** (SQLite per developer) agar tidak saling mengunci.
- Jika memakai PostgreSQL, siapkan database terpisah per developer.
- Jangan pernah memakai kredensial Dapodik produksi untuk eksperimen.
- `npm install` hanya perlu jika menyentuh aset Vite (saat ini belum dipakai UI utama).

## 2. Model branching

> **Aturan tetap (dari Yudis, 10/12/2026):** jangan commit/push langsung ke `main`. **Satu fitur = satu branch sendiri** (`per fitur branch dewe-dewe`), lalu digabung lewat Pull Request.

Repo saat ini hanya punya `main`. Model yang disarankan:

```
main        -> kode stabil, hanya menerima merge dari develop/release
develop     -> integrasi harian
feature/*   -> fitur baru        contoh: feature/otorisasi-role
fix/*       -> perbaikan bug     contoh: fix/duplikat-nilai
docs/*      -> dokumentasi       contoh: docs/panduan-p5
chore/*     -> tooling/deps      contoh: chore/ci-test
```

Alur:
1. Buat branch dari `develop`.
2. Kerjakan perubahan kecil dan fokus.
3. Push branch, buka Pull Request ke `develop`.
4. Setelah review + CI lulus, merge.
5. `develop` di-merge ke `main` saat siap rilis.

Perintah awal:

```powershell
git checkout main
git pull origin main
git checkout -b develop
git push -u origin develop

# mulai fitur
git checkout develop
git pull origin develop
git checkout -b feature/otorisasi-role
```

> Jika tetap memakai `main` saja, minimal **jangan push langsung**; selalu lewat branch + PR.

## 3. Aturan Pull Request

- Satu PR = satu tujuan. Hindari PR "campur sambal".
- Ukuran ideal < 400 baris perubahan; pecah jika lebih.
- Sertakan:
  - ringkasan perubahan,
  - cara menguji,
  - screenshot sebelum/sesudah untuk perubahan UI,
  - catatan migrasi/config baru,
  - issue terkait (`Closes #...`).
- Wajib lulus `php artisan test` (setelah test tersedia) dan dicek minimal satu reviewer.
- Jangan merge PR yang mengubah migrasi lama.
- Jangan merge jika ada konflik yang belum diselesaikan.

Template PR tersedia di `.github/pull_request_template.md`.

## 4. Label issue yang disarankan

| Label | Arti |
|---|---|
| `p0` / `p1` / `p2` | Prioritas (lihat roadmap) |
| `area:dapodik` | Integrasi Web Service |
| `area:nilai` | TP, input nilai, perhitungan rapor |
| `area:referensi` | Sekolah, guru, siswa, rombel, mapel |
| `area:walas` | Absensi, catatan, kenaikan, ekskul |
| `area:cetak` | Leger, rapor, pelengkap |
| `area:ui` | Layout, tema, aset |
| `area:infra` | CI, migrasi, konfigurasi |
| `type:bug` / `type:feature` / `type:docs` / `type:refactor` | Jenis pekerjaan |
| `good-first-issue` | Cocok untuk mulai |

## 5. Pembagian area yang disarankan

| Area | Fokus | Catatan |
|---|---|---|
| Dapodik & sinkronisasi | `DapodikService`, `AmbilDapodikController`, `KirimDapodikController` | Paling sensitif; butuh data uji Dapodik |
| Penilaian & rapor | `NilaiController`, `TujuanPembelajaranController`, `CetakRaporController`, `LegerController` | Perubahan memengaruhi output cetak |
| Referensi & wali kelas | Controller referensi, `walas/*` | Relatif independen |
| UI & aset | `layouts/app.blade.php`, `public/assets`, view | Titik konflik tinggi |
| Keamanan & infrastruktur | Middleware role, migrasi, test, CI | Pekerjaan lintas area |

Pemilik area bukan pembatas mutlak, tetapi **koordinasikan** jika menyentuh area orang lain.

## 6. Titik konflik utama

File berikut sering diubah banyak orang — koordinasikan sebelum mengedit besar-besaran:

- `routes/web.php` (tambahkan rute di grup yang sesuai, jangan urutkan ulang seluruh file).
- `resources/views/layouts/app.blade.php` (sidebar, tema, CSS inline besar).
- `public/assets/css/erapor.css` dan `public/assets/js/erapor.js`.
- `AmbilDapodikController.php` (logika bisnis padat).
- `database/migrations/` (jangan pernah mengedit migrasi yang sudah dijalankan).

Strategi:
- Deklarasikan di grup chat siapa sedang mengerjakan file panas.
- PR kecil dan sering lebih baik daripada satu PR besar.
- Jika perlu mengubah layout, buat PR terpisah dari perubahan logika.

## 7. Keamanan data

- **Jangan commit:** `.env`, `database/*.sqlite`, file backup, hasil upload (`storage/app/public`), token Dapodik, data siswa asli.
- Backup database sebelum menjalankan migrasi yang mengubah kolom.
- Untuk uji coba Dapodik, gunakan data sekolah dummy atau salinan yang sudah dianonimkan.
- Jangan menempelkan token/kredensial di issue, PR, atau chat publik.
- Jika `.env` sudah terlanjur ter-commit, rotasi kredensial dan bersihkan riwayat Git (koordinasikan).

## 8. Komunikasi & ritme kerja

Disarankan:
- **Harian/asinkron**: update singkat di grup — sedang mengerjakan apa, hambatan apa.
- **Mingguan**: sinkron 30 menit — review roadmap, pilih item P0/P1 berikutnya, cek konflik.
- **Sebelum mulai task besar**: tulis issue + rencana singkat, minta persetujuan.
- **Setelah merge**: perbarui checklist di `docs/05-roadmap.md`.

## 9. Rencana minggu pertama kolaborasi

1. [ ] Buat branch `develop` dan proteksi `main` (jika memakai GitHub).
2. [ ] Sepakati target database produksi (SQLite vs PostgreSQL).
3. [ ] Buat issue untuk P0-1 s.d. P0-4 dari roadmap.
4. [ ] Hapus `/tests/` dari `.gitignore` dan mulai satu feature test login.
5. [ ] Tentukan matriks role final (admin/guru/walas/siswa).
6. [ ] Konfirmasi pertanyaan terbuka di [03-aturan-bisnis.md](03-aturan-bisnis.md) bagian 12.
7. [ ] Jadwalkan sinkron mingguan.

## 10. Checklist sebelum meminta review

- [ ] Branch sudah rebase/merge dari `develop` terbaru.
- [ ] Tidak ada file sensitif ikut ter-commit.
- [ ] `php artisan migrate:fresh --seed` berhasil (di database lokal).
- [ ] `php artisan test` lulus (jika sudah ada test).
- [ ] Halaman terkait sudah dicoba manual.
- [ ] Mode cetak tidak rusak.
- [ ] Dokumen `docs/` diperbarui bila perlu.
- [ ] Deskripsi PR jelas dan menyebut issue terkait.

## 11. Checklist reviewer

- [ ] Perubahan sesuai tujuan PR, tidak melebar.
- [ ] Validasi server-side ada.
- [ ] Tidak ada query di dalam loop baru.
- [ ] Relasi/migrasi benar dan `down()` aman.
- [ ] Tidak ada data sensitif.
- [ ] UI konsisten dengan tema e-Rapor SD.
- [ ] Test relevan ada atau alasan tertulis.
- [ ] Dokumen diperbarui bila arsitektur/aturan berubah.
