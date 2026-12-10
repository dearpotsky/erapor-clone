# 02 — Model Data

Sumber kebenaran skema: `database/migrations/`. Dokumen ini merangkum **kondisi aktual**, termasuk tabel yang masih stub.

## 1. ERD inti

```mermaid
erDiagram
    USERS ||--o| GURUS : "akun guru"
    USERS ||--o| SISWAS : "akun siswa"
    SEKOLAHS ||--o{ ROMBELS : "memiliki"
    GURUS ||--o{ ROMBELS : "wali kelas"
    ROMBELS ||--o{ SISWAS : "berisi"
    ROMBELS ||--o{ PEMBELAJARANS : "memiliki"
    MATA_PELAJARANS ||--o{ PEMBELAJARANS : "diajarkan"
    GURUS ||--o{ PEMBELAJARANS : "mengajar"
    PEMBELAJARANS ||--o{ TUJUAN_PEMBELAJARANS : "punya TP"
    PEMBELAJARANS ||--o{ SUB_PEMBELAJARANS : "punya sub"
    MATA_PELAJARANS ||--o{ SUB_PEMBELAJARANS : "asal sub"
    PEMBELAJARANS ||--o{ NILAIS : "dinilai"
    SISWAS ||--o{ NILAIS : "memperoleh"
    TUJUAN_PEMBELAJARANS ||--o{ NILAIS : "nilai per TP"
    ROMBELS ||--o{ ABSENSIS : "absensi kelas"
    SISWAS ||--o{ ABSENSIS : "absensi siswa"
    ROMBELS ||--o{ CATATAN_WALAS : "catatan kelas"
    SISWAS ||--o{ CATATAN_WALAS : "catatan siswa"
    ROMBELS ||--o{ KENAIKANS : "kenaikan kelas"
    SISWAS ||--o{ KENAIKANS : "status siswa"
    EKSTRAKURIKULERS ||--o{ NILAI_EKSTRAKURIKULERS : "dinilai"
    SISWAS ||--o{ NILAI_EKSTRAKURIKULERS : "mengikuti"
    KELOMPOK_MAPELS ||--o{ MAPPING_MAPPELS : "mengelompokkan"
    MATA_PELAJARANS ||--o{ MAPPING_MAPPELS : "dipetakan"
```

## 2. ERD kokurikuler

```mermaid
erDiagram
    TEMA_KOKURIKULERS ||--o{ KEGIATAN_KOKURIKULERS : "tema kegiatan"
    GURUS ||--o{ KELOMPOK_KOKURIKULERS : "koordinator"
    KELOMPOK_KOKURIKULERS }o--o{ GURUS : "anggota (JSON)"
```

Modul **P5** belum punya relasi; tabelnya masih kosong (lihat bagian 5).

## 3. Kamus tabel — identitas & master

### `users`
Akun login. Migrasi awal + `2026_12_06_150158_add_role_to_users_table.php`.

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | bigint PK | |
| `username` | string unique nullable | Dipakai login |
| `name` | string | Nama tampilan |
| `email` | string unique | Email bisa dummy (`@erapor.local`) |
| `password` | string | Hash |
| `role` | string default `admin` | `admin`, `guru`, `walas`, `siswa` |
| `is_aktif` | boolean default true | Akun nonaktif tidak bisa login |
| `remember_token`, `timestamps` | | |

Tabel terkait di migrasi yang sama: `password_reset_tokens`, `sessions`.

### `sekolahs`
Identitas sekolah hasil sinkron Dapodik + atribut lokal (logo, TTD, kop).

Kolom penting: `dapodik_sekolah_id` (kunci sinkron), `npsn`, `nama`, `nss`, alamat lengkap (`alamat`, `kode_pos`, `kelurahan`, `kecamatan`, `kabupaten`, `provinsi`), kontak (`telepon`, `email`, `website`), `kepala_sekolah`, `nip_kepala_sekolah`, file (`logo_pemda`, `logo_sekolah`, `ttd_kepsek`, `stempel_sekolah`, `kop_sekolah`), `jenjang` default `SD`.

> `DatabaseSeeder` membuat satu baris sekolah kosong (`nama`, `npsn`, dan `dapodik_sekolah_id` null) sebagai kondisi awal, jadi setelah sinkron akan ada dua baris. Jangan pakai `Sekolah::first()` tanpa cadangan. Lihat [07-catatan-verifikasi.md](07-catatan-verifikasi.md) bagian 2.

### `gurus`
Guru/GTK hasil Dapodik.

Kolom penting: `ptk_id`, `ptk_terdaftar_id`, `user_id` (nullable), `nama`, `gelar_depan`, `gelar_belakang`, `nip`, `nuptk`, `nik`, `jenis_kelamin` (`L|P`), `tempat_lahir`, `tanggal_lahir`, `alamat`, `telepon`, `email`, `jenis_ptk`, `is_aktif`, `ttd`.

Relasi model: `Guru->user`, `Guru->rombelWali`, `Guru->pembelajarans`, accessor `nama_lengkap`.

### `siswas`
Peserta didik hasil Dapodik.

Kolom penting: `peserta_didik_id`, `anggota_rombel_id`, `user_id`, `rombel_id`, `tingkat`, `nama`, `nis`, `nisn`, `nik`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `nama_ayah`, `nama_ibu`, `nama_wali`, `telepon`, `status` default `aktif`, `foto`.

### `rombels`
Kelas/rombongan belajar.

Kolom penting: `rombongan_belajar_id`, `sekolah_id`, `wali_kelas_id`, `ptk_id`, `nama`, `jenis_rombel` default `Reguler`, `tingkat` (1–6), `fase` (`A|B|C`), `tahun_pelajaran`, `semester` (mis. `20261`), `kurikulum`.

> `jenis_rombel` tidak selalu `Reguler`. Dapodik juga mengirim rombel `Ekstrakurikuler` dengan `tingkat = 0`, contohnya Pramuka, Samroh, dan Al-Banjari. Query dropdown kelas harus menyaring `jenis_rombel` reguler, kalau tidak rombel ekskul ikut tampil. Lihat [07-catatan-verifikasi.md](07-catatan-verifikasi.md) bagian 1.

### `mata_pelajarans`
Master mapel.

Kolom penting: `mata_pelajaran_id_dapodik`, `kode`, `nama`, `nama_singkat`, `kelompok`, `urutan`, `is_pai`, `is_muatan_lokal`, `is_aktif`, `is_transkrip`.

### `pembelajarans`
Relasi mapel × rombel × guru pada periode tertentu.

Kolom penting: `pembelajaran_id_dapodik`, `rombel_id`, `mata_pelajaran_id`, `guru_id`, `ptk_id`, `tahun_pelajaran`, `semester`, `kkm`.

Constraint: **unique** (`rombel_id`, `mata_pelajaran_id`, `tahun_pelajaran`, `semester`).

### `sub_pembelajarans`
Mapel turunan dari satu pembelajaran (khususnya mapel "Guru Kelas").

Kolom: `pembelajaran_id`, `mata_pelajaran_id`, `urutan`. Constraint: **unique** (`pembelajaran_id`, `mata_pelajaran_id`).

### `ekstrakurikulers`
Kolom: `ekstrakurikuler_id_dapodik`, `nama`, `nama_singkat`, `guru_id`, `is_aktif`.

### `koneksi_dapodiks`
Kredensial koneksi Web Service. Kolom: `nama_koneksi`, `ip_erapor`, `ip_dapodik`, `key` (token), `npsn`.

> **Catatan keamanan:** token Dapodik disimpan plain text di database. Jangan pernah commit database/backup yang berisi token.

## 4. Kamus tabel — penilaian & wali kelas

### `tujuan_pembelajarans` (TP)
Kolom: `id_evaluasi_dapodik`, `pembelajaran_id`, `kode_tp`, `deskripsi`, `urutan`.

### `nilais`
Inti penilaian.

| Kolom | Tipe | Catatan |
|---|---|---|
| `nilai_id_dapodik` | string nullable | Diisi setelah kirim ke Dapodik |
| `id_evaluasi_dapodik` | string nullable | Untuk nilai akhir yang dikirim |
| `pembelajaran_id` | FK cascade | |
| `siswa_id` | FK cascade | |
| `tujuan_pembelajaran_id` | FK nullable, nullOnDelete | `NULL` untuk nilai akhir |
| `jenis` | string | `formatif`, `sumatif`, `pts`, `pas`, `akhir` |
| `nilai` | decimal(8,2) nullable | 0–100 |
| `deskripsi` | text nullable | Deskripsi rapor |
| `capaian_kompetensi` | text nullable | |

Index: (`pembelajaran_id`, `siswa_id`). **Tidak ada unique constraint** untuk kombinasi logis (`pembelajaran_id`, `siswa_id`, `jenis`, `tujuan_pembelajaran_id`) — lihat [05-roadmap.md](05-roadmap.md).

### `absensis`
Kolom: `rombel_id`, `siswa_id`, `tahun_pelajaran`, `semester`, `sakit`, `izin`, `alpa`. Unique: (`rombel_id`, `siswa_id`, `tahun_pelajaran`, `semester`).

### `catatan_walas`
Kolom: `rombel_id`, `siswa_id`, `tahun_pelajaran`, `semester`, `catatan`. Unique: (`rombel_id`, `siswa_id`, `tahun_pelajaran`, `semester`).

### `kenaikans`
Kolom: `rombel_id`, `siswa_id`, `tahun_pelajaran`, `semester`, `status`, `ke_kelas`, `catatan`. Unique: (`rombel_id`, `siswa_id`, `tahun_pelajaran`, `semester`).

### `nilai_ekstrakurikulers`
Kolom: `ekstrakurikuler_id`, `siswa_id`, `rombel_id`, `tahun_pelajaran`, `semester`, `predikat`, `deskripsi`. Unique: (`ekstrakurikuler_id`, `siswa_id`, `tahun_pelajaran`, `semester`).

## 5. Kamus tabel — referensi rapor & kokurikuler

### `kelompok_mapels`
Kolom: `kode` (A–F), `nama`, `is_aktif`, `urutan`. Diisi default A–F oleh `KelompokMapelController` jika kosong.

### `mapping_mapels`
Pemetaan mapel ke kelompok & urutan rapor per kurikulum/tingkat.

Kolom: `kurikulum` (`10111` = Kurikulum SD Merdeka, `2013` = K13), `tingkat`, `mata_pelajaran_id`, `nama_lokal`, `kelompok_mapel_id`, `urutan`. Unique: (`kurikulum`, `tingkat`, `mata_pelajaran_id`).

### `tanggal_rapors`
Kolom: `semester`, `semester_label`, `tanggal_rapor`, `tempat`, `semester_ke`, `ttd_tiap_halaman`.

### `tema_kokurikulers`
Kolom: `nama`, `is_aktif`.

### `kegiatan_kokurikulers`
Kolom: `tema_kokurikuler_id`, `fase`, `kelas`, `deskripsi`.

### `kelompok_kokurikulers`
Kolom: `nama`, `fase`, `koordinator_guru_id`, `anggota` (JSON array ID guru), `keterangan`.

### Tabel stub (kerangka, belum dipakai)
| Tabel | Isi |
|---|---|
| `projek_p5_s` | hanya `id` + timestamps |
| `capaian_p5_s` | hanya `id` + timestamps |
| `kelompok_p5_s` | hanya `id` + timestamps |
| `nilai_p5_s` | hanya `id` + timestamps |
| `nilai_kokurikulers` | hanya `id` + timestamps |

Model `CapaianP5`, `KelompokP5`, `NilaiP5`, `ProjekP5`, `NilaiKokurikuler` juga masih kosong tanpa relasi.

## 6. Kolom ID Dapodik (penting untuk sinkronisasi dua arah)

| Tabel | Kolom | Dipakai untuk |
|---|---|---|
| `sekolahs` | `dapodik_sekolah_id` | Guard `EnsureDapodikSynced`, pencocokan sekolah |
| `gurus` | `ptk_id`, `ptk_terdaftar_id` | Pencocokan GTK |
| `siswas` | `peserta_didik_id`, `anggota_rombel_id` | Pencocokan siswa; `anggota_rombel_id` wajib saat kirim nilai |
| `rombels` | `rombongan_belajar_id`, `ptk_id` | Pencocokan rombel & wali |
| `mata_pelajarans` | `mata_pelajaran_id_dapodik` | Pencocokan mapel |
| `pembelajarans` | `pembelajaran_id_dapodik`, `ptk_id` | Pencocokan pembelajaran & guru |
| `ekstrakurikulers` | `ekstrakurikuler_id_dapodik` | Pencocokan ekskul |
| `tujuan_pembelajarans` | `id_evaluasi_dapodik` | ID evaluasi setelah `postMatevRapor` |
| `nilais` | `nilai_id_dapodik`, `id_evaluasi_dapodik` | Idempotensi kirim nilai |

## 7. Penanganan periode

Tidak ada tabel `tahun_pelajaran`/`periode`. Periode direpresentasikan sebagai string:

- Format kode: `20261` = tahun ajaran 2026/2027 semester ganjil; `20252` = 2025/2026 genap.
- Disimpan di `rombels.semester`, `pembelajarans.semester`, `absensis.semester`, `catatan_walas.semester`, `kenaikans.semester`, `nilai_ekstrakurikulers.semester`, `tanggal_rapors.semester`.
- Opsi semester di-hardcode di `AuthController::semesterOptions()`: `20261`, `20252`, `20251`, `20242`.
- Semester aktif disimpan di session, bukan di database.

**Implikasi:** menambah periode baru berarti mengubah kode, bukan data. Jika kebutuhan multi-periode bertambah, pertimbangkan tabel `periodes` tersendiri.

## 8. Perilaku penghapusan

| Relasi | On delete |
|---|---|
| `pembelajarans` → `rombels`, `mata_pelajarans` | CASCADE |
| `nilais` → `pembelajarans`, `siswas` | CASCADE |
| `tujuan_pembelajarans` → `pembelajarans` | CASCADE |
| `sub_pembelajarans` → `pembelajarans`, `mata_pelajarans` | CASCADE |
| `absensis`, `catatan_walas`, `kenaikans` → `rombels`, `siswas` | CASCADE |
| `nilai_ekstrakurikulers` → `ekstrakurikulers`, `siswas`, `rombels` | CASCADE |
| `rombels` → `sekolahs`, `gurus` (wali) | SET NULL |
| `gurus`/`siswas` → `users` | SET NULL |
| `pembelajarans` → `gurus` | SET NULL |

Hati-hati: menghapus rombel akan menghapus siswa? **Tidak** — `siswas.rombel_id` bukan FK constrained (hanya index), jadi siswa tetap ada dengan `rombel_id` menggantung. Ini perlu dirapikan.

## 9. Constraint & integritas data — ringkasan

Sudah ada unique:
- `users.username`, `users.email`
- `pembelajarans` (rombel, mapel, tahun, semester)
- `sub_pembelajarans` (pembelajaran, mapel)
- `absensis`, `catatan_walas`, `kenaikans` (rombel, siswa, tahun, semester)
- `nilai_ekstrakurikulers` (ekskul, siswa, tahun, semester)
- `mapping_mapels` (kurikulum, tingkat, mapel)

Belum ada:
- unique nilai (`pembelajaran_id`, `siswa_id`, `jenis`, `tujuan_pembelajaran_id`)
- FK `siswas.rombel_id`
- unique `tujuan_pembelajarans` (pembelajaran, kode_tp)
- index untuk laporan (mis. `nilais.jenis`)

## 10. Aturan perubahan skema

1. **Jangan edit migrasi lama** yang sudah dijalankan di environment lain.
2. Buat migrasi baru dengan nama deskriptif, mis. `2026_12_15_000001_add_unique_index_to_nilais.php`.
3. Sertakan `down()` yang benar.
4. Uji `php artisan migrate` dan `php artisan migrate:rollback` di database bersih.
5. Update [02-model-data.md](02-model-data.md) pada PR yang sama.
