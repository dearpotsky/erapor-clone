# 03 — Aturan Bisnis

Dokumen ini mencatat aturan domain yang **sudah tertanam di kode**. Banyak aturan bersifat hardcode dan meniru perilaku e-Rapor asli; perubahan harus didiskusikan karena memengaruhi cetak rapor dan kirim Dapodik.

## 1. Urutan onboarding (wajib)

```
1. Login admin
2. Isi koneksi Web Service Dapodik (IP/URL, token/key, NPSN)
3. Tes koneksi
4. Ambil Data Dapodik (semester saja atau semua data)
5. Lengkapi referensi: kepala sekolah, logo/TTD, kelompok mapel, mapping rapor, tanggal rapor
6. Generate akun guru & siswa (Data Pengguna)
7. Guru: susun TP -> input nilai
8. Wali kelas: absensi, catatan, kenaikan, nilai ekskul
9. Monitoring status & statistik
10. Cetak leger/rapor
11. Kirim nilai ke Dapodik
12. Backup
```

Menu referensi, penilaian, wali kelas, cetak, dan kirim Dapodik hanya muncul setelah data sekolah tersinkron.

## 2. Integrasi Web Service Dapodik

### Konfigurasi
`DapodikService` dibangun dari `ip_dapodik`, `key`, `npsn`:

```php
DapodikService::fromConfig($ip, $key, $npsn)
```

- Base URL dinormalisasi: jika tidak diawali `http(s)://`, otomatis diberi `http://`.
- Endpoint: `{baseUrl}/WebService/{endpoint}?npsn={npsn}`.
- Header: `Authorization: Bearer {key}`, `Accept: application/json`.
- Timeout 30 detik.
- Respons dianggap sukses jika HTTP 2xx dan body JSON; `getRows()` menormalkan `rows` menjadi list.

### Endpoint yang dipakai

| Method service | Endpoint Dapodik | Dipakai di |
|---|---|---|
| `getSekolah()` | `getSekolah` | Tes koneksi, sync sekolah |
| `getGtk()` | `getGtk?semester_id=` | Sync guru |
| `getPesertaDidik()` | `getPesertaDidik?semester_id=` | Sync siswa |
| `getRombonganBelajar()` | `getRombonganBelajar?semester_id=` | Sync rombel + pembelajaran |
| `getPengguna()` | `getPengguna?semester_id=` | Ambil `updater_id` saat kirim nilai |
| `getEkstrakurikuler()` | `getEkstrakurikuler?semester_id=` | Sync ekskul (opsional, boleh gagal) |
| `post()` | `postMatevRapor`, `postNilai` | Kirim nilai |

`getEkstrakurikuler()` sengaja menelan error karena tidak semua versi Dapodik menyediakan endpoint tersebut.

## 3. Sinkronisasi data (`AmbilDapodikController`)

### Mode proses
| Mode | Aksi |
|---|---|
| `Tes Koneksi Dapodik` | Panggil `getSekolah`, simpan/update `koneksi_dapodiks` |
| `Ambil Semester Saja` | Sync sekolah + kepala sekolah + koneksi |
| `Ambil Semua Data` | Semua di bawah, dalam satu transaksi database |

### Pencocokan (upsert) per entitas
| Entitas | Urutan kunci pencocokan |
|---|---|
| Sekolah | `dapodik_sekolah_id` → `npsn` |
| Guru | `ptk_id` → `nuptk` → `nip` → `nama` |
| Rombel | `rombongan_belajar_id` → (`nama`, `semester`) |
| Siswa | `peserta_didik_id` → `nisn` → (`nis`, `nama`) |
| Mapel | `mata_pelajaran_id_dapodik` → `nama` |
| Pembelajaran | `pembelajaran_id_dapodik` → (`rombel_id`, `mapel_id`, `semester`) |
| Ekskul | `ekstrakurikuler_id_dapodik` → `nama` |

### Normalisasi nilai dari Dapodik
- `jenis_rombel_str` "Kelas" → disimpan `Reguler`.
- `jenis_kelamin` hanya diterima `L`/`P`.
- `tanggal_lahir` dipotong 10 karakter (tanggal saja).
- `tingkat` hanya disimpan jika numerik.
- Kepala sekolah ditentukan dari guru dengan `jenis_ptk` mengandung "kepala sekolah".

### Fase
| Tingkat | Fase |
|---|---|
| 1–2 | A |
| 3–4 | B |
| 5–6 | C |
| lainnya | null |

### Mapel standar SD (19 mapel)
`syncMapelStandar()` memastikan 19 mapel berikut ada dan konsisten (ID Dapodik, nama, singkatan, urutan):

| Urutan | ID Dapodik | Nama | Singkat |
|---|---|---|---|
| 1 | 100000000 | Baca Tulis Al-Qur'an | BTQ |
| 2 | 100011070 | Pendidikan Agama Islam dan Budi Pekerti | PAIDBP |
| 3 | 100012050 | Pendidikan Agama Kristen dan Budi Pekerti | PAKDBP |
| 4 | 100013050 | Pendidikan Agama Katholik dan Budi Pekerti | PAKDBP |
| 5 | 100014140 | Pendidikan Agama Buddha dan Budi Pekerti | PABDBP |
| 6 | 100015010 | Pendidikan Agama Hindu dan Budi Pekerti | PAHDBP |
| 7 | 100016060 | Pendidikan Agama Konghuchu dan Budi Pekerti | PAKDBP |
| 8 | 100017070 | Pendidikan Kepercayaan terhadap Tuhan YME dan Budi Pekerti | PKTTYDBP |
| 9 | 300310000 | Bahasa Jawa | BJ |
| 10 | 200010000 | Pendidikan Pancasila dan Kewarganegaraan | PPDK |
| 11 | 300110000 | Bahasa Indonesia | BI |
| 12 | 999800702 | Bahasa Inggris | BI |
| 13 | 300311900 | Muatan Lokal Bahasa Daerah | MLBD |
| 14 | 300312900 | Muatan Lokal Potensi Daerah | MLPD |
| 15 | 400200000 | Guru Kelas SD/MI/SLB | GKS |
| 16 | 999800709 | Matematika (Umum) | MU |
| 17 | 401100000 | Ilmu Pengetahuan Alam dan Sosial (IPAS) | IPADSI |
| 18 | 500010000 | Pendidikan Jasmani, Olahraga, dan Kesehatan | PJODK |
| 19 | 999800512 | Seni Budaya | SB |

> Komentar di kode menyebut daftar referensi 5.544 mapel untuk pilihan tambahan, tetapi **data tersebut tidak ada di repo**. Saat ini mapel hanya berasal dari sinkron Dapodik + 19 mapel standar ini.

### Sub pembelajaran otomatis
`syncSubPembelajaranDefaults()` mengikuti perilaku e-Rapor SD:

| Pembelajaran | Sub yang dibuat | Syarat |
|---|---|---|
| Guru Kelas SD/MI/SLB | Bahasa Jawa (1), PPDK (2), Bahasa Indonesia (3), Matematika (5), Seni Budaya (7) | semua tingkat |
| Guru Kelas SD/MI/SLB | Bahasa Inggris (4), IPAS (6) | tingkat ≥ 3 |
| Guru Kelas SD/MI/SLB | Pendidikan Agama Kristen (0) | **khusus tingkat 4** — terlihat seperti kasus spesifik; konfirmasi ke Yudis |
| Pendidikan Agama Islam dan Budi Pekerti | Baca Tulis Al-Qur'an (1) | kecuali tingkat 6 |
| PJOK | tidak ada sub | — |

`SubPembelajaran` hanya untuk kebutuhan tampilan/relasi mapel turunan. **Nilai tetap disimpan pada `pembelajarans` induk**, bukan pada sub.

> Sudah terbukti di data Dapodik asli, lihat [07-catatan-verifikasi.md](07-catatan-verifikasi.md) bagian 4. Guru Kelas tingkat 1 dan 2 menghasilkan BJ, PPDK, BI, MU, dan SB. Tingkat 3 ke atas menambah Bahasa Inggris dan IPAS. Tingkat 4 menambah PAK Kristen. Karena singkatan Bahasa Inggris juga `BI`, daftar sub terlihat memuat `BI` dua kali (lihat bagian 3).

## 4. Tujuan Pembelajaran (TP)

- TP milik satu `pembelajaran_id`.
- Field: `kode_tp` (opsional), `deskripsi` (wajib), `urutan`.
- Bisa ditambah manual atau impor CSV (`TujuanPembelajaranController@import`).
- Template CSV bisa diunduh dari route `tujuan-pembelajaran.template`.
- Impor toleran terhadap BOM, delimiter `,`/`;`, dan alias header (`kode`, `kd_tp`, `no`, `urutan`, dll).
- TP yang sudah punya `id_evaluasi_dapodik` tidak dikirim ulang.

## 5. Penilaian

### Jenis nilai
| Jenis | Penyimpanan | Pemakaian |
|---|---|---|
| `formatif` | per TP (`tujuan_pembelajaran_id` terisi) | Monitoring, deskripsi otomatis |
| `sumatif` | per TP | Dasar nilai rapor & kirim Dapodik per TP |
| `pts` | per TP atau tanpa TP | Nilai tengah semester (belum dipakai di cetak) |
| `pas` | per TP atau tanpa TP | Nilai akhir semester (belum dipakai di cetak) |
| `akhir` | `tujuan_pembelajaran_id = NULL` | Nilai rapor + deskripsi + capaian kompetensi |

### Aturan simpan
- `NilaiController@store` memakai `updateOrCreate` dengan kunci (`pembelajaran_id`, `siswa_id`, `jenis`, `tujuan_pembelajaran_id`).
- Nilai kosong dilewati.
- Nilai akhir menyimpan `deskripsi` dan `capaian_kompetensi` per siswa.
- Tidak ada validasi rentang 0–100 di backend (hanya atribut HTML `min`/`max`).

### Impor CSV nilai
- Header opsional.
- Kolom yang dikenali: `nama_siswa`/`nisn`/`nis`/`peserta_didik_id`, `kode_tp`/`tujuan_pembelajaran_id`, `nilai`, `deskripsi`, `capaian_kompetensi`.
- Untuk jenis `akhir`, format minimal: `nama_siswa,nilai,deskripsi,capaian_kompetensi`.
- Pencocokan siswa: `peserta_didik_id` → `nisn` → `nis` → nama (case-insensitive).
- Pencocokan TP: `tujuan_pembelajaran_id` → `kode_tp` → `deskripsi` → `TP{urutan}` → jika hanya ada satu TP.
- Baris yang gagal dilewati dan dilaporkan (maksimal 5 pesan).

### Perhitungan nilai rapor (`CetakRaporController@show`)
1. Ambil nilai `akhir` per pembelajaran/siswa.
2. Jika kosong, pakai **rata-rata nilai `sumatif`** yang terbulat.
3. Jika deskripsi kosong, susun otomatis dari rata-rata nilai per TP:
   - rata-rata ≥ 75 → "Menunjukkan penguasaan dalam {deskripsi TP}."
   - < 75 → "Perlu bimbingan dalam {deskripsi TP}."
   - Ambil maksimal 3 TP.

### Leger (`LegerController`)
- Nilai per mapel: `akhir`; fallback rata-rata `sumatif`.
- Rata-rata akhir dihitung dari mapel yang punya nilai.
- Export CSV dengan BOM UTF-8.

### Statistik & grafik
- Statistik: memakai `akhir` jika ada, jika tidak `sumatif`.
- Perkembangan: rata-rata `formatif`, `sumatif`, `akhir` per mapel.
- Grafik: rata-rata kelas per mapel (fallback `sumatif`).

## 6. Cetak rapor

`CetakRaporController@show` menerima parameter:

| Parameter | Default | Nilai |
|---|---|---|
| `kertas` | `A4` | `A4`, `F4` (215×330 mm) |
| `kiri`, `kanan`, `atas`, `bawah` | 20/20/20/10 mm | angka |
| `halawal` | 1 | nomor halaman awal |
| `isittd` | Tanpa Tanda Tangan | opsi TTD |
| `posisittdks` | Sejajar Wali Kelas | posisi TTD kepala sekolah |
| `isiwali` | Tanpa Nama Wali Kelas | opsi nama wali |
| `smtke` | 1 | semester ke- |

Data yang dirakit: siswa + rombel + wali + sekolah, nilai per mapel, absensi, catatan wali, kenaikan, nilai ekskul, dan pengaturan cetak. CSS `@page` dibuat dinamis di controller.

## 7. Wali kelas

| Modul | Kunci unik data | Field |
|---|---|---|
| Absensi | rombel + siswa + tahun + semester | `sakit`, `izin`, `alpa` |
| Catatan wali | rombel + siswa + tahun + semester | `catatan` |
| Kenaikan | rombel + siswa + tahun + semester | `status`, `ke_kelas`, `catatan` |
| Nilai ekskul | ekskul + siswa + tahun + semester | `predikat`, `deskripsi` |

- Tahun pelajaran diambil dari `semester_label` (potongan sebelum spasi), default `2026/2027`.
- Semester aktif dari session, default `20261`.
- Nilai ekskul hanya disimpan jika `predikat` atau `deskripsi` tidak kosong.

## 8. Kirim nilai ke Dapodik (`KirimDapodikController`)

### Urutan
1. Kirim **Matev Rapor** (evaluasi/TP) via `postMatevRapor`.
2. Kirim **nilai** via `postNilai` (`table=nilai_rapor`).

### Payload Matev
```json
{
  "id_evaluasi": "<uuid>",
  "nm_mata_evaluasi": "TP 1 ...",
  "a_dari_template": 0,
  "no_urut": 1,
  "rombongan_belajar_id": "...",
  "mata_pelajaran_id": 123,
  "soft_delete": 0,
  "updater_id": "<pengguna_id Dapodik>"
}
```

### Payload Nilai
```json
{
  "nilai_id": "<uuid>",
  "id_evaluasi": "<id_evaluasi_dapodik>",
  "anggota_rombel_id": "...",
  "nilai_kognitif_angka": 85.0,
  "soft_delete": 0,
  "updater_id": "<pengguna_id Dapodik>"
}
```

### Aturan idempotensi
- TP dengan `id_evaluasi_dapodik` tidak dikirim ulang.
- Nilai dengan `nilai_id_dapodik` tidak dikirim ulang.
- Nilai akhir yang dikirim: buat Matev "Nilai Akhir" sekali, simpan `id_evaluasi_dapodik` di baris `nilais`.
- Jika API mengembalikan `success = false`, data **tidak** ditandai terkirim.
- `updater_id` diambil dari `getPengguna`; jika gagal, memakai UUID acak (akan ditolak Dapodik, bukan dipalsukan sebagai sukses).
- Siswa tanpa `anggota_rombel_id` dilewati.
- Pembelajaran tanpa `pembelajaran_id_dapodik`/mapel yang tidak cocok dilewati dan dilaporkan.

### Risiko
- Kirim nilai berjalan **sinkron** di request HTTP; data besar bisa timeout.
- Belum ada preview/dry-run sebelum mengirim.
- Belum ada log audit permanen selain kolom ID Dapodik.

## 9. Pengguna & role

### Generate akun (`DataPenggunaController@generate`)
- Guru yang dibuat hanya GTK yang **benar-benar mengajar** (`whereHas('pembelajarans')`).
- Akun guru untuk GTK non-pengajar yang terlanjur ada akan dilepas dan dihapus.
- Username: `nip` → `nuptk` → `guru{id}`, ditambah suffix `_{id}` jika bentrok.
- Siswa: `nisn` → `nis` → `siswa{id}`.
- Password awal = username.
- Email dummy: `{username}@erapor.local` / `@siswa.erapor.local`.

### Role yang direncanakan
| Role | Akses yang diharapkan (belum diterapkan) |
|---|---|
| `admin` | Semua menu administrasi & referensi |
| `guru` | TP & input nilai mapel yang diajar |
| `walas` | Absensi, catatan, kenaikan, ekskul kelas yang diampu |
| `siswa` | Melihat rapor sendiri (belum ada halaman) |

**Saat ini semua role bisa mengakses semua rute yang login.**

## 10. Backup & restore

- **SQLite**: backup = copy file database; restore = timpa file database.
- **PostgreSQL**: backup via `pg_dump -F p`, restore via `psql -f`.
- Binary dicari di `PG_BIN_PATH` (opsional), lalu PATH sistem.
- Password dikirim lewat env `PGPASSWORD`.
- Timeout proses 300 detik.
- `session('backup_done')` dipakai untuk checklist dashboard (bukan bukti backup valid).

## 11. Dashboard

`DashboardController` menampilkan statistik dan checklist 20 item. Beberapa checklist bersifat heuristik, bukan status resmi:

| Item | Cara menentukan |
|---|---|
| Koneksi webservice | ada `koneksi_dapodiks` dengan key & npsn |
| Ambil data | ada `dapodik_sekolah_id` atau siswa & rombel > 0 |
| Tambah user admin | jumlah admin > 1 |
| Generate user | ada user role guru/walas/siswa |
| Kepala sekolah | `sekolahs.kepala_sekolah` terisi |
| Mapping mapel | ada mapping dengan kelompok |
| Backup | `session('backup_done')` |
| Kirim nilai | ada `nilais.nilai_id_dapodik` |

`online` di statistik **hardcode `1`**, bukan hitungan nyata.

## 12. Aturan yang perlu dikonfirmasi ke Yudis

1. Apakah sub **PAK Kristen khusus tingkat 4** memang perilaku e-Rapor asli atau bug? — *terkonfirmasi muncul pada data asli; masih menunggu keputusan.*
2. Apakah `input_nilai_buka` seharusnya benar-benar mengunci input?
3. Bagaimana aturan role final (guru hanya mapel sendiri? walas hanya kelas sendiri?).
4. Apakah nilai `pts`/`pas` perlu masuk perhitungan rapor?
5. Apakah P5 wajib untuk jenjang SD ini, dan format rapor P5 seperti apa?
6. Target database produksi: SQLite atau PostgreSQL?
7. Apakah aplikasi harus melayani lebih dari satu sekolah dalam satu instalasi?
8. Apakah singkatan **Bahasa Inggris = `BI`** (sama dengan Bahasa Indonesia) memang disengaja di e-Rapor asli?
