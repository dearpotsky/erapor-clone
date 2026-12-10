# 07 — Catatan Verifikasi Lapangan

Dokumen ini mencatat hasil uji nyata aplikasi terhadap data Dapodik asli, beserta temuan yang **hanya terlihat setelah sinkronisasi**. Berbeda dengan dokumen lain yang berbasis pembacaan kode, isi dokumen ini adalah bukti empiris.

> Cara pakai: setiap kali menjalankan uji end-to-end (sinkron Dapodik, cetak rapor, kirim nilai), tambahkan entri baru dengan tanggal, lingkungan, dan temuan. Jangan hapus entri lama; beri status tindak lanjut.

## Entri 1 — Sinkronisasi pertama (10 Desember 2026)

### Lingkungan uji

| Item | Nilai |
|---|---|
| Aplikasi | `erapor-clone` (branch `main`, belum ada perubahan kode) |
| Tanggal | 10 Desember 2026 |
| Database | SQLite lokal (`database/database.sqlite`) |
| PHP | 8.2.12 |
| Web Service Dapodik | `http://127.0.0.1:5774` (Dapodik lokal berjalan) |
| Semester | `20261` |

### Hasil "Ambil Semua Data"

Pesan aplikasi:

> Ambil semua data berhasil. Sekolah: SDN TOYANING I REJOSO; Guru: 12; Rombel: 11; Siswa: 200; Pembelajaran: 24; Ekskul: 3.

Verifikasi langsung ke database:

| Tabel | Jumlah | Keterangan |
|---|---|---|
| `sekolahs` | **2** | 1 baris valid + 1 baris placeholder kosong dari seeder (lihat V2) |
| `gurus` | 12 | semua memiliki `ptk_id` |
| `rombels` | **11** | 8 rombel reguler + 3 rombel ekstrakurikuler (lihat V1) |
| `siswas` | 200 | 20–33 siswa per kelas, tidak ada `rombel_id` kosong |
| `pembelajarans` | 24 | 3 per kelas: GKS, PJODK, PAIDBP; semua punya `pembelajaran_id_dapodik` |
| `mata_pelajarans` | 19 | sesuai 19 mapel standar di `03-aturan-bisnis.md` |
| `sub_pembelajarans` | 60 | hasil ekspansi GKS/PAI (lihat V4) |
| `ekstrakurikulers` | 3 | Pramuka, Samroh, Al-Banjari |
| `users` | 1 | hanya `administrator`; akun guru/siswa belum di-generate |
| `kelompok_mapels` | 0 | belum diisi |
| `mapping_mapels` | 0 | belum diisi |
| `tanggal_rapors` | 0 | belum diisi |
| `tujuan_pembelajarans` | 0 | belum diisi |
| `nilais` | 0 | belum ada penilaian |

Detail sekolah hasil sinkron:

- Nama: **SDN TOYANING I REJOSO**
- NPSN: `20519260`
- `dapodik_sekolah_id`: `801f1fb7-8c18-e111-aba7-d17328c6ef35`
- Kepala sekolah: **Sri Lestari**
- Jenjang: `SD`

Detail rombel reguler:

| ID | Nama | Tingkat | Fase | Wali Kelas (ID guru) |
|---|---|---|---|---|
| 1 | Kelas 1 | 1 | A | 1 |
| 2 | Kelas 2 | 2 | A | 2 |
| 3 | Kelas 3 a | 3 | B | 4 |
| 4 | Kelas 3 b | 3 | B | 9 |
| 5 | Kelas 4 | 4 | B | 3 |
| 6 | Kelas 5 a | 5 | C | 12 |
| 7 | Kelas 5 b | 5 | C | 8 |
| 8 | Kelas 6 | 6 | C | 5 |

### Kesimpulan

Sinkronisasi inti **berhasil dan konsisten**: sekolah, guru, rombel, siswa, pembelajaran, mapel, sub-pembelajaran, dan ekskul terisi dengan ID Dapodik yang benar. Temuan di bawah ini adalah masalah kualitas data/tampilan, bukan kegagalan sinkronisasi.

## Temuan

### V1 — Rombel ekstrakurikuler ikut tampil sebagai kelas

**Bukti:** tabel `rombels` berisi 11 baris, 3 di antaranya:

| ID | Nama | `jenis_rombel` | `tingkat` |
|---|---|---|---|
| 9 | Samroh | `Ekstrakurikuler` | 0 |
| 10 | Al - Banjari | `Ekstrakurikuler` | 0 |
| 11 | Pramuka | `Ekstrakurikuler` | 0 |

**Dampak:** hampir semua halaman memakai `Rombel::orderBy('tingkat')->orderBy('nama')->get()` **tanpa filter**, sehingga ketiga rombel ekskul muncul di dropdown kelas pada modul:

`AbsensiController`, `CatatanWalasController`, `CetakRaporController`, `FotoSiswaController`, `GrafikNilaiController`, `KenaikanController`, `LegerController`, `LogoTtdController`, `NilaiController`, `NilaiEkstrakurikulerController`, `PelengkapRaporController`, `PerkembanganNilaiController`, `RombelController`, `SiswaController`, `StatistikNilaiController`, `StatusPenilaianController`.

`PembelajaranController` dan `MappingMapelController` sudah benar karena memfilter `jenis_rombel IN ('Reguler', 'Kelas', 'Kelas Reguler')`.

Selain itu `DashboardController` menghitung `rombel = Rombel::count()` sehingga statistik menampilkan **11**, bukan 8 kelas.

**Rekomendasi:** buat scope `Rombel::reguler()` (filter `jenis_rombel` reguler **dan** `tingkat BETWEEN 1 AND 6`), lalu pakai di seluruh dropdown dan statistik. Rombel ekskul tetap disimpan karena dibutuhkan modul nilai ekstrakurikuler.

**Prioritas:** P1 (mengganggu alur kerja wali kelas dan cetak).

### V2 — Baris sekolah placeholder kosong

**Bukti:** `DatabaseSeeder` membuat `Sekolah::create(['nama' => null, 'npsn' => null, 'jenjang' => 'SD'])` sebagai kondisi awal. Setelah sinkron, terdapat dua baris:

| ID | Nama | NPSN | `dapodik_sekolah_id` |
|---|---|---|---|
| 1 | `null` | `null` | `null` |
| 2 | SDN TOYANING I REJOSO | 20519260 | `801f1fb7-...` |

**Dampak:**

- Login aman karena `AuthController` memfilter `dapodik_sekolah_id` tidak null.
- Namun `PelengkapRaporController` memakai `Sekolah::first()` **tanpa fallback**, sehingga halaman Pelengkap Rapor membaca baris kosong (nama sekolah, kepsek, dan kop rapor bisa tampil kosong).
- `SekolahController`, `LogoTtdController`, dan topbar layout memakai pola `find(session('sekolah_id')) ?? Sekolah::first()`. Selama session berisi sekolah yang benar hasilnya aman, tetapi setelah session berakhir/`sekolah_id` kosong, fallback-nya menunjuk baris kosong.
- `CetakRaporController` relatif aman karena memakai `$siswa->rombel->sekolah` dan semua rombel memang menunjuk `sekolah_id = 2`.

**Rekomendasi:** seed tanpa membuat baris sekolah kosong, atau hapus baris tanpa `dapodik_sekolah_id` saat sinkron. Ganti semua `Sekolah::first()` dengan helper `Sekolah::aktif()` yang mengutamakan `session('sekolah_id')` lalu sekolah tersinkron.

**Prioritas:** P1.

### V3 — Singkatan mapel `BI` ganda

**Bukti:** `mata_pelajarans` memiliki dua baris dengan `nama_singkat = 'BI'`:

| ID | Nama | Singkatan | ID Dapodik |
|---|---|---|---|
| 13 | Bahasa Indonesia | `BI` | `300110000` |
| 14 | Bahasa Inggris | `BI` | `999800702` |

**Dampak:** tabel dan cetakan yang memakai singkatan menjadi ambigu; pada daftar sub-pembelajaran GKS tingkat ≥ 3 muncul `BI` dua kali.

**Rekomendasi:** ubah singkatan Bahasa Inggris menjadi `BING` (dan pastikan tidak bentrok), lalu selaraskan data hasil sinkron. Konfirmasi dulu apakah e-Rapor asli memang memakai `BI` untuk keduanya.

**Prioritas:** P2 (kosmetik, tetapi membingungkan).

### V4 — Perilaku sub-pembelajaran terkonfirmasi pada data nyata

Data nyata mengonfirmasi aturan di `03-aturan-bisnis.md`:

| Pembelajaran | Sub yang terbentuk |
|---|---|
| GKS tingkat 1–2 | BJ, PPDK, BI, MU, SB |
| GKS tingkat 3–6 | BJ, PPDK, BI, MU, SB, BI (Bahasa Inggris), IPADSI |
| GKS **tingkat 4** | tambahan **PAKDBP** (Pendidikan Agama Kristen) |
| PAI | BTQ |

Dua hal yang perlu dikonfirmasi ke Yudis:

1. Apakah **PAK Kristen hanya di tingkat 4** memang perilaku e-Rapor SD asli, atau bug penambahan sub?
2. Apakah singkatan ganda `BI` (V3) juga terjadi di aplikasi asli?

Selain itu, hanya 3 mapel per kelas yang tersimpan di `pembelajarans` (GKS, PJODK, PAIDBP). Ini **normal**: mapel lain muncul sebagai sub-pembelajaran GKS, dan nilai tetap disimpan pada pembelajaran induk. Mapping rapor nanti yang memecah GKS menjadi baris mapel di rapor.

### V5 — Default URL Dapodik menyebabkan `cURL error 7`

**Bukti:** modal Tambah Koneksi mengisi default `localhost` (tanpa skema/port). `DapodikService` hanya menambahkan `http://` bila belum ada skema, tidak menambahkan port `5774`. Hasilnya request diarahkan ke port 80 yang tertutup.

**Rekomendasi:**

1. Default form menjadi `http://localhost:5774`.
2. Normalisasi URL di backend: tambah skema, tambah port `5774` bila tidak ada port, rapikan trailing slash.
3. Bedakan pesan error: koneksi gagal vs token tidak valid ("Access denied") vs NPSN tidak ditemukan.

**Prioritas:** P1 (sudah terbukti memblokir pengguna baru).

## Tindak lanjut

| Temuan | Item roadmap | Status |
|---|---|---|
| V1 | S16 / P1-7 | Belum |
| V2 | S17 / P1-7 | Belum |
| V3 | S18 / P1-7 | Belum |
| V4 | Pertanyaan terbuka `03-aturan-bisnis.md` §12 | Menunggu konfirmasi Yudis |
| V5 | S19 / P1-8 | Belum |

## Langkah onboarding berikutnya (dari entri ini)

1. Generate akun guru & siswa (menu Data Pengguna).
2. Isi Kelompok Mapel A–F.
3. Isi Mapping Mapel per tingkat.
4. Isi Tanggal Rapor.
5. Unggah Logo/TTD.
6. Susun TP per pembelajaran.
7. Input nilai → cetak leger/rapor → kirim Dapodik.
