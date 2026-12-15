# Catatan Uji Lapangan

Dokumen ini mencatat hasil uji aplikasi dengan data Dapodik sungguhan. Bedanya dengan dokumen lain: isinya bukan pembacaan kode, tapi kejadian saat aplikasi dipakai.

Nama sekolah, NPSN, ID Dapodik, dan nama orang sengaja disamarkan karena repo ini bisa diakses publik. Angka dan struktur datanya tetap asli supaya temuan bisa dipercaya.

## Uji 10 Desember 2026: sinkronisasi pertama

Pengujian dilakukan di database SQLite lokal dengan PHP 8.2.12, aplikasi masih di kondisi awal tanpa perubahan kode. Web Service Dapodik berjalan di `http://127.0.0.1:5774` dan semester yang dipakai `20261`.

Menu Ambil Data Dapodik dijalankan dengan mode "Ambil Semua Data" dan berhasil:

> Ambil semua data berhasil. Sekolah: SDN Contoh Rejosari; Guru: 12; Rombel: 11; Siswa: 200; Pembelajaran: 24; Ekskul: 3.

Setelah itu isi tabel dicek langsung. Hasilnya:

| Tabel | Jumlah | Catatan |
|---|---|---|
| `sekolahs` | 2 | satu data valid, satu baris kosong dari seeder |
| `gurus` | 12 | semua punya `ptk_id` |
| `rombels` | 11 | 8 kelas reguler, 3 rombel ekstrakurikuler |
| `siswas` | 200 | 20 sampai 33 siswa per kelas, tidak ada yang tanpa rombel |
| `pembelajarans` | 24 | 3 per kelas, semua punya ID Dapodik |
| `mata_pelajarans` | 19 | sesuai daftar mapel standar |
| `sub_pembelajarans` | 60 | hasil pemecahan mapel Guru Kelas dan PAI |
| `ekstrakurikulers` | 3 | Pramuka, Samroh, Al-Banjari |
| `users` | 1 | baru akun administrator |
| `kelompok_mapels` | 0 | belum diisi |
| `mapping_mapels` | 0 | belum diisi |
| `tanggal_rapors` | 0 | belum diisi |
| `tujuan_pembelajarans` | 0 | belum diisi |
| `nilais` | 0 | belum ada nilai |

Data sekolah yang masuk: nama SDN Contoh Rejosari, NPSN `20xxxxxx`, ID Dapodik `00000000-0000-0000-0000-000000000000`, kepala sekolah inisial S. L., jenjang SD.

Kelas yang terbentuk:

| ID | Nama | Tingkat | Fase |
|---|---|---|---|
| 1 | Kelas 1 | 1 | A |
| 2 | Kelas 2 | 2 | A |
| 3 | Kelas 3 a | 3 | B |
| 4 | Kelas 3 b | 3 | B |
| 5 | Kelas 4 | 4 | B |
| 6 | Kelas 5 a | 5 | C |
| 7 | Kelas 5 b | 5 | C |
| 8 | Kelas 6 | 6 | C |

Sinkronisasi intinya berjalan benar. Sekolah, guru, rombel, siswa, pembelajaran, mapel, sub-pembelajaran, dan ekskul terisi lengkap dengan ID Dapodik. Masalah yang muncul di bawah ini soal kualitas data dan tampilan, bukan kegagalan proses ambil data.

## Temuan

### 1. Rombel ekstrakurikuler ikut muncul sebagai kelas

Tabel `rombels` berisi 11 baris, padahal kelas reguler cuma 8. Tiga baris sisanya adalah rombel ekstrakurikuler dengan `tingkat = 0`:

| ID | Nama | `jenis_rombel` |
|---|---|---|
| 9 | Samroh | `Ekstrakurikuler` |
| 10 | Al - Banjari | `Ekstrakurikuler` |
| 11 | Pramuka | `Ekstrakurikuler` |

Hampir semua halaman mengambil daftar kelas dengan `Rombel::orderBy('tingkat')->orderBy('nama')->get()` tanpa filter. Akibatnya tiga rombel itu ikut masuk ke pilihan kelas di modul absensi, catatan wali, kenaikan, nilai, nilai ekskul, leger, cetak rapor, pelengkap rapor, statistik, grafik, foto siswa, dan pengaturan logo/TTD. Dashboard juga menghitung 11 rombel, bukan 8.

Dua tempat sudah benar karena menyaring jenis rombel: `PembelajaranController` dan `MappingMapelController`.

Perbaikannya cukup membuat scope `Rombel::reguler()` yang menyaring `jenis_rombel` reguler dan `tingkat` 1 sampai 6, lalu dipakai di semua dropdown dan statistik. Rombel ekstrakurikuler tetap disimpan karena dibutuhkan modul nilai ekskul.

### 2. Ada baris sekolah kosong

`DatabaseSeeder` membuat satu baris sekolah tanpa nama dan NPSN sebagai kondisi awal. Setelah sinkron, jadinya ada dua baris:

| ID | Nama | NPSN | `dapodik_sekolah_id` |
|---|---|---|---|
| 1 | kosong | kosong | kosong |
| 2 | SDN Contoh Rejosari | `20xxxxxx` | terisi |

Halaman login aman karena hanya menampilkan sekolah yang punya `dapodik_sekolah_id`. Tapi `PelengkapRaporController` memakai `Sekolah::first()` tanpa cadangan, jadi halaman itu membaca baris kosong. Halaman lain memakai pola `Sekolah::find(session('sekolah_id')) ?? Sekolah::first()`, aman selama session masih berisi sekolah yang benar, tapi bisa salah setelah session habis.

Sebaiknya seeder tidak membuat sekolah kosong, atau baris tanpa `dapodik_sekolah_id` dibersihkan setelah sinkron. Fallback `Sekolah::first()` juga perlu diganti helper yang mengutamakan sekolah aktif.

### 3. Singkatan mapel BI dipakai dua kali

Bahasa Indonesia dan Bahasa Inggris sama-sama disingkat `BI`:

| ID | Nama | Singkatan | ID Dapodik |
|---|---|---|---|
| 13 | Bahasa Indonesia | `BI` | `300110000` |
| 14 | Bahasa Inggris | `BI` | `999800702` |

Akibatnya daftar sub-pembelajaran Guru Kelas di tingkat 3 ke atas menampilkan `BI` dua kali, dan pembaca awam tidak bisa membedakan keduanya. Perlu dipastikan dulu apakah e-Rapor asli memang begitu. Kalau tidak, singkatan Bahasa Inggris bisa diganti `BING`.

### 4. Aturan sub-pembelajaran terbukti di data nyata

Hasil sinkron sesuai dengan aturan yang ditulis di `03-aturan-bisnis.md`:

| Pembelajaran | Sub yang terbentuk |
|---|---|
| Guru Kelas tingkat 1 dan 2 | BJ, PPDK, BI, MU, SB |
| Guru Kelas tingkat 3 sampai 6 | BJ, PPDK, BI, MU, SB, Bahasa Inggris, IPAS |
| Guru Kelas tingkat 4 | ditambah PAK Kristen |
| Pendidikan Agama Islam | BTQ |

Dua hal yang masih menunggu jawaban Yudis: apakah PAK Kristen hanya di tingkat 4 memang perilaku e-Rapor asli, dan apakah singkatan BI ganda juga terjadi di sana.

Perlu diingat juga, hanya 3 mapel per kelas yang tersimpan di tabel `pembelajarans` (Guru Kelas, PJOK, PAI). Itu normal. Mapel lain muncul sebagai sub-pembelajaran dari Guru Kelas, dan nilainya tetap disimpan di pembelajaran induk. Nanti mapping rapor yang memecahnya jadi baris mapel di rapor.

### 5. URL Dapodik default menyebabkan cURL error 7

Ini terjadi sebelum sinkronisasi berhasil. Modal Tambah Koneksi mengisi alamat dengan `localhost` tanpa port, sementara `DapodikService` hanya menambahkan `http://` kalau belum ada skema. Port `5774` tidak pernah ditambahkan, jadi request diarahkan ke port 80 yang tertutup dan muncul `cURL error 7`.

Perbaikannya: default form jadi `http://localhost:5774`, normalisasi URL di backend (tambah skema dan port kalau belum ada), lalu bedakan pesan error antara koneksi gagal, token salah, dan NPSN tidak ditemukan.

## Tindak lanjut

| Temuan | Item roadmap | Status |
|---|---|---|
| Rombel ekskul ikut jadi kelas | S16 / P1-7 | Belum |
| Baris sekolah kosong | S17 / P1-7 | Belum |
| Singkatan BI dobel | S18 / P1-7 | Belum |
| Sub-pembelajaran tingkat 4 | pertanyaan terbuka §12 | Menunggu Yudis |
| URL Dapodik default | S19 / P1-8 | Belum |

## Setelah ini

Urutan yang belum dikerjakan di aplikasi: generate akun guru dan siswa, isi kelompok mapel A sampai F, isi mapping mapel per tingkat, isi tanggal rapor, unggah logo dan TTD, susun TP, lalu input nilai, cetak leger dan rapor, terakhir kirim ke Dapodik.
