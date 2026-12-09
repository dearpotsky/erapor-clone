<?php

use App\Http\Controllers\AmbilDapodikController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupRestoreController;
use App\Http\Controllers\CetakRaporController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataEkstrakurikulerController;
use App\Http\Controllers\DataPenggunaController;
use App\Http\Controllers\FotoSiswaController;
use App\Http\Controllers\GrafikNilaiController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KegiatanKokurikulerController;
use App\Http\Controllers\KelompokKokurikulerController;
use App\Http\Controllers\KelompokMapelController;
use App\Http\Controllers\KirimDapodikController;
use App\Http\Controllers\KoneksiDapodikController;
use App\Http\Controllers\LegerController;
use App\Http\Controllers\LogoTtdController;
use App\Http\Controllers\MappingMapelController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\PelengkapRaporController;
use App\Http\Controllers\PembelajaranController;
use App\Http\Controllers\PerkembanganNilaiController;
use App\Http\Controllers\RombelController;
use App\Http\Controllers\SekolahController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\StatistikNilaiController;
use App\Http\Controllers\StatusPenilaianController;
use App\Http\Controllers\TanggalRaporController;
use App\Http\Controllers\TemaKokurikulerController;
use App\Http\Controllers\TujuanPembelajaranController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\CatatanWalasController;
use App\Http\Controllers\KenaikanController;
use App\Http\Controllers\NilaiEkstrakurikulerController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/toggle-input', [DashboardController::class, 'toggleInput'])->name('dashboard.toggle-input');
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');

    Route::get('/koneksi', [KoneksiDapodikController::class, 'index'])->name('koneksi.index');
    Route::post('/koneksi', [KoneksiDapodikController::class, 'store'])->name('koneksi.store');
    Route::put('/koneksi/{koneksiDapodik}', [KoneksiDapodikController::class, 'update'])->name('koneksi.update');
    Route::delete('/koneksi/{koneksiDapodik}', [KoneksiDapodikController::class, 'destroy'])->name('koneksi.destroy');
    Route::post('/koneksi/tes', [KoneksiDapodikController::class, 'tes'])->name('koneksi.tes');

    Route::get('/ambildapo', [AmbilDapodikController::class, 'index'])->name('ambildapo.index');
    Route::post('/ambildapo', [AmbilDapodikController::class, 'proses'])->name('ambildapo.proses');

    Route::middleware([\App\Http\Middleware\EnsureDapodikSynced::class])->group(function () {
    Route::get('/data-pengguna', [DataPenggunaController::class, 'index'])->name('pengguna.index');
    Route::post('/data-pengguna', [DataPenggunaController::class, 'store'])->name('pengguna.store');
    Route::post('/data-pengguna/generate', [DataPenggunaController::class, 'generate'])->name('pengguna.generate');
    Route::put('/data-pengguna/{user}', [DataPenggunaController::class, 'update'])->name('pengguna.update');
    Route::post('/data-pengguna/{user}/reset-password', [DataPenggunaController::class, 'resetPassword'])->name('pengguna.reset-password');
    Route::post('/data-pengguna/{user}/toggle', [DataPenggunaController::class, 'toggle'])->name('pengguna.toggle');
    Route::delete('/data-pengguna/{user}', [DataPenggunaController::class, 'destroy'])->name('pengguna.destroy');

    // Data Referensi
    Route::get('/data-sekolah', [SekolahController::class, 'index'])->name('sekolah.index');
    // Hanya edit Kepala Sekolah; data identitas sekolah mengikuti Dapodik (tidak bisa diedit manual).
    Route::put('/data-sekolah/{sekolah}', [SekolahController::class, 'updateKs'])->name('sekolah.update-ks');

    Route::get('/data-guru', [GuruController::class, 'index'])->name('guru.index');
    Route::post('/data-guru/bulk', [GuruController::class, 'bulkUpdate'])->name('guru.bulk-update');
    Route::put('/data-guru/{guru}', [GuruController::class, 'update'])->name('guru.update');
    Route::delete('/data-guru/{guru}', [GuruController::class, 'destroy'])->name('guru.destroy');

    Route::get('/data-siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::put('/data-siswa/{siswa}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::delete('/data-siswa/{siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy');

    Route::get('/data-kelas', [RombelController::class, 'index'])->name('rombel.index');
    Route::post('/data-kelas', [RombelController::class, 'store'])->name('rombel.store');
    Route::put('/data-kelas/{rombel}', [RombelController::class, 'update'])->name('rombel.update');
    Route::delete('/data-kelas/{rombel}', [RombelController::class, 'destroy'])->name('rombel.destroy');

    Route::get('/data-mapel', [MataPelajaranController::class, 'index'])->name('mapel.index');
    Route::post('/data-mapel', [MataPelajaranController::class, 'store'])->name('mapel.store');
    Route::post('/data-mapel/bulk', [MataPelajaranController::class, 'bulkUpdate'])->name('mapel.bulk-update');
    Route::put('/data-mapel/{mataPelajaran}', [MataPelajaranController::class, 'update'])->name('mapel.update');
    Route::delete('/data-mapel/{mataPelajaran}', [MataPelajaranController::class, 'destroy'])->name('mapel.destroy');

    Route::get('/data-pembelajaran', [PembelajaranController::class, 'index'])->name('pembelajaran.index');
    Route::post('/data-pembelajaran', [PembelajaranController::class, 'store'])->name('pembelajaran.store');
    Route::put('/data-pembelajaran/{pembelajaran}', [PembelajaranController::class, 'update'])->name('pembelajaran.update');
    Route::delete('/data-pembelajaran/{pembelajaran}', [PembelajaranController::class, 'destroy'])->name('pembelajaran.destroy');
    Route::post('/data-pembelajaran/{pembelajaran}/sub', [PembelajaranController::class, 'storeSub'])->name('pembelajaran.sub.store');
    Route::delete('/data-pembelajaran/sub/{subPembelajaran}', [PembelajaranController::class, 'destroySub'])->name('pembelajaran.sub.destroy');

    Route::get('/data-ekskul', [DataEkstrakurikulerController::class, 'index'])->name('ekskul.index');
    Route::post('/data-ekskul', [DataEkstrakurikulerController::class, 'store'])->name('ekskul.store');
    Route::delete('/data-ekskul/{ekstrakurikuler}', [DataEkstrakurikulerController::class, 'destroy'])->name('ekskul.destroy');

    Route::get('/data-kelompok-mapel', [KelompokMapelController::class, 'index'])->name('kelompok-mapel.index');
    Route::post('/data-kelompok-mapel', [KelompokMapelController::class, 'store'])->name('kelompok-mapel.store');

    Route::get('/map-mapel', [MappingMapelController::class, 'index'])->name('mapping-mapel.index');
    Route::post('/map-mapel', [MappingMapelController::class, 'store'])->name('mapping-mapel.store');
    Route::delete('/map-mapel/{mappingMapel}', [MappingMapelController::class, 'destroy'])->name('mapping-mapel.destroy');

    Route::get('/data-logottd', [LogoTtdController::class, 'index'])->name('logottd.index');
    Route::post('/data-logottd', [LogoTtdController::class, 'store'])->name('logottd.store');
    Route::delete('/data-logottd/field/{field}', [LogoTtdController::class, 'deleteField'])->name('logottd.delete');
    Route::post('/data-logottd/wali/{guru}', [LogoTtdController::class, 'uploadWali'])->name('logottd.wali');
    Route::delete('/data-logottd/wali/{guru}', [LogoTtdController::class, 'deleteWali'])->name('logottd.wali-delete');

    Route::get('/tanggal-rapor', [TanggalRaporController::class, 'index'])->name('tanggal-rapor.index');
    Route::post('/tanggal-rapor', [TanggalRaporController::class, 'store'])->name('tanggal-rapor.store');
    Route::put('/tanggal-rapor/{tanggalRapor}', [TanggalRaporController::class, 'update'])->name('tanggal-rapor.update');
    Route::delete('/tanggal-rapor/{tanggalRapor}', [TanggalRaporController::class, 'destroy'])->name('tanggal-rapor.destroy');

    Route::get('/foto-siswa', [FotoSiswaController::class, 'index'])->name('foto-siswa.index');
    Route::post('/foto-siswa/{siswa}', [FotoSiswaController::class, 'upload'])->name('foto-siswa.upload');
    Route::delete('/foto-siswa/{siswa}', [FotoSiswaController::class, 'reset'])->name('foto-siswa.reset');

    // Kokurikuler
    Route::get('/tema-kokurikuler', [TemaKokurikulerController::class, 'index'])->name('tema-kokurikuler.index');
    Route::post('/tema-kokurikuler', [TemaKokurikulerController::class, 'store'])->name('tema-kokurikuler.store');
    Route::delete('/tema-kokurikuler/{temaKokurikuler}', [TemaKokurikulerController::class, 'destroy'])->name('tema-kokurikuler.destroy');

    Route::get('/data-kokurikuler', [KegiatanKokurikulerController::class, 'index'])->name('kokurikuler.index');
    Route::post('/data-kokurikuler', [KegiatanKokurikulerController::class, 'store'])->name('kokurikuler.store');
    Route::delete('/data-kokurikuler/{kegiatanKokurikuler}', [KegiatanKokurikulerController::class, 'destroy'])->name('kokurikuler.destroy');

    Route::get('/kelompok-kokurikuler', [KelompokKokurikulerController::class, 'index'])->name('kelompok-kokurikuler.index');
    Route::post('/kelompok-kokurikuler', [KelompokKokurikulerController::class, 'store'])->name('kelompok-kokurikuler.store');
    Route::delete('/kelompok-kokurikuler/{kelompokKokurikuler}', [KelompokKokurikulerController::class, 'destroy'])->name('kelompok-kokurikuler.destroy');

    // Penilaian (Guru Mapel)
    Route::get('/tujuan-pembelajaran', [TujuanPembelajaranController::class, 'index'])->name('tujuan-pembelajaran.index');
    Route::post('/tujuan-pembelajaran', [TujuanPembelajaranController::class, 'store'])->name('tujuan-pembelajaran.store');
    Route::post('/tujuan-pembelajaran/import', [TujuanPembelajaranController::class, 'import'])->name('tujuan-pembelajaran.import');
    Route::get('/tujuan-pembelajaran/template', [TujuanPembelajaranController::class, 'template'])->name('tujuan-pembelajaran.template');
    Route::delete('/tujuan-pembelajaran/{tujuanPembelajaran}', [TujuanPembelajaranController::class, 'destroy'])->name('tujuan-pembelajaran.destroy');

    Route::get('/input-nilai', [NilaiController::class, 'index'])->name('nilai.index');
    Route::get('/input-nilai/{pembelajaran}', [NilaiController::class, 'show'])->name('nilai.show');
    Route::post('/input-nilai/{pembelajaran}', [NilaiController::class, 'store'])->name('nilai.store');
    Route::post('/input-nilai/{pembelajaran}/import', [NilaiController::class, 'import'])->name('nilai.import');

    // Wali Kelas
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::get('/catatan-walas', [CatatanWalasController::class, 'index'])->name('catatan-walas.index');
    Route::post('/catatan-walas', [CatatanWalasController::class, 'store'])->name('catatan-walas.store');
    Route::get('/kenaikan', [KenaikanController::class, 'index'])->name('kenaikan.index');
    Route::post('/kenaikan', [KenaikanController::class, 'store'])->name('kenaikan.store');
    Route::get('/nilai-ekskul', [NilaiEkstrakurikulerController::class, 'index'])->name('nilai-ekskul.index');
    Route::post('/nilai-ekskul', [NilaiEkstrakurikulerController::class, 'store'])->name('nilai-ekskul.store');

    // Monitoring / Cetak
    Route::get('/status-penilaian', [StatusPenilaianController::class, 'index'])->name('status-penilaian.index');
    Route::get('/statistik-nilai', [StatistikNilaiController::class, 'index'])->name('statistik-nilai.index');
    Route::get('/perkembangan-nilai', [PerkembanganNilaiController::class, 'index'])->name('perkembangan-nilai.index');
    Route::get('/grafik-nilai', [GrafikNilaiController::class, 'index'])->name('grafik-nilai.index');

    Route::get('/leger', [LegerController::class, 'index'])->name('leger.index');
    Route::get('/leger/download', [LegerController::class, 'download'])->name('leger.download');
    Route::get('/pelengkap-rapor', [PelengkapRaporController::class, 'index'])->name('pelengkap-rapor.index');
    Route::get('/cetak-rapor', [CetakRaporController::class, 'index'])->name('cetak-rapor.index');
    Route::get('/cetak-rapor/{siswa}', [CetakRaporController::class, 'show'])->name('cetak-rapor.show');

    Route::get('/kirim-dapodik', [KirimDapodikController::class, 'index'])->name('kirim-dapodik.index');
    Route::post('/kirim-dapodik/tes', [KirimDapodikController::class, 'tes'])->name('kirim-dapodik.tes');
    Route::post('/kirim-dapodik/matev', [KirimDapodikController::class, 'kirimMatev'])->name('kirim-dapodik.matev');
    Route::post('/kirim-dapodik/nilai', [KirimDapodikController::class, 'kirimNilai'])->name('kirim-dapodik.nilai');

    Route::get('/backup-restore', [BackupRestoreController::class, 'index'])->name('backup-restore.index');
    Route::post('/backup-restore/backup', [BackupRestoreController::class, 'backup'])->name('backup-restore.backup');
    Route::post('/backup-restore/restore', [BackupRestoreController::class, 'restore'])->name('backup-restore.restore');
    });
});
