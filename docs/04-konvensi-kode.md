# 04 — Konvensi Kode

Tujuan: menjaga kode tetap konsisten dengan gaya yang sudah ada, meminimalkan konflik saat kolaborasi, dan memudahkan review.

## 1. Bahasa dan penamaan

- **Kode & nama teknis**: bahasa Inggris mengikuti Laravel (`Controller`, `index`, `store`, `update`, `destroy`).
- **Domain & UI**: bahasa Indonesia (`siswa`, `rombel`, `pembelajaran`, `nilai`, `walas`).
- **Tabel**: plural bahasa Indonesia (`siswas`, `rombels`, `pembelajarans`, `nilais`).
- **Rute**: kebab-case (`/data-pengguna`, `/tujuan-pembelajaran`, `/cetak-rapor`).
- **Nama rute**: `{modul}.{aksi}` (`guru.index`, `nilai.store`, `mapping-mapel.destroy`).
- **Variabel domain** di controller/view boleh bahasa Indonesia (`$rombels`, `$siswas`, `$nilais`).
- **Method private** di controller: camelCase (`syncPesertaDidik`, `buildLegerData`).

## 2. Pola controller

Gunakan pola yang sudah ada:

```php
public function index(Request $request)
{
    $rombels = Rombel::orderBy('tingkat')->orderBy('nama')->get();
    $rombelId = $request->get('rombel_id');
    $siswas = $rombelId ? Siswa::where('rombel_id', $rombelId)->orderBy('nama')->get() : collect();

    return view('walas.absensi', compact('rombels', 'rombelId', 'siswas'));
}

public function store(Request $request)
{
    $data = $request->validate([
        'rombel_id' => 'required|exists:rombels,id',
        'semester' => 'required|string',
        'rows' => 'required|array',
    ]);

    // ... simpan

    return back()->with('success', 'Data disimpan.');
}
```

Aturan:
- Validasi dilakukan di controller (belum memakai FormRequest) agar konsisten dengan kode lama.
- Selalu gunakan `updateOrCreate` untuk data berulang per siswa/periode.
- Gunakan `back()->with('success', ...)` atau redirect ke route yang relevan.
- Gunakan `back()->withErrors([...])` untuk kegagalan yang bisa ditampilkan layout.
- Jangan menaruh HTML di controller.
- Query berat: gunakan eager loading (`with`) — hindari query di dalam loop baru.

## 3. Model

- Model baru mengikuti pola yang ada: `protected $guarded = [];` atau `$fillable` eksplisit untuk model sensitif.
- Cast tanggal/boolean/array dideklarasikan di `casts()`.
- Relasi diberi nama deskriptif: `pembelajarans()`, `tujuanPembelajarans()`, `waliKelas()`.
- Accessor memakai atribut baru (`getNamaLengkapAttribute`).
- Jika menambah model domain baru, lengkapi relasi dan update [02-model-data.md](02-model-data.md).

## 4. Blade

- Semua halaman memakai `@extends('layouts.app')` + `@section('content')`.
- Judul halaman boleh memakai `@section('title', '...')` bila layout mendukung; saat ini layout memakai `$title ?? config(...)`.
- Form wajib `@csrf`; method PUT/DELETE pakai `@method('PUT')` / `@method('DELETE')`.
- Tabel daftar memakai kelas `table table-sm table-bordered table-striped erapor-dt align-middle` agar mendapat toolbar otomatis.
- Tombol aksi konsisten: `btn btn-sm` + ikon Bootstrap/Boxicons.
- Flash message sudah ditangani layout; jangan duplikasi alert di view.
- Jangan menambah CSS inline baru di view jika bisa masuk ke `public/assets/css/erapor.css` atau `@push('styles')`.
- JS khusus halaman diletakkan di `@push('scripts')`.

## 5. JavaScript

- `public/assets/js/erapor.js` menangani sidebar, tema, dan tabel `erapor-dt`.
- Jangan menambah library DataTables/jQuery baru tanpa diskusi; fitur tabel sudah diimplementasikan manual.
- Untuk halaman butuh grafik, lihat pola di `resources/views/monitoring/grafik_nilai.blade.php` (`@push('scripts')`).
- Gunakan `fetch` bawaan bila perlu AJAX; belum ada axios di runtime UI.

## 6. Upload file

- Semua upload memakai disk `public` (`Storage::disk('public')`).
- Path disimpan relatif di database (`foto-siswa/{id}.jpg`, `uploads/ttd_wali/{id}.jpg`).
- Tampilan memakai `asset('storage/' . $path)`.
- Validasi gambar: `image|mimes:jpg,jpeg,png|max:2048` (foto siswa) atau `max:1024` (logo/TTD).
- Hapus file lama sebelum menyimpan file baru.
- **Wajib** `php artisan storage:link` di setiap environment.

## 7. Migrasi

- Nama file: `YYYY_MM_DD_HHMMSS_deskripsi_singkat.php`.
- Satu migrasi = satu perubahan logis.
- Selalu sediakan `down()`.
- Jangan mengubah migrasi yang sudah pernah dijalankan; buat migrasi baru.
- Untuk kolom baru pada tabel sensitif, pertimbangkan nullable + backfill.
- Index/unique baru: beri nama eksplisit agar mudah di-rollback.
- Setelah migrasi, update kamus data di `docs/02-model-data.md`.

## 8. Konfigurasi & branding

- Branding aplikasi di `config/erapor.php` dan `.env` (`ERAPOR_APP_TITLE`, `ERAPOR_VERSION`, dll).
- Jangan hardcode nama aplikasi/versi di view; gunakan `config('erapor.*')`.
- Kredensial Dapodik disimpan di database (`koneksi_dapodiks`), bukan `.env`.

## 9. Keamanan

- Selalu gunakan validasi server-side; jangan mengandalkan atribut HTML.
- Jangan menaruh token/kredensial di log atau pesan error.
- Gunakan `{{ }}` (escaped) di Blade; hindari `{!! !!}` kecuali untuk HTML tepercaya.
- Untuk perubahan berikutnya, tambahkan otorisasi role (lihat roadmap P0).
- Jangan menambah `$guarded = []` pada model baru yang menerima input sensitif; gunakan `$fillable`.

## 10. Git & commit

Format commit yang disarankan (Conventional Commits, bahasa Indonesia/Inggris konsisten):

```
feat(nilai): tambah validasi rentang 0-100
fix(auth): tolak login akun nonaktif
docs(arsitektur): perbarui alur kirim dapodik
refactor(leger): pindahkan query ke eager loading
test(dapodik): tambah feature test sinkron sekolah
chore(deps): perbarui laravel
```

Aturan:
- Commit kecil dan fokus.
- Jangan campur refactor besar dengan perubahan perilaku.
- Sertakan migrasi dan update dokumen dalam commit/PR yang sama.
- Jangan commit `.env`, `database/*.sqlite`, `storage/`, `vendor/`, `node_modules/`, hasil upload.

## 11. Hal yang harus dihindari

- Menambah logika bisnis baru di dalam Blade.
- Menyalin query yang sama berulang tanpa helper/eager loading.
- Mengubah `routes/web.php` dan `layouts/app.blade.php` secara besar tanpa koordinasi (keduanya titik konflik utama).
- Menghapus kolom/tabel yang masih direferensikan model atau view.
- Mengubah format respons Dapodik tanpa mengetes mode "Tes Koneksi" dan "Ambil Semua Data".

## 12. Gaya menulis dokumentasi dan komentar

Dokumen dan komentar dibaca manusia, jadi tulis seperti orang menjelaskan ke rekan kerja, bukan seperti laporan otomatis.

Dokumentasi:

- Tulis alasan di samping fakta. "Dipakai `updateOrCreate` karena data per siswa bisa dikirim berulang" lebih berguna daripada daftar method.
- Pakai kalimat biasa untuk menjelaskan, tabel hanya kalau memang membandingkan banyak data.
- Hindari tanda hubung panjang (em dash), emoji, dan penekanan tebal di hampir setiap baris. Kalau semua ditebalkan, tidak ada yang menonjol.
- Jangan pakai istilah pemasaran seperti "living document", "seamless", atau "robust". Sebut apa adanya.
- Data sekolah, NPSN, nama guru, dan nama siswa disamarkan. Angka statistik boleh asli.
- Satu dokumen satu topik. Kalau mulai melebar, pecah jadi file baru dan tautkan dari `README.md`.

Komentar kode:

- Komentar menjelaskan kenapa, bukan mengulang apa yang sudah terlihat dari kode. `// ambil nilai akhir` di atas `Nilai::where('jenis','akhir')` tidak menambah apa pun.
- Tulis komentar saat ada aturan aneh, workaround, atau batasan dari Dapodik.
- Bahasa Indonesia untuk komentar, konsisten dalam satu file.
- Jangan pakai komentar pembatas bergaya banner, emoji, atau tanda seru berlebihan.
- Nama method dan variabel yang jelas lebih baik daripada komentar panjang.
