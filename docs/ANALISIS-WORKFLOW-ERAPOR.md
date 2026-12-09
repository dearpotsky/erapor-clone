# Analisis Workflow e-Rapor SD 2025.1 (Live)

- URL: `http://localhost:8535/`
- Tanggal analisis: 2026-12-06
- Akun uji: `administrator` / `administrator`
- Semester dipilih: `2026/2027 Ganjil` (nilai form: `20261`)
- Sekolah (konteks login): `SDN ARJOSARI II REJOSO` (NPSN 20519472)
- Metode: observasi UI langsung (black-box) via browser; source code terproteksi ionCube.
- Cakupan: semua menu sisi Admin dibuka satu per satu (25 halaman/menu).

## 1. Alur Login
1. Buka `http://localhost:8535/` (halaman login).
2. Isi `Username` = `administrator`.
3. Isi `Password` = `administrator`.
4. Pilih `Sekolah` (contoh: `SDN ARJOSARI II REJOSO`).
5. Pilih `Semester` = `2026/2027 Ganjil`.
6. Klik tombol `Masuk`.
7. Sistem memvalidasi form (AJAX POST ke `login/cekuser`), menampilkan notifikasi sukses ("Login Sukses, halaman ini akan dialihkan..."), reload, lalu redirect ke `/dashboard/admin`.

Catatan UI login: ada link `Panduan Aplikasi` (PDF) dan `Reset Password` / `Lupa Password?`.

## 2. Dashboard Admin (`/dashboard/admin`)
- Sambutan: "Selamat Datang di Halaman Admin, Aplikasi e-Rapor SD" + konteks sekolah & semester aktif.
- Kontrol global: toggle `Tutup Input Nilai` / buka input nilai (mengatur apakah guru/wali bisa input nilai).
- Kartu rekap: Pengguna (9), Online (2), Guru & KS (8), Siswa (151), Rombel (6), Pembelajaran (62).
- Link: "Lapor Sebagai Pengguna Aplikasi e-Rapor SD" dan "Panduan penggunaan aplikasi e-Rapor SD".
- Panel "Status Kerja Administrator" (checklist progres):
  1. Menyimpan data koneksi webservice — Sudah (100%)
  2. Ambil Data Dapodik 20261 — Sudah (100%)
  3. Tambah User Admin — Belum (0%)
  4. Generate User Guru Siswa — Belum (0%)
  5. Edit Data Kepala Sekolah — Belum (0%)
  6. Update Data Guru — Belum (0%)
  7. Update Data Siswa — Belum (0%)
  8. Mapping Mapel Rapor — Sudah (100%)
  9. Update Logo Pemda — Belum (0%)
  10. Update Logo Sekolah — Belum (0%)
  11. Update Kop Sekolah — Belum (0%)
  12. Update tanggal rapor — Sudah (100%)
  13. Membuat Tema Kokurikuler — Belum (0%)
  14. Membuat Kegiatan Kokurikuler — Belum (0%)
  15. Update Profil Lulusan Kokurikuler — Belum (dst., ditampilkan di dashboard)

## 3. Struktur Menu (Admin)
- Dashboard
- Profile
- Web Service Dapodik
- Ambil Data Dapodik
- Data Pengguna
- Data Referensi: Data Sekolah, Data Guru, Data Siswa, Data Kelas, Data Mata Pelajaran, Data Pembelajaran, Data Ekstrakurikuler, Data Kelompok Mapel, Data Mapping Rapor, Data Logo dan TTD, Data Tanggal Rapor, Foto Siswa
- Data Kokurikuler: Daftar Tema, Kegiatan Kokurikuler, Kelompok Kokurikuler
- Status Penilaian: Status Penilaian, Statistik Nilai Rapor
- Perkembangan Nilai: Perkembangan Nilai, Grafik Nilai Rapor
- Cetak Nilai: Leger Rapor, Pelengkap Rapor, Nilai Rapor
- Kirim Nilai Ke Dapodik
- Backup & Restore
- Keluar

## 4. Detail per Menu / Langkah Kerja

### 4.1 Profile (`/profile_admin`)
- Menampilkan profil pengguna (nama, username, level, email, login terakhir, IP).
- Aksi: `Ubah Password` (modal: field Password Lama, Password Baru, Konfirmasi Password Baru; tombol Simpan/Close).
- Aksi: ganti foto profil (upload file `.jpg/.jpeg/.png`, maks 1 MB) + tombol `Upload Photo`.
- Panel tampilan (global): gaya tampilan (Terang/Gelap/Semi/Default/Minim/Reset) dan warna header/menu.

**Langkah kerja:**
1. Buka menu Profile.
2. (Opsional) Ubah password via tombol `Ubah Password` -> isi password lama/baru/konfirmasi -> Simpan.
3. (Opsional) Upload foto profil.

### 4.2 Web Service Dapodik (`/koneksi`)
- Tabel koneksi tersimpan: Nama Koneksi, IP Address Server e-Rapor, IP Address Server Dapodik, Key, NPSN Sekolah, Opsi.
- Data contoh: Koneksi e-Rapor | localhost | localhost | DYwZSrG9jMakmXx | 20519472.
- Aksi per baris: `Edit`, `Hapus`. Aksi umum: `Tes Koneksi`.

**Langkah kerja:**
1. Buka Web Service Dapodik.
2. Pastikan data koneksi (IP e-Rapor, IP Dapodik, Key, NPSN) benar.
3. Klik `Tes Koneksi` untuk verifikasi; gunakan `Edit` bila perlu koreksi.

### 4.3 Ambil Data Dapodik (`/ambildapo`)
- Form: `URL Dapodik` (default `http://localhost:5774`), `Token / Key`, `NPSN`, `Semester` (pilihan: 2026/2027 Ganjil, 2025/2026 Ganjil, 2024/2025 Genap), `Proses`.
- Opsi proses: `Tes Koneksi Dapodik`, `Ambil Semester Saja`, `Ambil Semua Data`.
- Tombol: `Proses`.

**Langkah kerja:**
1. Buka Ambil Data Dapodik.
2. Isi/cek URL Dapodik, Token/Key, NPSN.
3. Pilih semester target.
4. Pilih jenis proses (tes koneksi / ambil semester saja / ambil semua data).
5. Klik `Proses` dan tunggu sinkronisasi selesai.

### 4.4 Data Pengguna (`/data_pengguna`)
- Tab: `Administrator`, `Guru`, `Siswa`.
- Aksi: `Tambah Pengguna`, `Generate Semua Pengguna`.
- Tabel (export Copy/Excel/Pdf/Print, Show rows, Search): No, Username, Nama Pengguna, e-mail, Level, Status Aktif, Login Terakhir, IP, Status Online, Opsi.
- Observasi: tab Administrator kosong; tab Guru berisi 8 pengguna (guru) dengan opsi (mis. reset/edit). Tab Siswa tersedia.

**Langkah kerja:**
1. Buka Data Pengguna.
2. (Opsional) `Tambah Pengguna` untuk admin manual.
3. Jalankan `Generate Semua Pengguna` untuk membuat akun guru/siswa dari data Dapodik.
4. Cek tab Guru/Siswa, kelola status aktif/reset password via kolom Opsi.

### 4.5 Data Referensi

#### 4.5.1 Data Sekolah (`/data_sekolah`)
- Menampilkan identitas sekolah (nama, jenjang, NSS, NPSN), alamat, kontak, kepala sekolah (nama & NIP).
- Aksi: `Edit KS`.

**Langkah kerja:** verifikasi data sekolah hasil sinkron Dapodik; jika KS salah, klik `Edit KS`.

#### 4.5.2 Data Guru (`/data_guru`)
- Tabel: No, Nama PTK, NIP, NUPTK, JK, Jenis PTK (8 baris). Export Copy/Excel/Pdf/Print.
- Aksi: `Edit Gelar Guru`.

**Langkah kerja:** cek data guru hasil sinkron; lengkapi/ubah gelar via `Edit Gelar Guru`.

#### 4.5.3 Data Siswa (`/data_siswa`)
- Tabel: No, Nama Siswa, NIS, NISN, JK, TTL, Agama, Tingkat, Kelas, Edit/Opsi (151 siswa, pagination). Export Excel/Pdf/Print.

**Langkah kerja:** cek data siswa hasil sinkron; gunakan Opsi/Edit untuk koreksi data per siswa bila diperlukan.

#### 4.5.4 Data Kelas (`/data_kelas`)
- Tab: `Reguler`, `Pilihan`, `Ekskul`, `Lainnya`.
- Tabel: No, Kurikulum, Nama Kelas, Jenis Rombel, Tingkat, Wali Kelas, Jml Siswa, Cek Anggota (6 rombel).
- Contoh: Kelas 1-6, Kurikulum SD Merdeka, masing-masing punya wali kelas.

**Langkah kerja:** cek rombel/wali kelas/jumlah siswa; klik `Anggota` untuk melihat/cek anggota rombel.

#### 4.5.5 Data Mata Pelajaran (`/data_mapel`)
- Tabel: No, Nama Mata Pelajaran, Nama Singkat (19 mapel).
- Aksi: `Edit Mata Pelajaran`, `Tambah Mata Pelajaran Lokal`.

**Langkah kerja:** cek daftar mapel; edit nama singkat/mapel atau tambah mapel lokal/muatan lokal.

#### 4.5.6 Data Pembelajaran (`/data_pembelajaran`)
- Tabel: No, Nama Mata Pelajaran, Tingkat/Kelas, Guru Mapel, Sub Pembelajaran, Opsi.
- Opsi per baris: `Tambah Sub Pembelajaran`, `Hapus`.
- Menampilkan pemetaan guru pengampu per kelas dan sub-pembelajaran (mis. PAIBP, Guru Kelas, PJOK, Baca Tulis Al-Qur'an, mapel muatan, dll).

**Langkah kerja:** verifikasi guru pengampu tiap kelas/mapel; tambah sub-pembelajaran (mapel turunan/muatan) sesuai kebutuhan.

#### 4.5.7 Data Ekstrakurikuler (`/data_ekskul`)
- Halaman daftar ekstrakurikuler. Observasi: `Data Kosong.`

**Langkah kerja:** (jika ada) tambah/kelola data ekstrakurikuler (menu ini kosong pada data saat ini).

#### 4.5.8 Data Kelompok Mapel (`/data_kelompok`)
- Tabel pengaturan kelompok mapel rapor (A-F): Nama Kelompok + Status (Aktif/Tidak Aktif).
- Nilai default terlihat: A=Kelompok A (Aktif), B=Kelompok B (Aktif), C=Mata Pelajaran Wajib (Aktif), D=Mata Pelajaran Pilihan (Aktif), E/F Tidak Aktif.
- Tombol: `Simpan Perubahan`.

**Langkah kerja:** sesuaikan nama/status kelompok mapel sesuai struktur rapor -> `Simpan Perubahan`.

#### 4.5.9 Data Mapping Rapor (`/map_mapel`)
- Filter: `Kurikulum Sekolah` (Kurikulum SD Merdeka), `Tingkat` (1-6).

**Langkah kerja:** pilih kurikulum & tingkat -> atur mapping mapel ke kelompok/posisi rapor (langkah wajib agar mapel tampil benar di rapor).

#### 4.5.10 Data Logo dan TTD (`/data_logottd`)
- Bagian upload: `Logo Pemda`, `Logo Sekolah`, `TTD KS dan Stempel Sekolah`, `Kop Sekolah` (masing-masing upload .jpg/.jpeg/.png maks 1 MB, tombol Simpan/Hapus).
- Tabel `Tanda Tangan Wali Kelas`: daftar per kelas/wali kelas + upload TTD masing-masing (Simpan/Hapus).

**Langkah kerja:** upload logo pemda, logo sekolah, TTD+stempel KS, kop sekolah, dan TTD tiap wali kelas.

#### 4.5.11 Data Tanggal Rapor (`/tanggal_rapor`)
- Aksi: `Tambah Tanggal`.
- Tabel: Data Tanggal Rapor, Contoh Tampilan TTD Wali Kelas, Contoh Tampilan TTD Kepsek, Opsi.
- Data contoh: Semester 2026/2027 Ganjil, Tanggal Rapor 2026-12-05, Tempat Pasuruan, Semester Ke 1, Isi TTD Wali Kelas Pd Tiap Halaman Kosong: Tidak.

**Langkah kerja:** tambah/edit tanggal rapor per semester (tempat, tanggal, semester ke, opsi TTD tiap halaman) agar tanggal cetak rapor benar.

#### 4.5.12 Foto Siswa (`/foto_siswa`)
- Aksi: `Reset dan Upload Masal Foto Siswa`.

**Langkah kerja:** (opsional) siapkan file foto sesuai format/penamaan yang diminta aplikasi -> upload massal.

### 4.6 Data Kokurikuler

#### 4.6.1 Daftar Tema (`/tema_kokurikuler`)
- Tabel: No, Tema Kegiatan Kokurikuler, Status. Aksi: `Tambah/Edit Tema`.
- Observasi: masih kosong.

**Langkah kerja:** tambah tema kokurikuler yang akan digunakan.

#### 4.6.2 Kegiatan Kokurikuler (`/data_kokurikuler`)
- Filter: `Pilih Tema Kokurikuler`, `Pilih Fase` (A/B/C).

**Langkah kerja:** pilih tema & fase -> kelola kegiatan kokurikuler (buat/detail kegiatan per tema-fase).

#### 4.6.3 Kelompok Kokurikuler (`/kelompok_kukurikuler`)
- Aksi: `Tambah Kelompok`.
- Observasi: `Data Kosong.`

**Langkah kerja:** tambah kelompok kokurikuler dan tentukan koordinator/anggota (sesuai fitur form yang muncul).

### 4.7 Monitoring Penilaian

#### 4.7.1 Status Penilaian (`/status_penilaian`)
- Filter: `Pilih Kelas` (Kelas 1-6).

**Langkah kerja:** pilih kelas untuk memonitor status penilaian yang sudah/belum diisi guru mapel.

#### 4.7.2 Statistik Nilai Rapor (`/statistik_nilai`)
- Filter: `Pilih Kelas` (Kelas 1-6).

**Langkah kerja:** pilih kelas untuk melihat statistik/ringkasan nilai rapor.

### 4.8 Perkembangan Nilai

#### 4.8.1 Perkembangan Nilai (`/ketuntasan_rapor`)
- Filter: `Pilih Kelas` (Kelas 1-6).

**Langkah kerja:** pilih kelas untuk melihat perkembangan/ketuntasan nilai rapor siswa.

#### 4.8.2 Grafik Nilai Rapor (`/riwayat_nilaisiswa`)
- Filter: `Pilih Kelas` (Kelas 1-6), `Pilih Siswa`.

**Langkah kerja:** pilih kelas lalu siswa untuk melihat grafik perkembangan rerata nilai rapor.

### 4.9 Cetak Nilai

#### 4.9.1 Leger Rapor (`/leger_kelas`)
- Filter: `Pilih Kelas` (Kelas 1-6).

**Langkah kerja:** pilih kelas -> tampilkan/unduh leger nilai rapor.

#### 4.9.2 Pelengkap Rapor (`/plk_rapor`)
- Pengaturan hasil cetak: `Ukuran Kertas` (A4/F4 Folio), margin kiri/kanan/atas/bawah (mm), `Isi Tanda Tangan` (Tanpa/Isi), `Pilih Kelas`.

**Langkah kerja:** atur format kertas/margin/tanda tangan -> pilih kelas -> cetak pelengkap rapor.

#### 4.9.3 Nilai Rapor (`/nilai_rapor`)
- Pengaturan hasil cetak: ukuran kertas (A4/F4), margin, `Halaman Pertama`, `Isi Tanda Tangan` (Tanpa/Isi), `Posisi Tanda Tangan KS` (Sejajar/Dibawah Wali Kelas), `Tampil Nama Wali` (Tanpa/Isi Nama Wali Kelas), `Pilih Kelas`.

**Langkah kerja:** atur format cetak -> pilih kelas -> cetak nilai rapor (per siswa/kelas sesuai UI setelah pilih kelas).

### 4.10 Kirim Nilai Ke Dapodik (`/kirim_datadapo`)
- Form: URL Dapodik, Token/Key, NPSN, Semester (2026/2027 Ganjil, 2025/2026 Ganjil).
- Aksi: `Tes Koneksi`, `Kirim Matev`, `Kirim Nilai`, `Reset Form Data`.

**Langkah kerja:**
1. Pastikan data Dapodik & nilai rapor sudah siap.
2. Isi/cek koneksi Dapodik.
3. Klik `Tes Koneksi`.
4. Kirim `Matev` (mata evaluasi/referensi nilai) bila diperlukan.
5. Kirim `Nilai` ke Dapodik.

### 4.11 Backup & Restore (`/backup_restore`)
- Tab `Backup Data`: tombol `Backup Data`.
- Tab `Restore Data`: pilih file backup -> `Upload dan Restore Data e-Rapor`.
- Tab `Restore Data dari Rapor SP 2025`: pilih file backup -> `Upload dan Restore Data Rapor SP`.

**Langkah kerja:**
1. Backup data secara berkala sebelum perubahan besar.
2. Untuk restore, pilih file backup yang sesuai lalu jalankan upload/restore (hati-hati: menimpa data).

## 5. Alur Kerja End-to-End (Rekomendasi)
1. **Login** sebagai admin dan pilih semester aktif.
2. **Set koneksi Dapodik** (Web Service Dapodik) -> Tes koneksi.
3. **Ambil Data Dapodik** (semester/semua data) untuk sinkron sekolah, guru, siswa, rombel, mapel, pembelajaran.
4. **Data Pengguna**: generate akun guru/siswa; atur admin tambahan bila perlu.
5. **Data Referensi**: verifikasi sekolah/guru/siswa/kelas; lengkapi mapel lokal, pembelajaran/sub-pembelajaran, kelompok mapel, mapping mapel rapor, logo/TTD/kop, tanggal rapor, foto siswa.
6. **Kokurikuler**: buat tema -> kegiatan (per fase) -> kelompok/koordinator.
7. **Buka/tutup input nilai** dari dashboard sesuai periode.
8. Guru/wali mengisi nilai (dipantau lewat Status Penilaian/Statistik/Perkembangan).
9. **Cetak**: leger, pelengkap rapor, nilai rapor (atur format/TTD).
10. **Kirim Nilai ke Dapodik**: tes koneksi -> kirim matev -> kirim nilai.
11. **Backup** rutin.

## 6. Catatan Teknis
- Login form mengirim `username`, `pass` (plain), `password` (sha512), `semester`, `sekolahid`, `nm_sek` via AJAX ke `/login/cekuser`.
- UI menggunakan komponen Bootstrap/MetisMenu/DataTables/SweetAlert dan tema tampilan (terang/gelap/dll).
- Beberapa teks hasil ekstraksi DOM tampak terpotong spasi karena ikon/font (mis. "Da hboard"), namun menu/URL teridentifikasi jelas.
- Observasi ini bersifat black-box UI; perilaku detail (validasi/format file restore/template foto/format kirim matev-nilai) mengikuti implementasi server yang terproteksi.
