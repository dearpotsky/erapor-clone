# 05 — Roadmap & Checklist Perbaikan

Dokumen ini adalah backlog kerja bersama. Urutan prioritas: **P0 wajib sebelum dipakai produksi**, **P1 penting untuk kualitas**, **P2 peningkatan**.

Legenda status: `[ ]` belum, `[~]` sedang dikerjakan, `[x]` selesai.

## 1. Ringkasan masalah yang ditemukan

| ID | Prioritas | Masalah | Lokasi |
|---|---|---|---|
| S1 | P0 | Tidak ada otorisasi role; semua user login bisa akses rute admin | `routes/web.php`, `bootstrap/app.php` |
| S2 | P0 | Toggle "Tutup Input Nilai" tidak benar-benar mengunci input | `DashboardController`, `NilaiController` |
| S3 | P0 | Tidak ada unique constraint nilai; rawan duplikat | migrasi `nilais` |
| S4 | P0 | Tidak ada test otomatis dan folder `tests/` di-ignore | `.gitignore` |
| S5 | P1 | Periode & sekolah aktif hanya di session | `AuthController` + semua controller |
| S6 | P1 | Query N+1 pada cetak/statistik/leger | `CetakRaporController`, dll |
| S7 | P1 | Modul P5/kokurikuler belum diimplementasikan | tabel & model stub |
| S8 | P1 | `siswas.rombel_id` tanpa foreign key | migrasi `siswas` |
| S9 | P1 | Password awal = username; belum ada paksa ganti password | `DataPenggunaController` |
| S10 | P1 | Kirim Dapodik sinkron tanpa preview/log | `KirimDapodikController` |
| S11 | P2 | Controller duplikat/tidak terpakai | `DataKelasController` |
| S12 | P2 | Aset UI terpecah: CDN + `public/assets` + Vite | `layouts/app.blade.php`, `vite.config.js` |
| S13 | P2 | Statistik "Online" hardcode 1 | `DashboardController` |
| S14 | P2 | Belum ada dokumentasi di repo (sedang diperbaiki) | `docs/` |
| S15 | P2 | Backup bergantung pada binary eksternal | `BackupRestoreController` |
| S16 | P1 | Rombel ekstrakurikuler ikut tampil di dropdown kelas | 16 controller + `DashboardController` |
| S17 | P1 | Baris sekolah placeholder kosong dari seeder; `Sekolah::first()` bisa menunjuk baris kosong | `DatabaseSeeder`, `PelengkapRaporController`, `SekolahController`, `LogoTtdController` |
| S18 | P2 | Singkatan mapel `BI` ganda (Bahasa Indonesia & Bahasa Inggris) | `AmbilDapodikController::syncMapelStandar()` |
| S19 | P1 | Default URL Dapodik `localhost` tanpa port menyebabkan `cURL error 7` | `admin/koneksi.blade.php`, `DapodikService` |

> S16–S19 ditemukan saat uji sinkronisasi nyata; bukti lengkap ada di [07-catatan-verifikasi.md](07-catatan-verifikasi.md).

## 2. P0 — Wajib sebelum produksi

### P0-1 Otorisasi berbasis role
- [ ] Definisikan matriks akses final (admin/guru/walas/siswa).
- [ ] Tambahkan middleware `role` atau Gate/Policy.
- [ ] Kelompokkan rute admin di `routes/web.php` dengan middleware role.
- [ ] Sembunyikan menu sidebar sesuai role di `layouts/app.blade.php`.
- [ ] Batasi guru ke pembelajaran yang diajar; walas ke rombel yang diampu.
- [ ] Tambahkan test fitur: guru tidak bisa membuka `/data-pengguna`, `/backup-restore`, `/kirim-dapodik`.

**Acceptance:** user role `guru` mendapat 403 saat membuka URL admin; menu yang tidak berhak tidak tampil.

### P0-2 Kunci input nilai berfungsi
- [ ] Simpan status kunci per periode di database (bukan session), mis. `pengaturan_nilais` atau kolom di `tanggal_rapors`.
- [ ] Cek status kunci di `NilaiController@store`, `@import`, dan tampilan input.
- [ ] Tampilkan pesan jelas saat input ditutup.
- [ ] Toggle hanya bisa dilakukan admin.
- [ ] Test: saat ditutup, POST nilai ditolak.

**Acceptance:** setelah admin menutup input, guru tidak bisa menyimpan/mengimpor nilai.

### P0-3 Integritas data nilai
- [ ] Tambah unique index pada `nilais` (`pembelajaran_id`, `siswa_id`, `jenis`, `tujuan_pembelajaran_id`).
- [ ] Bersihkan duplikat yang sudah ada sebelum migrasi.
- [ ] Tambah validasi backend nilai 0–100.
- [ ] Tambah foreign key `siswas.rombel_id` (nullable, `nullOnDelete`/`restrict` sesuai keputusan).
- [ ] Tambah unique (`pembelajaran_id`, `kode_tp`) pada TP jika kode TP unik per pembelajaran.

**Acceptance:** input ganda tidak membuat baris duplikat; migrasi berhasil di database bersih dan database berisi data.

### P0-4 Test otomatis minimum
- [ ] Hapus `/tests/` dari `.gitignore` (keputusan bersama).
- [ ] Buat feature test: login, guard Dapodik, CRUD referensi dasar.
- [ ] Buat unit/feature test: perhitungan rapor fallback sumatif, impor CSV nilai, sinkron mapel standar.
- [ ] Tambahkan script CI (GitHub Actions) minimal `php artisan test`.
- [ ] Tetapkan Definition of Done wajib test untuk logika baru.

**Acceptance:** `php artisan test` lulus di CI untuk setiap PR.

## 3. P1 — Kualitas & kelengkapan

### P1-1 Manajemen periode
- [ ] Buat tabel `periodes` (kode, label, tahun ajaran, semester, aktif).
- [ ] Ganti opsi hardcode `AuthController::semesterOptions()`.
- [ ] Simpan periode aktif di database/profil, bukan hanya session.
- [ ] Migrasi data lama dari string `semester`.

### P1-2 Performa & query
- [ ] Refactor `CetakRaporController@show` agar mengambil nilai dalam satu query agregat.
- [ ] Refactor `StatistikNilaiController`, `PerkembanganNilaiController`, `GrafikNilaiController` menghindari query per mapel.
- [ ] Tambah index pendukung (`nilais.jenis`, `nilais.siswa_id`).
- [ ] Ukur dengan data ±1.000 siswa.

### P1-3 Modul P5 / kokurikuler
- [ ] Definisikan skema P5 final (projek, dimensi, elemen, sub-elemen, capaian, nilai).
- [ ] Lengkapi model + relasi + migrasi.
- [ ] Buat UI input nilai P5 per kelas/fase.
- [ ] Integrasikan ke rapor (bagian P5) dan cetak.
- [ ] Test alur P5.

### P1-4 Kirim Dapodik yang aman
- [ ] Tambah halaman preview: jumlah TP/nilai yang akan dikirim, yang dilewati, alasan.
- [ ] Tambah mode dry-run.
- [ ] Simpan log pengiriman (waktu, user, jumlah sukses/gagal) di tabel `dapodik_logs`.
- [ ] Pindahkan proses besar ke queue/job agar tidak timeout.
- [ ] Tambah tombol retry untuk yang gagal.

### P1-5 Keamanan akun
- [ ] Wajib ganti password saat login pertama.
- [ ] Kebijakan password minimal (panjang, kombinasi).
- [ ] Rate limit login.
- [ ] Audit trail untuk aksi admin sensitif (backup, restore, kirim Dapodik, hapus data).

### P1-6 Multi-sekolah (jika dibutuhkan)
- [ ] Tegaskan kebutuhan: satu instalasi satu sekolah atau banyak sekolah.
- [ ] Jika banyak: tambahkan `sekolah_id` konsisten di semua query + scope global.
- [ ] Validasi user hanya boleh memilih sekolah yang berhak.

### P1-7 Kebersihan data hasil sinkron
- [ ] Tambah scope `Rombel::reguler()` (filter `jenis_rombel` reguler dan `tingkat` 1–6).
- [ ] Pakai scope tersebut di semua dropdown kelas, statistik dashboard, dan cetak.
- [ ] Seed tanpa membuat baris `sekolahs` kosong; atau hapus baris tanpa `dapodik_sekolah_id` setelah sinkron.
- [ ] Tambah helper `Sekolah::aktif()` (`session('sekolah_id')` → sekolah tersinkron) dan ganti semua `Sekolah::first()`.
- [ ] Perbaiki singkatan Bahasa Inggris agar tidak bentrok dengan Bahasa Indonesia (mis. `BING`), setelah konfirmasi ke Yudis.
- [ ] Pastikan modul nilai ekstrakurikuler tetap memakai rombel `Ekstrakurikuler` (jangan ikut terfilter).

**Acceptance:** dropdown kelas hanya berisi 8 kelas reguler; halaman Pelengkap Rapor menampilkan sekolah yang benar; tidak ada dua mapel dengan singkatan sama.

### P1-8 Normalisasi koneksi Dapodik
- [ ] Ubah default `ip_dapodik` di modal Tambah Koneksi menjadi `http://localhost:5774`.
- [ ] Normalisasi URL di backend: tambah skema, tambah port `5774` bila tidak ada port, rapikan trailing slash.
- [ ] Bedakan pesan error: koneksi gagal, token tidak valid ("Access denied"), NPSN tidak ditemukan.
- [ ] Tambah tombol "Tes Koneksi" sebelum menyimpan/menarik data.

**Acceptance:** mengisi `localhost` tetap terhubung ke `http://localhost:5774`; pesan error menunjukkan penyebab yang tepat.

## 4. P2 — Peningkatan

### P2-1 Konsolidasi aset front-end
- [ ] Putuskan: tetap CDN + `public/assets` atau migrasi ke Vite/Tailwind.
- [ ] Jika tetap: hapus dependensi Vite/Tailwind yang tidak dipakai agar tidak menyesatkan.
- [ ] Jika migrasi: pindahkan CSS inline layout ke file terpisah, gunakan `@vite`.
- [ ] Samakan tema cetak dan tema layar.

### P2-2 Pembersihan kode
- [ ] Hapus `DataKelasController.php` yang kosong/tidak dipakai.
- [ ] Konsolidasi controller kokurikuler/P5 bila ada duplikasi.
- [ ] Ganti `$guarded = []` pada model yang menerima input user dengan `$fillable`.
- [ ] Hapus/implementasikan statistik "Online" yang hardcode.

### P2-3 Backup & restore
- [ ] Deteksi otomatis keberadaan `pg_dump`/`psql`, tampilkan panduan bila tidak ada.
- [ ] Tambah validasi file backup sebelum restore.
- [ ] Tambah konfirmasi ganda untuk restore (aksi destruktif).
- [ ] Simpan riwayat backup.

### P2-4 Dokumentasi & onboarding
- [ ] Lengkapi dokumen di `docs/` (sedang dikerjakan).
- [ ] Tambah `README` root dengan quick start & tautan dokumen.
- [ ] Tambah diagram alur Dapodik dan screenshot UI utama.
- [ ] Buat panduan pengguna singkat untuk admin/guru/walas.

## 5. Definition of Done (DoD)

Sebuah task dianggap selesai jika:

1. Perilaku sesuai acceptance criteria.
2. Validasi server-side tersedia.
3. Tidak menambah query N+1 baru.
4. Ada test (untuk logika baru) atau alasan tertulis bila belum memungkinkan.
5. Migrasi (jika ada) punya `down()` dan sudah diuji.
6. Dokumen di `docs/` diperbarui bila mengubah arsitektur/skema/aturan bisnis.
7. UI dicek di desktop dan mobile, serta tidak merusak mode cetak.
8. PR sudah direview minimal satu orang.

## 6. Usulan milestone

| Milestone | Fokus | Target hasil |
|---|---|---|
| M1 — Aman & stabil | P0-1 s.d. P0-4 | Bisa dipakai terbatas tanpa risiko akses/duplikasi |
| M2 — Siap produksi | P1-1, P1-2, P1-4, P1-5, P1-7, P1-8 | Periode jelas, performa aman, data bersih, kirim Dapodik terkendali |
| M3 — Lengkap | P1-3, P1-6 | P5 tersedia; multi-sekolah bila diperlukan |
| M4 — Rapikan | P2 | Aset, kode, backup, dokumentasi pengguna |

## 7. Cara memakai backlog ini

- Buat satu issue GitHub per item (`P0-1`, `P0-2`, dst.).
- Tempel acceptance criteria ke issue.
- Hubungkan PR ke issue (`Closes #12`).
- Perbarui checkbox di dokumen ini setelah PR merge.
