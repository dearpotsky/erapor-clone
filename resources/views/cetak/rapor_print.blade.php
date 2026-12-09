<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Rapor - {{ $siswa->nama }}</title>
<style>
body{font-family:"Times New Roman",serif;font-size:12px;color:#000;margin:24px;}
h2,h3,h4{margin:0;text-align:center;}
.header{text-align:center;margin-bottom:16px;border-bottom:3px double #000;padding-bottom:8px;}
table{width:100%;border-collapse:collapse;margin-bottom:12px;}
th,td{border:1px solid #000;padding:4px 6px;vertical-align:top;}
.no-border td,.no-border th{border:0;padding:2px 4px;}
.center{text-align:center;}
.small{font-size:11px;}
.mt{margin-top:16px;}
@media print{ .no-print{display:none;} body{margin:0;} }
{!! $pageCss ?? '' !!}
</style>
</head>
<body>
<div class="no-print" style="margin-bottom:10px"><button onclick="window.print()">Cetak / Print</button> <button onclick="window.close()">Tutup</button></div>
<div class="header">
    <h3>LAPORAN HASIL BELAJAR (RAPOR)</h3>
    <h4>{{ $sekolah->nama ?? 'SEKOLAH' }}</h4>
    <div class="small">{{ $sekolah->alamat ?? '' }} {{ $sekolah->kecamatan ?? '' }} {{ $sekolah->kabupaten ?? '' }}</div>
</div>

<table class="no-border" style="margin-bottom:10px">
<tr>
    <td width="18%">Nama Peserta Didik</td><td width="32%">: <b>{{ $siswa->nama }}</b></td>
    <td width="18%">Kelas</td><td width="32%">: {{ $siswa->rombel->nama ?? '-' }}</td>
</tr>
<tr>
    <td>NISN / NIS</td><td>: {{ $siswa->nisn ?? '-' }} / {{ $siswa->nis ?? '-' }}</td>
    <td>Fase</td><td>: {{ $siswa->rombel->fase ?? '-' }}</td>
</tr>
<tr>
    <td>Sekolah</td><td>: {{ $sekolah->nama ?? '-' }}</td>
    <td>Semester</td><td>: {{ $semesterLabel }}</td>
</tr>
<tr>
    <td>Alamat</td><td>: {{ $sekolah->alamat ?? '-' }}</td>
    <td>Tahun Pelajaran</td><td>: {{ $tahun }}</td>
</tr>
</table>

<table>
    <thead>
        <tr><th width="30">No</th><th width="180">Mata Pelajaran</th><th width="70">Nilai Akhir</th><th>Capaian Kompetensi</th></tr>
    </thead>
    <tbody>
        @forelse($nilaiRows as $i => $row)
        <tr>
            <td class="center">{{ $i+1 }}</td>
            <td>{{ $row['mapel'] }}</td>
            <td class="center">{{ $row['nilai'] ?? '-' }}</td>
            <td>{{ $row['deskripsi'] }}</td>
        </tr>
        @empty
        <tr><td colspan="4" class="center">Belum ada data nilai.</td></tr>
        @endforelse
    </tbody>
</table>

@if($ekskuls->count())
<h4 style="text-align:left;margin:10px 0 4px">Ekstrakurikuler</h4>
<table>
    <thead><tr><th width="30">No</th><th>Kegiatan Ekstrakurikuler</th><th width="120">Predikat</th><th>Keterangan</th></tr></thead>
    <tbody>
    @foreach($ekskuls as $i => $e)
        <tr><td class="center">{{ $i+1 }}</td><td>{{ $e->ekstrakurikuler->nama ?? '-' }}</td><td class="center">{{ $e->predikat ?? '-' }}</td><td>{{ $e->deskripsi ?? '-' }}</td></tr>
    @endforeach
    </tbody>
</table>
@endif

<div style="display:flex;gap:20px">
    <div style="flex:1">
        <h4 style="text-align:left;margin:10px 0 4px">Ketidakhadiran</h4>
        <table style="width:260px">
            <tr><td>Sakit</td><td width="80">{{ $absensi->sakit ?? 0 }} hari</td></tr>
            <tr><td>Izin</td><td>{{ $absensi->izin ?? 0 }} hari</td></tr>
            <tr><td>Tanpa Keterangan</td><td>{{ $absensi->alpa ?? 0 }} hari</td></tr>
        </table>
    </div>
    <div style="flex:2">
        <h4 style="text-align:left;margin:10px 0 4px">Catatan Wali Kelas</h4>
        <div style="border:1px solid #000;min-height:60px;padding:6px">{{ $catatan->catatan ?? '-' }}</div>
        @if($kenaikan && $kenaikan->status)
        <div style="border:1px solid #000;border-top:0;padding:6px"><b>Keputusan:</b> {{ $kenaikan->status }} {{ $kenaikan->ke_kelas ? 'ke '.$kenaikan->ke_kelas : '' }}</div>
        @endif
    </div>
</div>

@if(($print['isittd'] ?? 'Tanpa Tanda Tangan') === 'Isi Tanda Tangan')
<table class="no-border mt" style="margin-top:30px">
<tr>
    <td width="33%" class="center">Orang Tua/Wali<br><br><br><br>________________________</td>
    <td width="33%" class="center">Kepala Sekolah<br><br><br><br><b><u>{{ $sekolah->kepala_sekolah ?? '________________________' }}</u></b><br>NIP. {{ $sekolah->nip_kepala_sekolah ?? '-' }}</td>
    <td width="33%" class="center">{{ $sekolah->kabupaten ?? '' }}, {{ now()->translatedFormat('d F Y') }}<br>Wali Kelas<br><br><br><br>
        <b><u>{{ ($print['isiwali'] ?? '') === 'Isi Nama Wali Kelas' ? ($siswa->rombel->waliKelas->nama ?? '________________________') : '________________________' }}</u></b><br>NIP. {{ $siswa->rombel->waliKelas->nip ?? '-' }}
    </td>
</tr>
</table>
@endif
</body>
</html>
