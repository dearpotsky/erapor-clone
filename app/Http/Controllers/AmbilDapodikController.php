<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use App\Models\Guru;
use App\Models\KoneksiDapodik;
use App\Models\MataPelajaran;
use App\Models\Pembelajaran;
use App\Models\Rombel;
use App\Models\Sekolah;
use App\Models\Siswa;
use App\Models\SubPembelajaran;
use App\Services\DapodikService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AmbilDapodikController extends Controller
{
    public function index()
    {
        $koneksi = KoneksiDapodik::first();
        return view('admin.ambildapo', compact('koneksi'));
    }

    public function proses(Request $request)
    {
        $data = $request->validate([
            'ip_dapodik' => 'required|string',
            'key' => 'nullable|string',
            'npsn' => 'required|string',
            'semester' => 'required|string',
            'proses' => 'required|string',
        ]);

        $service = DapodikService::fromConfig($data['ip_dapodik'], $data['key'] ?? '', $data['npsn']);
        $semester = $data['semester'];

        try {
            if ($data['proses'] === 'Tes Koneksi Dapodik') {
                $sekolah = $service->testConnection();
                // simpan/update koneksi
                KoneksiDapodik::updateOrCreate(
                    ['npsn' => $data['npsn']],
                    ['ip_dapodik' => $data['ip_dapodik'], 'key' => $data['key'] ?? '', 'nama_koneksi' => 'Koneksi e-Rapor']
                );
                return back()->with('success', 'Terhubung dengan Dapodik ' . ($sekolah['nama'] ?? '')); 
            }

            if ($data['proses'] === 'Ambil Semester Saja') {
                $sekolah = $service->testConnection();
                $sekolahModel = $this->syncSekolah($sekolah);
                $this->syncKepalaSekolah($sekolahModel);
                KoneksiDapodik::updateOrCreate(
                    ['npsn' => $data['npsn']],
                    ['ip_dapodik' => $data['ip_dapodik'], 'key' => $data['key'] ?? '', 'nama_koneksi' => 'Koneksi e-Rapor']
                );
                return back()->with('success', 'Sinkron semester/sekolah berhasil. Sekolah: ' . ($sekolah['nama'] ?? '-') . ', Semester: ' . $semester);
            }

            if ($data['proses'] === 'Ambil Semua Data') {
                $result = DB::transaction(function () use ($service, $semester, $data) {
                    $sekolah = $service->testConnection();
                    $sekolahModel = $this->syncSekolah($sekolah);

                    $gtks = $service->getGtk($semester);
                    $guruCount = $this->syncGtks($gtks);
                    $this->syncKepalaSekolah($sekolahModel);

                    $rombels = $service->getRombonganBelajar($semester);
                    $rombelCount = $this->syncRombels($rombels, $sekolahModel, $semester);

                    $peserta = $service->getPesertaDidik($semester);
                    $siswaCount = $this->syncPesertaDidik($peserta, $semester);

                    $mapelCount = $this->syncPembelajaranFromRombels($rombels, $semester);
                    $this->syncMapelStandar();
                    $this->syncSubPembelajaranDefaults();

                    $ekskuls = $service->getEkstrakurikuler($semester);
                    $ekskulCount = $this->syncEkstrakurikuler($ekskuls, $rombels);

                    KoneksiDapodik::updateOrCreate(
                        ['npsn' => $data['npsn']],
                        ['ip_dapodik' => $data['ip_dapodik'], 'key' => $data['key'] ?? '', 'nama_koneksi' => 'Koneksi e-Rapor']
                    );

                    return compact('guruCount', 'rombelCount', 'siswaCount', 'mapelCount', 'ekskulCount') + ['nama' => $sekolah['nama'] ?? '-'];
                });

                return back()->with('success', "Ambil semua data berhasil. Sekolah: {$result['nama']}; Guru: {$result['guruCount']}; Rombel: {$result['rombelCount']}; Siswa: {$result['siswaCount']}; Pembelajaran: {$result['mapelCount']}; Ekskul: {$result['ekskulCount']}.");
            }

            return back()->withErrors(['proses' => 'Proses tidak dikenal.']);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['dapodik' => 'Gagal: ' . $e->getMessage()]);
        }
    }

    private function syncSekolah(array $row): Sekolah
    {
        $payload = [
            'dapodik_sekolah_id' => $row['sekolah_id'] ?? null,
            'nama' => $row['nama'] ?? null,
            'npsn' => $row['npsn'] ?? null,
            'nss' => $row['nss'] ?? null,
            'alamat' => $row['alamat_jalan'] ?? null,
            'kode_pos' => $row['kode_pos'] ?? null,
            'kelurahan' => $row['desa_kelurahan'] ?? null,
            'kecamatan' => $row['kecamatan'] ?? null,
            'kabupaten' => $row['kabupaten_kota'] ?? null,
            'provinsi' => $row['provinsi'] ?? null,
            'telepon' => $row['nomor_telepon'] ?? null,
            'email' => $row['email'] ?? null,
            'website' => $row['website'] ?? null,
            'jenjang' => $row['bentuk_pendidikan_id_str'] ?? 'SD',
        ];

        $sekolah = null;
        if (!empty($row['sekolah_id'])) {
            $sekolah = Sekolah::where('dapodik_sekolah_id', $row['sekolah_id'])->first();
        }
        if (!$sekolah && !empty($row['npsn'])) {
            $sekolah = Sekolah::where('npsn', $row['npsn'])->first();
        }
        if ($sekolah) {
            $sekolah->update($payload);
        } else {
            $sekolah = Sekolah::create($payload);
        }

        $this->hapusSekolahKosong($sekolah);

        return $sekolah;
    }

    /**
     * Seeder versi lama membuat satu baris sekolah tanpa nama/NPSN. Baris itu
     * bisa menangkap Sekolah::first() dan membuat kop rapor kosong.
     */
    private function hapusSekolahKosong(Sekolah $sekolah): void
    {
        Sekolah::where('id', '<>', $sekolah->id)
            ->whereNull('dapodik_sekolah_id')
            ->whereNull('npsn')
            ->whereNull('nama')
            ->delete();
    }

    private function syncKepalaSekolah(Sekolah $sekolah): void
    {
        $ks = Guru::whereRaw("LOWER(jenis_ptk) LIKE ?", ['%kepala sekolah%'])->first();
        if (!$ks) return;
        $sekolah->update([
            'kepala_sekolah' => $ks->nama_lengkap,
            'nip_kepala_sekolah' => $ks->nip,
        ]);
    }

    private function syncGtks(array $rows): int
    {
        $count = 0;
        foreach ($rows as $row) {
            $ptkId = $row['ptk_id'] ?? null;
            $nama = trim(($row['nama'] ?? ''));
            if ($nama === '') continue;

            $payload = [
                'ptk_id' => $ptkId,
                'ptk_terdaftar_id' => $row['ptk_terdaftar_id'] ?? null,
                'nama' => $nama,
                'nip' => $row['nip'] ?? null,
                'nuptk' => $row['nuptk'] ?? null,
                'nik' => $row['nik'] ?? null,
                'jenis_kelamin' => in_array($row['jenis_kelamin'] ?? '', ['L', 'P']) ? $row['jenis_kelamin'] : null,
                'tempat_lahir' => $row['tempat_lahir'] ?? null,
                'tanggal_lahir' => !empty($row['tanggal_lahir']) ? substr($row['tanggal_lahir'], 0, 10) : null,
                'jenis_ptk' => $row['jenis_ptk_id_str'] ?? null,
                'is_aktif' => true,
            ];

            $guru = null;
            if ($ptkId) $guru = Guru::where('ptk_id', $ptkId)->first();
            if (!$guru && !empty($row['nuptk'])) $guru = Guru::where('nuptk', $row['nuptk'])->first();
            if (!$guru && !empty($row['nip'])) $guru = Guru::where('nip', $row['nip'])->first();
            if (!$guru) $guru = Guru::where('nama', $nama)->first();

            if ($guru) $guru->update($payload);
            else Guru::create($payload);
            $count++;
        }
        return $count;
    }

    private function syncRombels(array $rows, Sekolah $sekolah, string $semester): int
    {
        $count = 0;
        foreach ($rows as $row) {
            $rombelId = $row['rombongan_belajar_id'] ?? null;
            $nama = $row['nama'] ?? null;
            if (!$nama) continue;
            $wali = null;
            if (!empty($row['ptk_id'])) {
                $wali = Guru::where('ptk_id', $row['ptk_id'])->first();
            }
            $jenisRombel = $row['jenis_rombel_str'] ?? 'Kelas';
            if ($jenisRombel === 'Kelas') $jenisRombel = 'Reguler';

            $payload = [
                'rombongan_belajar_id' => $rombelId,
                'sekolah_id' => $sekolah->id,
                'wali_kelas_id' => $wali?->id,
                'ptk_id' => $row['ptk_id'] ?? null,
                'nama' => $nama,
                'jenis_rombel' => $jenisRombel,
                'tingkat' => is_numeric($row['tingkat_pendidikan_id'] ?? null) ? (int) $row['tingkat_pendidikan_id'] : null,
                'fase' => $this->faseForTingkat($row['tingkat_pendidikan_id'] ?? null),
                'kurikulum' => $row['kurikulum_id_str'] ?? null,
                'semester' => $semester,
            ];

            $rombel = null;
            if ($rombelId) $rombel = Rombel::where('rombongan_belajar_id', $rombelId)->first();
            if (!$rombel) $rombel = Rombel::where('nama', $nama)->where('semester', $semester)->first();
            if ($rombel) $rombel->update($payload);
            else Rombel::create($payload);
            $count++;
        }
        return $count;
    }

    private function syncPesertaDidik(array $rows, string $semester): int
    {
        $count = 0;
        foreach ($rows as $row) {
            $pdId = $row['peserta_didik_id'] ?? null;
            $nama = trim($row['nama'] ?? '');
            if ($nama === '') continue;

            $rombel = null;
            if (!empty($row['rombongan_belajar_id'])) {
                $rombel = Rombel::where('rombongan_belajar_id', $row['rombongan_belajar_id'])->first();
            }
            if (!$rombel && !empty($row['nama_rombel'])) {
                $rombel = Rombel::where('nama', $row['nama_rombel'])->where('semester', $semester)->first();
            }

            $payload = [
                'peserta_didik_id' => $pdId,
                'anggota_rombel_id' => $row['anggota_rombel_id'] ?? null,
                'rombel_id' => $rombel?->id,
                'tingkat' => is_numeric($row['tingkat_pendidikan_id'] ?? null) ? (int) $row['tingkat_pendidikan_id'] : null,
                'nama' => $nama,
                'nis' => $row['nipd'] ?? null,
                'nisn' => $row['nisn'] ?? null,
                'nik' => $row['nik'] ?? null,
                'jenis_kelamin' => in_array($row['jenis_kelamin'] ?? '', ['L', 'P']) ? $row['jenis_kelamin'] : null,
                'tempat_lahir' => $row['tempat_lahir'] ?? null,
                'tanggal_lahir' => !empty($row['tanggal_lahir']) ? substr($row['tanggal_lahir'], 0, 10) : null,
                'agama' => $row['agama_id_str'] ?? null,
                'alamat' => $row['alamat_jalan'] ?? null,
                'nama_ayah' => $row['nama_ayah'] ?? null,
                'nama_ibu' => $row['nama_ibu'] ?? null,
                'nama_wali' => $row['nama_wali'] ?? null,
                'telepon' => $row['nomor_telepon_seluler'] ?? $row['nomor_telepon_rumah'] ?? null,
                'status' => 'aktif',
            ];

            $siswa = null;
            if ($pdId) $siswa = Siswa::where('peserta_didik_id', $pdId)->first();
            if (!$siswa && !empty($row['nisn'])) $siswa = Siswa::where('nisn', $row['nisn'])->first();
            if (!$siswa && !empty($row['nipd'])) $siswa = Siswa::where('nis', $row['nipd'])->where('nama', $nama)->first();
            if ($siswa) $siswa->update($payload);
            else Siswa::create($payload);
            $count++;
        }
        return $count;
    }

    private function syncPembelajaranFromRombels(array $rombels, string $semester): int
    {
        $count = 0;
        foreach ($rombels as $rom) {
            $rombel = null;
            if (!empty($rom['rombongan_belajar_id'])) {
                $rombel = Rombel::where('rombongan_belajar_id', $rom['rombongan_belajar_id'])->first();
            }
            if (!$rombel) continue;
            $pembelajarans = $rom['pembelajaran'] ?? [];
            if (!is_array($pembelajarans)) continue;
            foreach ($pembelajarans as $p) {
                $mapelNama = $p['nama_mata_pelajaran'] ?? $p['mata_pelajaran_id_str'] ?? null;
                if (!$mapelNama) continue;
                $mapelIdDapodik = isset($p['mata_pelajaran_id']) ? (string) $p['mata_pelajaran_id'] : null;

                $mapel = null;
                if ($mapelIdDapodik) $mapel = MataPelajaran::where('mata_pelajaran_id_dapodik', $mapelIdDapodik)->first();
                if (!$mapel) $mapel = MataPelajaran::where('nama', $mapelNama)->first();
                if (!$mapel) {
                    $mapel = MataPelajaran::create([
                        'mata_pelajaran_id_dapodik' => $mapelIdDapodik,
                        'nama' => $mapelNama,
                        'nama_singkat' => $this->singkat($mapelNama),
                        'urutan' => $this->urutanMapel($mapelNama) ?? ((int) (MataPelajaran::max('urutan') ?? 0) + 1),
                        'is_aktif' => true,
                    ]);
                } else {
                    $upd = [];
                    if ($mapelIdDapodik && !$mapel->mata_pelajaran_id_dapodik) $upd['mata_pelajaran_id_dapodik'] = $mapelIdDapodik;
                    if ($mapel->urutan === null) $upd['urutan'] = $this->urutanMapel($mapelNama) ?? ((int) (MataPelajaran::max('urutan') ?? 0) + 1);
                    if (!empty($upd)) $mapel->update($upd);
                }

                $guru = null;
                if (!empty($p['ptk_id'])) $guru = Guru::where('ptk_id', $p['ptk_id'])->first();

                $pembelajaranId = $p['pembelajaran_id'] ?? null;
                $payload = [
                    'pembelajaran_id_dapodik' => $pembelajaranId,
                    'rombel_id' => $rombel->id,
                    'mata_pelajaran_id' => $mapel->id,
                    'guru_id' => $guru?->id,
                    'ptk_id' => $p['ptk_id'] ?? null,
                    'semester' => $semester,
                ];

                $existing = null;
                if ($pembelajaranId) $existing = Pembelajaran::where('pembelajaran_id_dapodik', $pembelajaranId)->first();
                if (!$existing) $existing = Pembelajaran::where('rombel_id', $rombel->id)->where('mata_pelajaran_id', $mapel->id)->where('semester', $semester)->first();
                if ($existing) $existing->update($payload);
                else Pembelajaran::create($payload);
                $count++;
            }
        }
        return $count;
    }

    /**
     * Pastikan daftar mata pelajaran referensi SD sama persis dengan e-Rapor asli.
     * Asli menyimpan 19 mapel hasil tarikan Dapodik; daftar lengkap 5.544 mapel
     * hanya dipakai sebagai pilihan saat menambah mapel lokal.
     */
    private function syncMapelStandar(): int
    {
        $standar = [
            ['id' => '100000000', 'nama' => "Baca Tulis Al-Qur'an", 'singkat' => 'BTQ', 'urutan' => 1, 'alias' => []],
            ['id' => '100011070', 'nama' => 'Pendidikan Agama Islam dan Budi Pekerti', 'singkat' => 'PAIDBP', 'urutan' => 2, 'alias' => []],
            ['id' => '100012050', 'nama' => 'Pendidikan Agama Kristen dan Budi Pekerti', 'singkat' => 'PAKDBP', 'urutan' => 3, 'alias' => []],
            ['id' => '100013050', 'nama' => 'Pendidikan Agama Katholik dan Budi Pekerti', 'singkat' => 'PAKDBP', 'urutan' => 4, 'alias' => []],
            ['id' => '100014140', 'nama' => 'Pendidikan Agama Buddha dan Budi Pekerti', 'singkat' => 'PABDBP', 'urutan' => 5, 'alias' => []],
            ['id' => '100015010', 'nama' => 'Pendidikan Agama Hindu dan Budi Pekerti', 'singkat' => 'PAHDBP', 'urutan' => 6, 'alias' => ['Pendidikan Agama Hindu dan Budi Pekerti']],
            ['id' => '100016060', 'nama' => 'Pendidikan Agama Konghuchu dan Budi Pekerti', 'singkat' => 'PAKDBP', 'urutan' => 7, 'alias' => []],
            ['id' => '100017070', 'nama' => 'Pendidikan Kepercayaan terhadap Tuhan YME dan Budi Pekerti', 'singkat' => 'PKTTYDBP', 'urutan' => 8, 'alias' => []],
            ['id' => '300310000', 'nama' => 'Bahasa Jawa', 'singkat' => 'BJ', 'urutan' => 9, 'alias' => []],
            ['id' => '200010000', 'nama' => 'Pendidikan Pancasila dan Kewarganegaraan', 'singkat' => 'PPDK', 'urutan' => 10, 'alias' => ['Pendidikan Pancasila']],
            ['id' => '300110000', 'nama' => 'Bahasa Indonesia', 'singkat' => 'BI', 'urutan' => 11, 'alias' => []],
            ['id' => '999800702', 'nama' => 'Bahasa Inggris', 'singkat' => 'BING', 'urutan' => 12, 'alias' => []],
            ['id' => '300311900', 'nama' => 'Muatan Lokal Bahasa Daerah', 'singkat' => 'MLBD', 'urutan' => 13, 'alias' => []],
            ['id' => '300312900', 'nama' => 'Muatan Lokal Potensi Daerah', 'singkat' => 'MLPD', 'urutan' => 14, 'alias' => []],
            ['id' => '400200000', 'nama' => 'Guru Kelas SD/MI/SLB', 'singkat' => 'GKS', 'urutan' => 15, 'alias' => []],
            ['id' => '999800709', 'nama' => 'Matematika (Umum)', 'singkat' => 'MU', 'urutan' => 16, 'alias' => ['Matematika']],
            ['id' => '401100000', 'nama' => 'Ilmu Pengetahuan Alam dan Sosial (IPAS)', 'singkat' => 'IPADSI', 'urutan' => 17, 'alias' => ['Ilmu Pengetahuan Alam (IPA)', 'Ilmu Pengetahuan Alam dan Sosial', 'IPA']],
            ['id' => '500010000', 'nama' => 'Pendidikan Jasmani, Olahraga, dan Kesehatan', 'singkat' => 'PJODK', 'urutan' => 18, 'alias' => []],
            ['id' => '999800512', 'nama' => 'Seni Budaya', 'singkat' => 'SB', 'urutan' => 19, 'alias' => []],
        ];

        $count = 0;
        foreach ($standar as $m) {
            $mapel = MataPelajaran::where('mata_pelajaran_id_dapodik', $m['id'])->first()
                ?? MataPelajaran::where('nama', $m['nama'])->first();
            if (!$mapel && !empty($m['alias'])) {
                $mapel = MataPelajaran::whereIn('nama', $m['alias'])->first();
            }
            if ($mapel) {
                $mapel->update([
                    'mata_pelajaran_id_dapodik' => $m['id'],
                    'nama' => $m['nama'],
                    'nama_singkat' => $m['singkat'],
                    'urutan' => $m['urutan'],
                    'is_aktif' => true,
                ]);
            } else {
                MataPelajaran::create([
                    'mata_pelajaran_id_dapodik' => $m['id'],
                    'nama' => $m['nama'],
                    'nama_singkat' => $m['singkat'],
                    'urutan' => $m['urutan'],
                    'is_aktif' => true,
                ]);
                $count++;
            }
        }
        return $count;
    }

    /**
     * Sub pembelajaran mengikuti perilaku e-Rapor: mapel "Guru Kelas SD/MI/SLB"
     * dipecah menjadi mapel-mapel yang diraporkan, PAI memiliki sub BTQ, dan
     * PJOK tidak memiliki sub.
     */
    private function syncSubPembelajaranDefaults(): int
    {
        $mapel = MataPelajaran::pluck('id', 'nama');
        $count = 0;

        foreach (Pembelajaran::with(['rombel', 'mataPelajaran'])->get() as $p) {
            $nama = $p->mataPelajaran->nama ?? null;
            $tingkat = (int) ($p->rombel->tingkat ?? 0);
            $subs = [];

            if ($nama === 'Guru Kelas SD/MI/SLB') {
                $subs = [
                    ['Bahasa Jawa', 1],
                    ['Pendidikan Pancasila dan Kewarganegaraan', 2],
                    ['Bahasa Indonesia', 3],
                    ['Matematika (Umum)', 5],
                    ['Seni Budaya', 7],
                ];
                if ($tingkat >= 3) {
                    $subs[] = ['Bahasa Inggris', 4];
                    $subs[] = ['Ilmu Pengetahuan Alam dan Sosial (IPAS)', 6];
                }
                if ($tingkat === 4) {
                    $subs[] = ['Pendidikan Agama Kristen dan Budi Pekerti', 0];
                }
            } elseif ($nama === 'Pendidikan Agama Islam dan Budi Pekerti') {
                if ($tingkat !== 6) {
                    $subs = [["Baca Tulis Al-Qur'an", 1]];
                }
            }

            foreach ($subs as [$subNama, $urutan]) {
                if (empty($mapel[$subNama])) continue;
                SubPembelajaran::firstOrCreate(
                    ['pembelajaran_id' => $p->id, 'mata_pelajaran_id' => $mapel[$subNama]],
                    ['urutan' => $urutan]
                );
                $count++;
            }
        }

        return $count;
    }

    private function syncEkstrakurikuler(array $rows, array $rombels = []): int
    {
        $count = 0;
        foreach ($rows as $row) {
            $nama = $row['nama_ekstrakurikuler'] ?? $row['nama'] ?? null;
            if (!$nama) continue;
            $id = $row['id_ekskul'] ?? $row['ekstrakurikuler_id'] ?? null;
            $guru = null;
            if (!empty($row['ptk_id'])) $guru = Guru::where('ptk_id', $row['ptk_id'])->first();
            $payload = [
                'ekstrakurikuler_id_dapodik' => $id,
                'nama' => $nama,
                'guru_id' => $guru?->id,
                'is_aktif' => true,
            ];
            $existing = null;
            if ($id) $existing = Ekstrakurikuler::where('ekstrakurikuler_id_dapodik', $id)->first();
            if (!$existing) $existing = Ekstrakurikuler::where('nama', $nama)->first();
            if ($existing) $existing->update($payload);
            else Ekstrakurikuler::create($payload);
            $count++;
        }

        // Fallback: beberapa Dapodik tidak mengembalikan getEkskul, tapi rombel ekskul ada.
        foreach ($rombels as $rom) {
            $jenis = $rom['jenis_rombel_str'] ?? '';
            if (!in_array($jenis, ['Ekstrakurikuler', 'Ekskul'])) continue;
            $nama = $rom['nama'] ?? null;
            if (!$nama) continue;
            $id = $rom['rombongan_belajar_id'] ?? null;
            $guru = null;
            if (!empty($rom['ptk_id'])) $guru = Guru::where('ptk_id', $rom['ptk_id'])->first();
            $payload = [
                'ekstrakurikuler_id_dapodik' => $id,
                'nama' => $nama,
                'guru_id' => $guru?->id,
                'is_aktif' => true,
            ];
            $existing = null;
            if ($id) $existing = Ekstrakurikuler::where('ekstrakurikuler_id_dapodik', $id)->first();
            if (!$existing) $existing = Ekstrakurikuler::where('nama', $nama)->first();
            if ($existing) $existing->update($payload);
            else Ekstrakurikuler::create($payload);
            $count++;
        }

        return $count;
    }

    private function faseForTingkat($tingkat): ?string
    {
        $t = (int) $tingkat;
        return match (true) {
            $t >= 1 && $t <= 2 => 'A',
            $t >= 3 && $t <= 4 => 'B',
            $t >= 5 && $t <= 6 => 'C',
            default => null,
        };
    }

    private function singkat(string $nama): string
    {
        $map = [
            'Pendidikan Agama Islam dan Budi Pekerti' => 'PAIBP',
            'Pendidikan Pancasila' => 'Pancasila',
            'Bahasa Indonesia' => 'B.Indo',
            'Matematika' => 'MTK',
            'Ilmu Pengetahuan Alam dan Sosial' => 'IPAS',
            'Pendidikan Jasmani, Olahraga, dan Kesehatan' => 'PJOK',
            'Seni Budaya' => 'Seni',
            'Bahasa Inggris' => 'B.Ing',
            'Bahasa Jawa' => 'B.Jawa',
            'Muatan Lokal' => 'Mulok',
        ];
        return $map[$nama] ?? mb_substr($nama, 0, 20);
    }

    private function urutanMapel(string $nama): ?int
    {
        $order = [
            'Pendidikan Agama Islam dan Budi Pekerti' => 1,
            'Pendidikan Agama Kristen dan Budi Pekerti' => 1,
            'Pendidikan Agama Katolik dan Budi Pekerti' => 1,
            'Pendidikan Agama Hindu dan Budi Pekerti' => 1,
            'Pendidikan Agama Buddha dan Budi Pekerti' => 1,
            'Pendidikan Agama Khonghucu dan Budi Pekerti' => 1,
            'Pendidikan Pancasila' => 2,
            'Bahasa Indonesia' => 3,
            'Matematika' => 4,
            'Ilmu Pengetahuan Alam dan Sosial' => 5,
            'Pendidikan Jasmani, Olahraga, dan Kesehatan' => 6,
            'Seni Budaya' => 7,
            'Seni Rupa' => 7,
            'Seni Musik' => 7,
            'Seni Tari' => 7,
            'Seni Teater' => 7,
            'Bahasa Inggris' => 8,
            'Bahasa Jawa' => 9,
        ];
        return $order[$nama] ?? null;
    }
}
