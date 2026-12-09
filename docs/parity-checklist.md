# Parity Checklist — e-Rapor SD (IonCube) vs Laravel Clone

Tujuan: mengecek kesamaan *perilaku* (bukan source, karena asli ter-enkripsi ionCube) dengan cara menjalankan aplikasi asli dan clone secara berdampingan.

## Cara pakai (paling hemat waktu)
- Jalankan **asli**: `http://localhost:8535/` (folder `C:\newappraporsd2025`, DB sumber port `55577` — jangan diganggu).
- Jalankan **Laravel**: `cd D:\DEVELOPMENT\LARAVEL\erapor-clone\erapor-laravel` lalu `php artisan serve` (`http://127.0.0.1:8000`).
- DB Laravel: **SQLite** (`database/database.sqlite`, `.env` `DB_CONNECTION=sqlite`). PHP runtime: Laragon PHP 8.5.
- Akun default Laravel (fresh/clean): `administrator` / `administrator`.
- Uji per **role** (Admin, Guru/Wali, Siswa). Untuk tiap baris: buka menu di asli, lakukan aksi yang sama di Laravel, lalu isi kolom **Status**.

Legenda status: `OK` = mirip, `BEDA` = perilaku/UI beda, `BUG` = error, `-` = belum diuji, `N/A` = tidak relevan.

## Golden path (uji ini dulu)
- [ ] Fresh install: login admin tanpa pilihan sekolah/semester; menu awal hanya Dashboard/Profile/Web Service Dapodik/Ambil Data Dapodik.
- [ ] Simpan & Tes Web Service Dapodik (URL + token + NPSN).
- [ ] Ambil Semester Saja / Ambil Semua Data Dapodik (data nyata). Sekolah/semester baru muncul setelah sinkron berhasil.
- [ ] Verifikasi Data Referensi hasil sinkron: Sekolah, Guru, Rombel, Siswa, Mapel, Pembelajaran, Ekstrakurikuler.
- [ ] Generate/buat user Guru & Wali; login sebagai Guru/Wali.
- [ ] Guru: buat/import Tujuan Pembelajaran (TP) per pembelajaran.
- [ ] Guru: input nilai (formatif/sumatif/PTS/PAS/akhir) + impor nilai; cek capaian/deskripsi.
- [ ] Wali Kelas: absensi, catatan wali, kenaikan, nilai ekstrakurikuler, (kokurikuler).
- [ ] Cetak: Leger, Pelengkap Rapor, Nilai Rapor — bandingkan isi/layout dengan asli (1 siswa contoh dulu).
- [ ] Kirim ke Dapodik: Tes koneksi, Kirim Matev, Kirim Nilai (cek payload/hasil; jangan kirim data ngawur).
- [ ] Backup & Restore (SQLite: file .sqlite; mode pgsql pakai pg_dump/psql).

## Matriks Paritas Menu

### A. Auth / Umum
| Modul | Bukti e-Rapor asli (views/controller) | Laravel (route/halaman) | Status implementasi | Status uji | Catatan |
|---|---|---|---|---|---|
| Login | `auth/login.php`, `Login.php` | `GET/POST /login` (`AuthController`) | [x] Ada | - | Sudah: tanpa sekolah/semester sebelum sinkron. Cek role login & pesan error. |
| Lupa/reset password | `auth/lupa_pass.php` | - | [ ] Belum | - | Asli punya alur lupa password. |
| Logout | - | `POST /logout` | [x] Ada | - | |
| Profile / ubah password | `dashboard/profile_*.php`, `Profile.php` | `/profile` | [x] Ada | - | Cek field profil per role. |
| Panduan/manual | `dashboard/manual.php`, `dash_panduan.php` | - | [ ] Belum | - | Konten statis/link panduan. |
| Dashboard admin | `dashboard/dash_admin.php` | `/dashboard` | [~] Sebagian | - | Cek kartu/status kerja/progress agar sama. |
| Dashboard guru | `dashboard/dash_guru.php` | `/dashboard` (satu tampilan) | [~] Sebagian | - | Per-role dashboard belum dipisah. |
| Dashboard siswa | `dashboard/dash_siswa.php` | `/dashboard` (satu tampilan) | [~] Sebagian | - | |
| Tema tampilan (default/terang/semi/gelap) | layout asli | drawer tema di layout | [x] Ada | - | |

### B. Admin — Koneksi & Sinkron Dapodik
| Modul | Bukti e-Rapor asli | Laravel | Status implementasi | Status uji | Catatan |
|---|---|---|---|---|---|
| Web Service Dapodik (CRUD koneksi) | `referensi`/pengaturan koneksi (`pengaturan/koneksi.php`, `modal_*koneksi*`) | `/koneksi` | [x] Ada | - | Default kosong (sudah). Cek field sama persis dengan asli. |
| Tes koneksi Dapodik | `Ambil_dapodik.php` | tombol Tes (`/koneksi/tes`, `/ambildapo`) | [x] Ada | - | Real webservice. |
| Ambil Semester Saja | `auth/ambildapo.php` | `/ambildapo` proses | [x] Ada | - | |
| Ambil Semua Data Dapodik | `auth/ambildapo.php` | `/ambildapo` proses | [x] Ada | - | Sinkron sekolah/GTK/rombel/PD/pembelajaran/ekskul. Cek kelengkapan field & kasus edge. |
| Simpan token/NPSN hasil ambil | - | updateOrCreate koneksi | [x] Ada | - | |

### C. Admin — Data Pengguna
| Modul | Bukti e-Rapor asli | Laravel | Status implementasi | Status uji | Catatan |
|---|---|---|---|---|---|
| Data pengguna (admin/guru/siswa/walas) | `referensi/data_pengguna.php`, `Data_master.php` | `/data-pengguna` | [x] Ada | - | Tab Administrator kosong (tidak menampilkan akun admin) seperti asli. Tab Guru hanya GTK yang mengajar di rombel pembelajaran (8 akun, tanpa tendik). Reset/toggle aktif tersedia. |
| Generate user guru/siswa | modal/list pengguna asli | `/data-pengguna/generate` | [x] Ada | - | Akun guru hanya dibuat untuk GTK yang punya pembelajaran; GTK non-pengajar (tendik) tidak dijadikan guru dan akun guru-nya dilepas/dihapus. GTK pengajar berlevel Guru (bukan Admin). |

### D. Admin — Data Referensi
| Modul | Bukti e-Rapor asli | Laravel | Status implementasi | Status uji | Catatan |
|---|---|---|---|---|---|
| Data Sekolah | `referensi/data_sekolah.php` | `/data-sekolah` | [x] Ada | - | Mengikuti asli: data identitas sekolah hanya baca (berasal dari Dapodik), satu-satunya aksi adalah **Edit KS**. Tidak ada tombol/route edit identitas sekolah; `sekolah.update-ks` hanya menyimpan `kepala_sekolah` + `nip_kepala_sekolah`. KS/NIP juga diisi otomatis dari GTK hasil sinkron. |
| Data Guru | `referensi/data_guru.php`, `editdata_guru.php` | `/data-guru` | [x] Ada | - | Default seperti asli: Guru + Kepala Sekolah (8 PTK), tendik disembunyikan. **Tanpa** tombol/route tambah guru dan **tanpa** filter Jenis PTK; hanya pencarian nama/NIP/NUPTK + Edit Gelar Guru. Kolom: No, Nama PTK, NIP, NUPTK, JK, Jenis PTK. |
| Data Siswa | `referensi/data_siswa.php`, `modal_editsiswa.php` | `/data-siswa` | [x] Ada | - | **Tanpa** tombol/route tambah siswa dan **tanpa** filter rombel; hanya pencarian nama/NISN/NIS. Opsi per baris: Edit + Hapus (pilihan rombel tetap ada di modal edit). |
| Data Kelas/Rombel | `referensi/data_kelas.php`, `edit_walikelas.php` | `/data-kelas` | [x] Ada | - | Mengikuti asli: 4 tab (Reguler/Pilihan/Ekskul/Lainnya), kolom No/Kurikulum/Nama Kelas/Jenis/Tingkat/Wali/Jml Siswa/Cek Anggota, tanpa tombol tambah/edit manual. Sinkron `Kelas` dipetakan ke `Reguler`. |
| Anggota rombel / pindah anggota | `modal_anggotaks.php`, `list_anggota.php` | - (sebagian via sinkron) | [~] Sebagian | - | Cek manajemen anggota kelas manual. |
| Data Mata Pelajaran | `referensi/data_mapel.php`, `editdata_mapel.php` | `/data-mapel` | [x] Ada | - | Asli menampilkan 19 mapel SD (bukan 5.544). Daftar lengkap Dapodik hanya dipakai picker "Tambah Mapel Lokal". Nama/singkat sudah disamakan. |
| Mapel lokal / mapel gabungan | `mapellokal_gabung.php`, `modal_tbh_mapellokal.php`, `modal_tbh_gabungmapel.php` | modal Tambah Mapel Lokal (tanpa picker referensi 5.544) | [~] Sebagian | - | Gap: picker referensi mapel Dapodik + mapel gabungan belum. |
| Data Pembelajaran (mapel-kelas-guru) | `referensi/data_pembelajaran.php`, `modal_*pembelajaran*` | `/data-pembelajaran` | [x] Ada | - | Layout asli: No, Nama Mapel, Tingkat/Kelas, Guru Mapel, Sub Pembelajaran, Opsi. 18 baris nyata (PAI/GKS/PJOK x 6 kelas). |
| Sub/kelompok pembelajaran | `modal_tbh_subpembelajaran.php` | tabel `sub_pembelajarans` + Tambah/Hapus Sub | [x] Ada | - | Sub default mengikuti asli (BTQ di PAI; PPKn/B.Indo/MTK/SB/BJ, +B.Ing/IPAS kelas 3-6, +PAK kelas 4 di GKS). |
| Data Ekstrakurikuler | `referensi/data_ekskul.php` | `/data-ekskul` | [x] Ada | - | Asli kosong untuk sekolah ini; clone menampilkan 4 ekskul turunan rombel (Pramuka, Samroh, Albanjari, Tari). |
| Data Kelompok Mapel | `editdata_kelompok.php` | `/data-kelompok-mapel` | [x] Ada | - | Ditambah opsi `X / Tanpa Kelompok` seperti asli. |
| Data Mapping Rapor | `data_editmapping.php`, `list_mapping.php` | `/map-mapel` | [x] Ada | - | Asli: pilih Kurikulum + Tingkat, baris mapel diturunkan dari pembelajaran/sub, kolom Nama Lokal/Kelompok/No Urut/Hapus. Sudah 1:1 (uji tingkat 1,3,4,6). |
| Data Logo dan TTD | `referensi/data_logo.php` | `/data-logottd` | [x] Ada | - | Cek logo pemda/sekolah/kop/TTD kepsek/wali. |
| Data Tanggal Rapor | `referensi/data_tanggal.php` | `/tanggal-rapor` | [x] Ada | - | |
| Foto Siswa | `referensi/data_foto.php`, `modal_tbh_fotomasal.php` | `/foto-siswa` | [~] Sebagian | - | Cek upload massal/format nama file. |
| Import Ijazah Siswa | `referensi/importijazah_siswa.php` | - | [ ] Belum | - | |

### E. Guru — Penilaian
| Modul | Bukti e-Rapor asli | Laravel | Status implementasi | Status uji | Catatan |
|---|---|---|---|---|---|
| Tujuan Pembelajaran (TP) | `ref_guru/data_tp.php`, `list_tp.php` | `/tujuan-pembelajaran` | [x] Ada | - | CRUD + impor CSV + template. Cek format Excel asli. |
| Import TP (Excel/format asli) | `ref_guru/list_import_tp.php` | `/tujuan-pembelajaran/import` (CSV) | [~] Sebagian | - | **Prioritas**: dukung template/format yang dipakai e-Rapor asli. |
| Input Nilai (Sumatif/PTS/PAS/Akhir) | `ref_guru/input_nilaipts.php`, `input_nilakhir.php`, `list_input*` | `/input-nilai` | [~] Sebagian | - | Cek pemisahan layar PTS/PAS/akhir seperti asli. |
| Import Nilai (format asli) | `ref_guru/import_nilaipts.php`, `import_nilakhir.php`, `list_import_*` | `/input-nilai/{pembelajaran}/import` (CSV) | [~] Sebagian | - | **Prioritas**: template Excel & pemetaan kolom. |
| Deskripsi/Capaian per siswa | `ref_guru/*deskripsi*`, `*nilaiakhirket*` | field capaian/deskripsi di Nilai Akhir | [~] Sebagian | - | Cek generator/format deskripsi sesuai asli. |
| Nilai terkirim / status kirim | `ref_guru/*terkirim*` | `/kirim-dapodik` (global) | [~] Sebagian | - | Asli punya daftar nilai terkirim per mapel/siswa. |
| Nilai karakter (P3) | `ref_guru/input_nilkarakter.php`, `format_nilkarakter_p3.php` | - | [ ] Belum | - | Ada di menu guru asli. |
| Input/rekap ekskul (guru) | `ref_guru/input_ekskul.php` | nilai ekskul sisi walas/admin (`/nilai-ekskul`) | [~] Sebagian | - | Cek peran siapa yang input di asli. |

### F. Wali Kelas
| Modul | Bukti e-Rapor asli | Laravel | Status implementasi | Status uji | Catatan |
|---|---|---|---|---|---|
| Absensi | `walas/input_absen.php`, `list_inputabsen.php` | `/absensi` | [x] Ada | - | |
| Catatan Wali Kelas | `walas/input_catatanwalas.php`, `list_catwalas.php` | `/catatan-walas` | [x] Ada | - | |
| Kenaikan Kelas | `walas/input_kenaikan.php`, `list_kenaikan.php` | `/kenaikan` | [x] Ada | - | Cek opsi/status kenaikan sesuai fase/tingkat. |
| Nilai Ekstrakurikuler | `walas/input_ekskul.php`, `list_*ekskul*` | `/nilai-ekskul` | [x] Ada | - | |
| Nilai Karakter / generate karakter | `walas/input_nilkarakter.php`, `list_generatekarakter.php` | - | [ ] Belum | - | |
| Cetak oleh wali (rapor/leger) | `Walas.php` / output | menu cetak umum | [~] Sebagian | - | Cek akses role wali. |

### G. Kokurikuler
| Modul | Bukti e-Rapor asli | Laravel | Status implementasi | Status uji | Catatan |
|---|---|---|---|---|---|
| Daftar Tema | `ref_kokurikuler/data_tema.php` | `/tema-kokurikuler` | [x] Ada | - | |
| Kegiatan Kokurikuler | `ref_kokurikuler/data_kegiatan.php` | `/data-kokurikuler` | [x] Ada | - | |
| Kelompok Kokurikuler | `ref_kokurikuler/data_kelompokko.php` | `/kelompok-kokurikuler` | [x] Ada | - | |
| Anggota/target/capaian DPL/detail kelompok | `list_anggota*`, `list_targetdpl.php`, `list_capaianpdpl.php`, `modal_*` | field/halaman dasar | [~] Sebagian | - | **Gap**: layar detail (anggota, target DPL, capaian) belum 1:1. |
| Input nilai/deskripsi kokurikuler (guru) | `guru_kokurikuler/*` | - | [ ] Belum | - | |
| Import nilai kokurikuler | `guru_kokurikuler/import_nilkokurikulerr.php` | - | [ ] Belum | - | |

### H. P5 (Projek P5) — belum ada di Laravel
| Modul | Bukti e-Rapor asli | Laravel | Status implementasi | Status uji | Catatan |
|---|---|---|---|---|---|
| Referensi Projek P5 (projek/kelompok/capaian/target/anggota) | `ref_p5/*`, `Ref_projek_p5.php` | - | [ ] Belum | - | Modul besar di asli. |
| Guru P5 (input/import/catatan/nilai projek) | `guru_p5/*`, `guru_profil/*projek*`, `Guru_p5.php` | - | [ ] Belum | - | |
| Cetak rapor projek P5 | `output/list_nilraporprojek.php` | - | [ ] Belum | - | |

### I. Monitoring / Statistik
| Modul | Bukti e-Rapor asli | Laravel | Status implementasi | Status uji | Catatan |
|---|---|---|---|---|---|
| Status Penilaian | `statistik/*statusnilai*`, `output/guru_statusnilai.php` | `/status-penilaian` | [~] Sebagian | - | Cek metrik/status sama dengan asli. |
| Statistik Nilai Rapor | `statistik/*statistiknilai*` | `/statistik-nilai` | [~] Sebagian | - | |
| Perkembangan Nilai | `statistik/*riwayat*`, `siswa/list_perkembangan_*` | `/perkembangan-nilai` | [~] Sebagian | - | Cek riwayat antar semester. |
| Grafik Nilai Rapor | - (turunan statistik) | `/grafik-nilai` | [~] Sebagian | - | |

### J. Cetak / Output
| Modul | Bukti e-Rapor asli | Laravel | Status implementasi | Status uji | Catatan |
|---|---|---|---|---|---|
| Leger Nilai | `output/list_leger.php`, `pilih_klsleger.php` | `/leger` | [~] Sebagian | - | Cek format kolom/urutan mapel. |
| Leger PTS | `output/list_legerpts.php` | - | [ ] Belum | - | |
| Cetak Nilai Rapor | `output/list_nilairapor.php`, `Cetak_rapor.php` | `/cetak-rapor` | [~] Sebagian | - | **Prioritas**: 1:1 layout (margin, kop, TTD, halaman, deskripsi). |
| Pelengkap Rapor (cover/biodata/dll) | `output/list_perlengkapanrapor.php` | `/pelengkap-rapor` | [~] Sebagian | - | Cek kelengkapan dokumen. |
| Cetak PTS/Sumatif/Projek/UKK/PKL/SKL/Ijazah/Transkrip/Buku Induk | banyak file `output/*` | - | [ ] Belum | - | Gap besar pada dokumen khusus. |

### K. SKL / Kelulusan
| Modul | Bukti e-Rapor asli | Laravel | Status implementasi | Status uji | Catatan |
|---|---|---|---|---|---|
| SKL (mapping/input/import/cetak) | `skl/*`, `Data_skl.php`, output SKL | - | [ ] Belum | - | Modul terpisah di asli. |

### L. Siswa
| Modul | Bukti e-Rapor asli | Laravel | Status implementasi | Status uji | Catatan |
|---|---|---|---|---|---|
| Dashboard/file rapor siswa | `siswa/file_rapor.php`, `dash_siswa.php` | - | [ ] Belum | - | Per-role siswa belum. |
| Perkembangan nilai/deskripsi siswa | `siswa/list_perkembangan_*` | - | [ ] Belum | - | |

### M. Utilitas
| Modul | Bukti e-Rapor asli | Laravel | Status implementasi | Status uji | Catatan |
|---|---|---|---|---|---|
| Backup & Restore | `auth/backup_restore.php` | `/backup-restore` | [x] Ada | - | Sudah support SQLite; pgsql via pg_dump/psql. |
| Kirim Nilai ke Dapodik | `Ref_guru`/alur kirim, `Data_master` | `/kirim-dapodik` | [~] Sebagian | - | Real POST; perlu verifikasi mapping field/ID semua kasus + mode preview. |
| Update app / info versi | `pengaturan/update_app.php` | info versi statis | [~] Sebagian | - | |

## Gap prioritas (disarankan dikerjakan dulu)
1. **Hak akses/role** (admin/guru/wali/siswa) + menu/dashboard per role.
2. **Import/Export Excel format asli** (TP, nilai PTS/PAS/akhir; asli pakai Spreadsheet/XLSX). 
3. **Cetak rapor 1:1** (layout/margin/kop/TTD/urutan mapel/deskripsi) pada 1 contoh nyata.
4. **Detail kokurikuler** (anggota, target DPL, capaian, input nilai/deskripsi kokurikuler).
5. **Mapel lokal/gabungan + mapping rapor** sesuai perilaku asli.
6. **Modul P5 & SKL** (besar; jadikan fase terpisah).
7. **Kirim Dapodik**: dry-run/preview payload, log hasil per item, idempotensi.

## Catatan teknis (yang sudah diketahui)
- Source asli: `C:\newappraporsd2025` (CI4 + ionCube, PostgreSQL 55577, web 8535).
- Laravel: `D:\DEVELOPMENT\LARAVEL\erapor-clone\erapor-laravel` (Laravel 12 / PHP 8.5 Laragon / SQLite).
- Jangan ganggu source DB/Postgres asli (55577).
- Dapodik lokal: `http://localhost:5774/WebService/...` (token/NPSN nyata dipakai saat uji; jangan hardcode default di UI/seeder).
- Kondisi awal app harus kosong sampai Ambil Data Dapodik berhasil (sudah diterapkan).

## Rencana API + Vue (nanti, setelah perilaku mirip)
- Pertahankan Laravel sebagai backend; tambah `routes/api.php` `/api/v1/...` (Blade tetap jalan selama transisi).
- Pindahkan logic bisnis ke Service/Action (contoh sudah ada: `DapodikService`), Controller web/API tipis.
- Auth API: Laravel Sanctum (cookie SPA same-domain / token untuk client terpisah).
- Kontrak: Form Request (validasi), API Resource (response), Policy/Gate (role), pagination/filter standar, error format konsisten.
- Endpoint khusus: upload multipart (foto/logo/import), download/cetak, sync/kirim Dapodik idempotent + status/log.
- Migrasi Vue bertahap: read-only referensi → CRUD master → penilaian → cetak/download → sync Dapodik. Blade jadi fallback sampai modul Vue setara.
