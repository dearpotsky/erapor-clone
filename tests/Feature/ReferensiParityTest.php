<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\MappingMapel;
use App\Models\MataPelajaran;
use App\Models\Pembelajaran;
use App\Models\Rombel;
use App\Models\Sekolah;
use App\Models\SubPembelajaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReferensiParityTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Rombel $rombel;
    private array $mapel = [];

    protected function setUp(): void
    {
        parent::setUp();

        $sekolah = Sekolah::create([
            'nama' => 'SDN UJI',
            'npsn' => '12345678',
            'jenjang' => 'SD',
            'dapodik_sekolah_id' => 'sekolah-uji',
            'kepala_sekolah' => 'Kepala Uji',
            'nip_kepala_sekolah' => '198001012000011001',
        ]);

        $this->user = User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
            'is_aktif' => true,
        ]);

        $guru = Guru::create([
            'nama' => 'Guru Uji',
            'nip' => '198001012000011001',
            'jenis_ptk' => 'Guru',
            'jenis_kelamin' => 'L',
        ]);

        $this->rombel = Rombel::create([
            'sekolah_id' => $sekolah->id,
            'wali_kelas_id' => $guru->id,
            'nama' => 'Kelas 1',
            'jenis_rombel' => 'Reguler',
            'tingkat' => 1,
            'kurikulum' => 'Kurikulum SD Merdeka',
        ]);

        $daftar = [
            ["Baca Tulis Al-Qur'an", 'BTQ'],
            ['Pendidikan Agama Islam dan Budi Pekerti', 'PAIDBP'],
            ['Pendidikan Pancasila dan Kewarganegaraan', 'PPDK'],
            ['Bahasa Indonesia', 'BI'],
            ['Matematika (Umum)', 'MU'],
            ['Guru Kelas SD/MI/SLB', 'GKS'],
            ['Pendidikan Jasmani, Olahraga, dan Kesehatan', 'PJODK'],
            ['Seni Budaya', 'SB'],
            ['Bahasa Jawa', 'BJ'],
        ];

        foreach ($daftar as $i => [$nama, $singkat]) {
            $this->mapel[$nama] = MataPelajaran::create([
                'nama' => $nama,
                'nama_singkat' => $singkat,
                'urutan' => $i + 1,
                'is_aktif' => true,
            ]);
        }

        $pai = Pembelajaran::create([
            'rombel_id' => $this->rombel->id,
            'mata_pelajaran_id' => $this->mapel['Pendidikan Agama Islam dan Budi Pekerti']->id,
            'guru_id' => $guru->id,
        ]);
        SubPembelajaran::create([
            'pembelajaran_id' => $pai->id,
            'mata_pelajaran_id' => $this->mapel["Baca Tulis Al-Qur'an"]->id,
            'urutan' => 1,
        ]);

        $gks = Pembelajaran::create([
            'rombel_id' => $this->rombel->id,
            'mata_pelajaran_id' => $this->mapel['Guru Kelas SD/MI/SLB']->id,
            'guru_id' => $guru->id,
        ]);
        foreach (['Pendidikan Pancasila dan Kewarganegaraan', 'Bahasa Indonesia', 'Matematika (Umum)', 'Seni Budaya', 'Bahasa Jawa'] as $u => $nama) {
            SubPembelajaran::create([
                'pembelajaran_id' => $gks->id,
                'mata_pelajaran_id' => $this->mapel[$nama]->id,
                'urutan' => $u + 1,
            ]);
        }

        Pembelajaran::create([
            'rombel_id' => $this->rombel->id,
            'mata_pelajaran_id' => $this->mapel['Pendidikan Jasmani, Olahraga, dan Kesehatan']->id,
            'guru_id' => $guru->id,
        ]);

        $this->actingAs($this->user)->withSession(['sekolah_id' => $sekolah->id]);
    }

    public function test_halaman_referensi_utama_dapat_dibuka(): void
    {
        $this->get(route('sekolah.index'))->assertOk()->assertSee('SDN UJI');
        $this->get(route('guru.index'))->assertOk()->assertSee('Guru Uji');
        $this->get(route('rombel.index'))->assertOk()->assertSee('Kelas 1');
        $this->get(route('mapel.index'))->assertOk()->assertSee('Pendidikan Agama Islam dan Budi Pekerti');
        $this->get(route('pembelajaran.index'))->assertOk()->assertSee('Sub Pembelajaran');
        $this->get(route('ekskul.index'))->assertOk();
    }

    public function test_halaman_pembelajaran_menampilkan_sub_pembelajaran(): void
    {
        $this->get(route('pembelajaran.index'))
            ->assertOk()
            ->assertSee("Baca Tulis Al-Qur'an")
            ->assertSee('Bahasa Jawa')
            ->assertSee('Tambah Sub Pembelajaran');
    }

    public function test_mapping_membuat_baris_default_dan_menyimpan_perubahan(): void
    {
        $this->get(route('mapping-mapel.index', ['kurikulum' => 'Kurikulum SD Merdeka', 'tingkat' => 1]))
            ->assertOk()
            ->assertSee('Nama Lokal')
            ->assertSee('No Urut Rapor')
            ->assertSee('Pendidikan Agama Islam dan Budi Pekerti');

        $this->assertDatabaseCount('mapping_mapels', 8);

        $mapping = MappingMapel::whereHas('mataPelajaran', fn ($q) => $q->where('nama', 'Bahasa Indonesia'))->firstOrFail();

        $this->post(route('mapping-mapel.store'), [
            'kurikulum' => 'Kurikulum SD Merdeka',
            'tingkat' => 1,
            'map' => [
                $mapping->id => ['nama_lokal' => 'B. Indonesia Lokal', 'kelompok' => '', 'urutan' => 3],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('mapping_mapels', [
            'id' => $mapping->id,
            'nama_lokal' => 'B. Indonesia Lokal',
        ]);
    }

    public function test_tab_pengguna_hanya_menampilkan_guru_pengajar_dan_admin_disembunyikan(): void
    {
        $guru = Guru::where('nama', 'Guru Uji')->firstOrFail();

        $userGuru = User::create([
            'name' => 'Guru Pengajar',
            'username' => 'guru.pengajar',
            'email' => 'guru.pengajar@example.test',
            'password' => 'password',
            'role' => 'guru',
            'is_aktif' => true,
        ]);
        $guru->update(['user_id' => $userGuru->id]);

        $tendik = Guru::create([
            'nama' => 'Tendik Bukan Guru',
            'jenis_ptk' => 'Tenaga Kependidikan',
            'jenis_kelamin' => 'L',
        ]);
        $userTendik = User::create([
            'name' => 'Tendik Bukan Guru',
            'username' => 'tendik.bukan.guru',
            'email' => 'tendik@example.test',
            'password' => 'password',
            'role' => 'guru',
            'is_aktif' => true,
        ]);
        $tendik->update(['user_id' => $userTendik->id]);

        // Tab Guru: hanya GTK yang mengajar di rombel pembelajaran.
        $this->get(route('pengguna.index', ['tab' => 'guru']))
            ->assertOk()
            ->assertSee('Guru Pengajar')
            ->assertDontSee('Tendik Bukan Guru');

        // Tab Administrator: tidak menampilkan pengguna admin.
        $this->get(route('pengguna.index', ['tab' => 'admin']))
            ->assertOk()
            ->assertSee('No data available in table')
            ->assertDontSee('admin@example.test');
    }

    public function test_halaman_referensi_tanpa_tambah_dan_filter_yang_dihapus(): void
    {
        // Route tambah guru/siswa dan edit identitas sekolah sudah tidak ada.
        $this->assertFalse(\Illuminate\Support\Facades\Route::has('guru.store'));
        $this->assertFalse(\Illuminate\Support\Facades\Route::has('siswa.store'));
        $this->assertFalse(\Illuminate\Support\Facades\Route::has('sekolah.update'));
        $this->assertTrue(\Illuminate\Support\Facades\Route::has('sekolah.update-ks'));

        // Data sekolah: hanya Edit KS.
        $this->get(route('sekolah.index'))
            ->assertOk()
            ->assertSee('Edit KS')
            ->assertDontSee('Edit Data Sekolah');

        // Data guru: tanpa tombol tambah dan tanpa filter jenis PTK.
        $this->get(route('guru.index'))
            ->assertOk()
            ->assertSee('Guru Uji')
            ->assertSee('Edit Gelar Guru')
            ->assertDontSee('Tambah Guru')
            ->assertDontSee('name="jenis"');

        // Data siswa: tanpa tombol tambah dan tanpa filter rombel.
        $this->get(route('siswa.index'))
            ->assertOk()
            ->assertDontSee('Tambah Siswa')
            ->assertDontSee('Filter Kelas/Rombel');
    }

    public function test_edit_ks_hanya_mengubah_kepala_sekolah(): void
    {
        $sekolah = Sekolah::where('dapodik_sekolah_id', 'sekolah-uji')->firstOrFail();

        $this->put(route('sekolah.update-ks', $sekolah), [
            'kepala_sekolah' => 'Kepala Baru',
            'nip_kepala_sekolah' => '199001012000011001',
            'nama' => 'Nama Harus Diabaikan',
            'npsn' => '99999999',
        ])->assertRedirect();

        $sekolah->refresh();
        $this->assertSame('Kepala Baru', $sekolah->kepala_sekolah);
        $this->assertSame('199001012000011001', $sekolah->nip_kepala_sekolah);
        $this->assertSame('SDN UJI', $sekolah->nama);
        $this->assertSame('12345678', $sekolah->npsn);
    }

    public function test_pencarian_guru_berfungsi_tanpa_filter(): void
    {
        $this->get(route('guru.index', ['q' => 'Guru Uji']))
            ->assertOk()
            ->assertSee('Guru Uji');

        $this->get(route('guru.index', ['q' => 'Tidak Ada']))
            ->assertOk()
            ->assertDontSee('Guru Uji');
    }
}
