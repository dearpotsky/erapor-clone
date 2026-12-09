<?php

namespace App\Http\Controllers;

use App\Models\KoneksiDapodik;
use App\Models\Nilai;
use App\Models\Pembelajaran;
use App\Services\DapodikService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KirimDapodikController extends Controller
{
    public function index()
    {
        $koneksi = KoneksiDapodik::first();
        $stats = [
            'pembelajaran' => Pembelajaran::count(),
            'nilai' => Nilai::count(),
            'nilai_akhir' => Nilai::where('jenis','akhir')->count(),
            'matev' => \App\Models\TujuanPembelajaran::count(),
        ];
        return view('admin.kirim_dapodik', compact('koneksi','stats'));
    }

    public function tes(Request $request)
    {
        $koneksi = KoneksiDapodik::first();
        $ip = $request->input('ip_dapodik', $koneksi->ip_dapodik ?? 'http://localhost:5774');
        $key = $request->input('key', $koneksi->key ?? '');
        $npsn = $request->input('npsn', $koneksi->npsn ?? '');
        if (!$npsn) return back()->withErrors(['koneksi' => 'NPSN belum diisi.']);
        try {
            $sekolah = DapodikService::fromConfig($ip, $key, $npsn)->testConnection();
            return back()->with('success', 'Terhubung dengan Dapodik ' . ($sekolah['nama'] ?? '') . '.');
        } catch (\Throwable $e) {
            return back()->withErrors(['koneksi' => 'Gagal konek: ' . $e->getMessage()]);
        }
    }

    public function kirimMatev(Request $request)
    {
        $service = $this->service($request);
        $semester = $request->input('semester', session('semester','20261'));
        try {
            $result = $this->sendMatevRapor($service, $semester);
            $msg = "Kirim Matev selesai: {$result['sent']} TP dikirim, {$result['skipped']} dilewati.";
            if (!empty($result['failed'])) $msg .= ' Gagal: ' . implode('; ', array_slice($result['failed'],0,5));
            return back()->with('success', $msg);
        } catch (\Throwable $e) {
            return back()->withErrors(['kirim' => 'Gagal Kirim Matev: ' . $e->getMessage()]);
        }
    }

    public function kirimNilai(Request $request)
    {
        $service = $this->service($request);
        $semester = $request->input('semester', session('semester','20261'));
        try {
            $matev = $this->sendMatevRapor($service, $semester);
            $sent = 0; $skipped = 0; $failed = [];

            $pembelajarans = Pembelajaran::with(['rombel','mataPelajaran','guru','tujuanPembelajarans'])->get();
            $updaterId = $this->getUpdaterId($service, $semester);
            $map = $this->dapodikPembelajaranMap($service, $semester);

            foreach ($pembelajarans as $p) {
                $siswas = \App\Models\Siswa::where('rombel_id', $p->rombel_id)->orderBy('nama')->get();
                foreach ($siswas as $s) {
                    if (empty($s->anggota_rombel_id)) { $skipped++; continue; }
                    // Nilai akhir per pembelajaran per siswa (opsional, diisi di menu Nilai Akhir).
                    $akhir = Nilai::where('pembelajaran_id',$p->id)->where('siswa_id',$s->id)->where('jenis','akhir')->whereNotNull('nilai')->first();
                    if ($akhir && empty($akhir->nilai_id_dapodik)) {
                        $pid = $p->pembelajaran_id_dapodik;
                        $d = $pid ? ($map[$pid] ?? null) : null;
                        $rombelId = $d['rombongan_belajar_id'] ?? $p->rombel->rombongan_belajar_id ?? null;
                        $mataPelajaranId = $d['mata_pelajaran_id'] ?? (is_numeric($p->mataPelajaran->mata_pelajaran_id_dapodik ?? null) ? (int)$p->mataPelajaran->mata_pelajaran_id_dapodik : null);
                        if ($rombelId && $mataPelajaranId) {
                            $idEvaluasi = $akhir->id_evaluasi_dapodik ?: (string) Str::uuid();
                            try {
                                if (empty($akhir->id_evaluasi_dapodik)) {
                                    $matevPayload = [
                                        'id_evaluasi' => $idEvaluasi,
                                        'nm_mata_evaluasi' => 'Nilai Akhir',
                                        'a_dari_template' => 0,
                                        'no_urut' => $p->tujuanPembelajarans->count() + 1,
                                        'rombongan_belajar_id' => $rombelId,
                                        'mata_pelajaran_id' => (int)$mataPelajaranId,
                                        'soft_delete' => 0,
                                        'updater_id' => $updaterId,
                                    ];
                                    $matevRes = $service->post('postMatevRapor', $matevPayload, ['semester_id'=>$semester]);
                                    if ($matevRes['success'] ?? false) $akhir->id_evaluasi_dapodik = $idEvaluasi;
                                }
                                if (!empty($akhir->id_evaluasi_dapodik)) {
                                    $nilaiId = (string) Str::uuid();
                                    $payload = [
                                        'nilai_id' => $nilaiId,
                                        'id_evaluasi' => $akhir->id_evaluasi_dapodik,
                                        'anggota_rombel_id' => $s->anggota_rombel_id,
                                        'nilai_kognitif_angka' => (float) $akhir->nilai,
                                        'soft_delete' => 0,
                                        'updater_id' => $updaterId,
                                    ];
                                    $res = $service->post('postNilai', $payload, ['semester_id'=>$semester,'table'=>'nilai_rapor']);
                                    if ($res['success'] ?? false) {
                                        $akhir->update(['nilai_id_dapodik'=>$nilaiId,'id_evaluasi_dapodik'=>$akhir->id_evaluasi_dapodik]);
                                        $sent++;
                                    } else { $failed[] = ($s->nama ?? 'Siswa') . ' / Nilai Akhir: ' . ($res['message'] ?? 'gagal'); }
                                }
                            } catch (\Throwable $e) { $failed[] = ($s->nama ?? 'Siswa') . ' / Nilai Akhir: ' . $e->getMessage(); }
                        } else { $skipped++; }
                    }

                    $tps = $p->tujuanPembelajarans->whereNotNull('id_evaluasi_dapodik')->sortBy('urutan');
                    foreach ($tps as $tp) {
                        $n = Nilai::where('pembelajaran_id',$p->id)
                            ->where('siswa_id',$s->id)
                            ->where('tujuan_pembelajaran_id',$tp->id)
                            ->where('jenis','sumatif')
                            ->whereNotNull('nilai')
                            ->first();
                        if (!$n) { $skipped++; continue; }
                        if (!empty($n->nilai_id_dapodik)) { $skipped++; continue; }

                        $nilaiId = (string) Str::uuid();
                        $payload = [
                            'nilai_id' => $nilaiId,
                            'id_evaluasi' => $tp->id_evaluasi_dapodik,
                            'anggota_rombel_id' => $s->anggota_rombel_id,
                            'nilai_kognitif_angka' => (float) $n->nilai,
                            'soft_delete' => 0,
                            'updater_id' => $updaterId,
                        ];
                        try {
                            $res = $service->post('postNilai', $payload, ['semester_id'=>$semester,'table'=>'nilai_rapor']);
                            if (!($res['success'] ?? false)) {
                                $failed[] = ($s->nama ?? 'Siswa') . ' / ' . ($tp->kode_tp ?: $tp->deskripsi) . ': ' . ($res['message'] ?? 'gagal');
                                continue;
                            }
                            $n->update(['nilai_id_dapodik' => $nilaiId]);
                            $sent++;
                        } catch (\Throwable $e) {
                            $failed[] = ($s->nama ?? 'Siswa') . ': ' . $e->getMessage();
                        }
                    }
                }
            }
            $msg = "Kirim Nilai selesai: {$sent} nilai TP dikirim, {$skipped} dilewati." . ($matev['sent'] ? " Matev +{$matev['sent']}." : '');
            if (!empty($failed)) $msg .= ' Gagal: ' . implode('; ', array_slice($failed,0,5));
            return back()->with('success', $msg);
        } catch (\Throwable $e) {
            return back()->withErrors(['kirim' => 'Gagal Kirim Nilai: ' . $e->getMessage()]);
        }
    }

    private function sendMatevRapor(DapodikService $service, string $semester): array
    {
        $sent = 0; $skipped = 0; $failed = [];
        $pembelajarans = Pembelajaran::with(['rombel','mataPelajaran','guru','tujuanPembelajarans'])->get();
        $map = $this->dapodikPembelajaranMap($service, $semester);
        $updaterId = $this->getUpdaterId($service, $semester);

        foreach ($pembelajarans as $p) {
            $pid = $p->pembelajaran_id_dapodik;
            $d = $pid ? ($map[$pid] ?? null) : null;
            if (empty($p->tujuanPembelajarans)) { $skipped += 0; continue; }

            $rombelId = $d['rombongan_belajar_id'] ?? $p->rombel->rombongan_belajar_id ?? null;
            $mataPelajaranId = $d['mata_pelajaran_id'] ?? (is_numeric($p->mataPelajaran->mata_pelajaran_id_dapodik ?? null) ? (int)$p->mataPelajaran->mata_pelajaran_id_dapodik : null);
            if (!$rombelId || !$mataPelajaranId) {
                $failed[] = ($p->mataPelajaran->nama ?? 'Pembelajaran') . ': ID Dapodik pembelajaran/mapel tidak cocok.';
                $skipped += $p->tujuanPembelajarans->count();
                continue;
            }

            foreach ($p->tujuanPembelajarans as $tp) {
                if (!empty($tp->id_evaluasi_dapodik)) { $skipped++; continue; }
                $idEvaluasi = (string) Str::uuid();
                $nama = trim(($tp->kode_tp ? $tp->kode_tp . ' ' : '') . $tp->deskripsi);
                $payload = [
                    'id_evaluasi' => $idEvaluasi,
                    'nm_mata_evaluasi' => mb_substr($nama, 0, 500),
                    'a_dari_template' => 0,
                    'no_urut' => (int)($tp->urutan ?: 1),
                    'rombongan_belajar_id' => $rombelId,
                    'mata_pelajaran_id' => (int)$mataPelajaranId,
                    'soft_delete' => 0,
                    'updater_id' => $updaterId,
                ];
                try {
                    $res = $service->post('postMatevRapor', $payload, ['semester_id'=>$semester]);
                    if (!($res['success'] ?? false)) {
                        $failed[] = ($tp->kode_tp ?: $tp->deskripsi) . ': ' . ($res['message'] ?? 'gagal');
                        continue;
                    }
                    // Jika API menyatakan tidak ada perubahan, baris sudah ada; tetap simpan ID lokal.
                    $tp->update(['id_evaluasi_dapodik' => $idEvaluasi]);
                    $sent++;
                } catch (\Throwable $e) { $failed[] = $e->getMessage(); }
            }
        }
        return compact('sent','skipped','failed');
    }

    private function dapodikPembelajaranMap(DapodikService $service, string $semester): array
    {
        $map = [];
        try {
            $rombels = $service->getRombonganBelajar($semester);
            foreach ($rombels as $rombel) {
                foreach (($rombel['pembelajaran'] ?? []) as $p) {
                    if (!empty($p['pembelajaran_id'])) {
                        $p['rombongan_belajar_id'] = $p['rombongan_belajar_id'] ?? $rombel['rombongan_belajar_id'] ?? null;
                        $map[$p['pembelajaran_id']] = $p;
                    }
                }
            }
        } catch (\Throwable $e) { /* lokal fallback tetap dicoba */ }
        return $map;
    }

    private function getUpdaterId(DapodikService $service, string $semester): string
    {
        try {
            $users = $service->getPengguna($semester);
            foreach ($users as $u) {
                if (!empty($u['pengguna_id'])) return (string)$u['pengguna_id'];
            }
        } catch (\Throwable $e) {}
        return (string) Str::uuid(); // akan ditolak Dapodik bila tidak valid, tidak dipalsukan sebagai sukses
    }

    private function service(Request $request): DapodikService
    {
        $koneksi = KoneksiDapodik::first();
        $ip = $request->input('ip_dapodik', $koneksi->ip_dapodik ?? 'http://localhost:5774');
        $key = $request->input('key', $koneksi->key ?? '');
        $npsn = $request->input('npsn', $koneksi->npsn ?? '');
        if (!$npsn) throw new \RuntimeException('NPSN belum diisi.');
        return DapodikService::fromConfig($ip, $key, $npsn);
    }
}
