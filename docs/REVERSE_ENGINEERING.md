# Reverse Engineering - e-Rapor SD 2025 (Sumber)

## Sumber yang dianalisis
- Lokasi sumber: `C:\newappraporsd2025`
- Aplikasi: **e-Rapor SD** (Aplikasi eRapor Jenjang SD)
- Versi: `2025.1` (last_update: September 2025, dari `wwwroot/version.json`)
- Pengembang (sesuai header sumber): I Nyoman Pasek, S.Pd., M.Pd (untuk Direktorat SD, Kemendikdasmen)
- Readme sumber: `C:\newappraporsd2025\Readme.txt`

## Stack sumber (teramati)
- Backend: **CodeIgniter 4** (`wwwroot/composer.json`: `codeigniter4/framework ^4.0`, PHP `^8.1`)
- Dependensi penting: `firebase/php-jwt`, `phpoffice/phpspreadsheet`, `setasign/fpdf`
- Database: **PostgreSQL 14** (bundled di `pgsql/`, data dir `dbapp/`, `PG_VERSION=14`)
- Web server: Apache (bundled di `serverapp/`)
- Konfigurasi lokal (terbaca): `configapp/install.ini` (WebPort `8535`, DBPort `55577`), `wwwroot/.encapp` (DB_PORT/USER/PASS, WebPort)
- Entry point: `wwwroot/public/index.php`, CLI `wwwroot/spark`

## Keterbatasan analisis
- Hampir seluruh source PHP aplikasi (Controllers, Models, Views, Config/Routes, dll.) **dienkode ionCube**. 
- Akibatnya logika bisnis/internal tidak bisa dibaca langsung dari source. 
- Reverse engineering ini didasarkan pada: struktur file/folder, nama controller/model/view, aset publik, metadata versi/konfigurasi, dan konvensi domain e-Rapor SD.
- Skema DB tidak berhasil diekstrak otomatis saat analisis karena kredensial `.encapp` tidak lolos autentikasi ke instance PostgreSQL yang sedang berjalan (meski service terdeteksi di port 55577). Untuk skema pasti, jalankan dump schema dengan kredensial yang valid.

## Peta modul (dari struktur sumber)

### Controllers (`wwwroot/app/Controllers`)
- `Login.php` - autentikasi/login/logout
- `Dashboard.php` - beranda
- `Data_master.php` - data master (sekolah, guru, siswa, rombel/kelas, mapel, pembelajaran, pengguna, foto, logo)
- `Ambil_dapodik.php` - tarik/sinkron data dari Dapodik
- `Referensi.php` - referensi umum (ekskul, tanggal rapor, mapel lokal/gabung, mapping)
- `Guru.php` - modul guru mapel (TP, nilai, deskripsi)
- `Walas.php` - modul wali kelas (absensi, catatan, kenaikan, rekap)
- `Siswa.php` - modul siswa
- `Cetak.php`, `Cetak_persiswa.php`, `Cetak_rapor.php`, `Cetak_raporpersiswa.php` - cetak rapor/leger
- `Output.php`, `Out_master.php` - output dokumen
- `Data_skl.php` - SKL
- `Ref_projek_p5.php` - referensi P5
- `Guru_p5.php` - nilai/proses P5
- `Guru_kokurikuler.php`, `Kokurikuler.php` - kokurikuler
- `Statistik.php` - statistik
- `Profile.php` - profil akun

### Models (`wwwroot/app/Models`)
- `M_users.php`, `M_master.php`, `M_guru.php`, `M_referensi.php`, `M_referensi_p5.php`, `M_kokurikuler.php`, `M_output.php`, `M_setskl.php`

### Area Views (`wwwroot/app/Views`)
- `auth/` (login, lupa_pass, ambildapo, backup_restore)
- `dashboard/`
- `layouts/`
- `referensi/` (data sekolah/guru/siswa/kelas/mapel/pembelajaran/pengguna/foto/logo/tanggal, mapping, import)
- `ref_guru/` (TP, import/input nilai PTS/PAS/akhir, karakter, ekskul, daftar kirim)
- `walas/` (absen, catatan walas, ekskul, kenaikan, nilai karakter)
- `ref_p5/` (projek, kelompok, capaian, anggota, target, tujuan)
- `guru_p5/`
- `ref_kokurikuler/` (tema, kegiatan, kelompok, anggota, capaian DPL, target)
- `guru_kokurikuler/`
- `skl/`
- `output/` (cetak rapor/cover/biodata/dll)
- `siswa/`, `statistik/`, `guru_profil/`, `pengaturan/`

## Fitur/domain yang teridentifikasi
1. **Auth & peran**: admin/operator, guru, wali kelas, siswa (multi-role).
2. **Data master**: profil sekolah, tahun pelajaran/semester, guru, siswa, rombel/kelas, mata pelajaran (termasuk muatan lokal/gabungan), pembelajaran (mapel-kelas-guru), pengguna.
3. **Sinkron Dapodik**: koneksi & ambil data dari Dapodik.
4. **Tujuan Pembelajaran (TP)** per mapel/kelas/fase.
5. **Penilaian**: input nilai (PTS/tengah semester, PAS/akhir semester), deskripsi/capaian, nilai karakter, kirim/terkirim nilai.
6. **Wali kelas**: absensi, catatan wali kelas, ekstrakurikuler, kenaikan/kelulusan, rekap.
7. **P5 (Projek Penguatan Profil Pelajar Pancasila)**: projek, kelompok, dimensi/capaian, target, keanggotaan, penilaian/cetak.
8. **Kokurikuler**: tema/kegiatan, kelompok, capaian DPL, target, keanggotaan, penilaian.
9. **SKL**: data & cetak SKL.
10. **Output/cetak**: rapor, biodata, cover, leger, dll (PDF/Excel).
11. **Utilitas**: backup/restore, upload foto/logo, pengaturan koneksi, statistik.

## Mapping ke Laravel (proyek ini)
- Framework target: **Laravel 12** (latest yang kompatibel dengan PHP 8.2 di mesin ini; Laravel 13 butuh PHP ^8.3).
- Struktur yang disiapkan: migration + model + controller + route skeleton per domain inti.
- Implementasi detail (validasi, rumus nilai, format cetak, alur kirim nilai, integrasi Dapodik) perlu disesuaikan dengan spesifikasi bisnis e-Rapor SD yang berlaku, karena source asli terproteksi ionCube.
