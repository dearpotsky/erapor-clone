<?php

namespace App\Http\Controllers;

use App\Models\KelompokMapel;
use App\Models\MappingMapel;
use App\Models\MataPelajaran;
use App\Models\Pembelajaran;
use App\Models\Rombel;
use Illuminate\Http\Request;

class MappingMapelController extends Controller
{
    private const KURIKULUM = ['10111' => 'Kurikulum SD Merdeka', '2013' => 'Kurikulum 2013'];

    public function index(Request $request)
    {
        $kurikulum = $request->get('kurikulum');
        $tingkat = $request->get('tingkat');

        $this->ensureKelompok();

        $mappings = collect();
        if ($kurikulum && $tingkat) {
            $mappings = MappingMapel::with('kelompokMapel')
                ->where('kurikulum', $kurikulum)
                ->where('tingkat', $tingkat)
                ->orderBy('id')
                ->get();

            if ($mappings->isEmpty()) {
                $this->buatMappingDefault($kurikulum, (int) $tingkat);
                $mappings = MappingMapel::with('kelompokMapel')
                    ->where('kurikulum', $kurikulum)
                    ->where('tingkat', $tingkat)
                    ->orderBy('id')
                    ->get();
            }
        }

        $kelompoks = KelompokMapel::orderBy('urutan')->get();
        $kurikulumOptions = self::KURIKULUM;
        $tingkatOptions = Rombel::whereIn('jenis_rombel', ['Reguler', 'Kelas', 'Kelas Reguler'])
            ->whereNotNull('tingkat')
            ->distinct()
            ->orderBy('tingkat')
            ->pluck('tingkat');

        return view('referensi.mapping_mapel', compact(
            'kurikulum', 'tingkat', 'mappings', 'kelompoks', 'kurikulumOptions', 'tingkatOptions'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kurikulum' => 'required|string',
            'tingkat' => 'required|integer',
        ]);

        foreach ($request->input('map', []) as $id => $row) {
            $mapping = MappingMapel::where('id', $id)
                ->where('kurikulum', $data['kurikulum'])
                ->where('tingkat', $data['tingkat'])
                ->first();
            if (!$mapping) continue;

            $mapping->update([
                'nama_lokal' => $row['nama_lokal'] ?? $mapping->nama_lokal,
                'kelompok_mapel_id' => !empty($row['kelompok']) ? (int) $row['kelompok'] : null,
                'urutan' => isset($row['urutan']) && is_numeric($row['urutan']) ? (int) $row['urutan'] : $mapping->urutan,
            ]);
        }

        return back()->with('success', 'Perubahan mapping mapel rapor disimpan.');
    }

    public function destroy(Request $request, MappingMapel $mappingMapel)
    {
        $kurikulum = $mappingMapel->kurikulum;
        $tingkat = $mappingMapel->tingkat;
        $mappingMapel->delete();

        return redirect()
            ->route('mapping-mapel.index', ['kurikulum' => $kurikulum, 'tingkat' => $tingkat])
            ->with('success', 'Mapping mapel dihapus.');
    }

    private function ensureKelompok(): void
    {
        if (!KelompokMapel::where('kode', 'X')->exists()) {
            KelompokMapel::create(['kode' => 'X', 'nama' => 'Tanpa Kelompok', 'is_aktif' => true, 'urutan' => 0]);
        }
    }

    /**
     * Daftar mapel rapor untuk satu tingkat mengikuti pembelajaran/sub pembelajaran
     * yang benar-benar diajarkan, sama seperti e-Rapor asli.
     */
    private function buatMappingDefault(string $kurikulum, int $tingkat): void
    {
        $mapelIds = [];

        $pembelajarans = Pembelajaran::with(['rombel', 'mataPelajaran', 'subPembelajarans'])
            ->whereHas('rombel', fn ($q) => $q->where('tingkat', $tingkat))
            ->get();

        foreach ($pembelajarans as $p) {
            $nama = $p->mataPelajaran->nama ?? '';
            if ($nama !== 'Guru Kelas SD/MI/SLB' && $p->mata_pelajaran_id) {
                $mapelIds[$p->mata_pelajaran_id] = true;
            }
            foreach ($p->subPembelajarans as $sub) {
                if ($sub->mata_pelajaran_id) $mapelIds[$sub->mata_pelajaran_id] = true;
            }
        }

        $mapels = MataPelajaran::whereIn('id', array_keys($mapelIds))->get()->keyBy('nama');

        $punyaPak = $mapels->has('Pendidikan Agama Kristen dan Budi Pekerti');
        $punyaBing = $mapels->has('Bahasa Inggris');
        $punyaIpas = $mapels->has('Ilmu Pengetahuan Alam dan Sosial (IPAS)');
        $punyaBtq = $mapels->has("Baca Tulis Al-Qur'an");
        $punyaBj = $mapels->has('Bahasa Jawa');

        // Urutan tampil mengikuti e-Rapor (B. Inggris tampil setelah B. Indonesia).
        $tampil = [
            'Pendidikan Agama Islam dan Budi Pekerti',
            $punyaPak ? 'Pendidikan Agama Kristen dan Budi Pekerti' : null,
            'Pendidikan Pancasila dan Kewarganegaraan',
            'Bahasa Indonesia',
            $punyaBing ? 'Bahasa Inggris' : null,
            'Matematika (Umum)',
            $punyaIpas ? 'Ilmu Pengetahuan Alam dan Sosial (IPAS)' : null,
            'Pendidikan Jasmani, Olahraga, dan Kesehatan',
            'Seni Budaya',
            $punyaBtq ? "Baca Tulis Al-Qur'an" : null,
            $punyaBj ? 'Bahasa Jawa' : null,
        ];

        // Nomor urut rapor mengikuti urutan baku e-Rapor (B. Inggris setelah Seni Budaya).
        $urutBaku = array_values(array_filter([
            'Pendidikan Agama Islam dan Budi Pekerti',
            $punyaPak ? 'Pendidikan Agama Kristen dan Budi Pekerti' : null,
            'Pendidikan Pancasila dan Kewarganegaraan',
            'Bahasa Indonesia',
            'Matematika (Umum)',
            $punyaIpas ? 'Ilmu Pengetahuan Alam dan Sosial (IPAS)' : null,
            'Pendidikan Jasmani, Olahraga, dan Kesehatan',
            'Seni Budaya',
            $punyaBing ? 'Bahasa Inggris' : null,
            $punyaBtq ? "Baca Tulis Al-Qur'an" : null,
            $punyaBj ? 'Bahasa Jawa' : null,
        ]));

        $kelompokA = KelompokMapel::where('kode', 'A')->first();
        $kelompokB = KelompokMapel::where('kode', 'B')->first();

        foreach (array_values(array_filter($tampil)) as $nama) {
            $mapel = $mapels->get($nama);
            if (!$mapel) continue;

            $urutan = array_search($nama, $urutBaku, true);
            $urutan = $urutan === false ? 99 : $urutan + 1;
            $kelompok = in_array($nama, ["Baca Tulis Al-Qur'an", 'Bahasa Jawa'], true) ? $kelompokB : $kelompokA;

            MappingMapel::create([
                'kurikulum' => $kurikulum,
                'tingkat' => $tingkat,
                'mata_pelajaran_id' => $mapel->id,
                'nama_lokal' => $mapel->nama,
                'kelompok_mapel_id' => $kelompok?->id,
                'urutan' => $urutan,
            ]);
        }
    }
}
