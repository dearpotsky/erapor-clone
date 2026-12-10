@extends('layouts.app')
@section('content')
@php
    $tabs = ['Reguler' => 'isreguler', 'Pilihan' => 'ispilihan', 'Ekskul' => 'isekskul', 'Lainnya' => 'islainnya'];
    $active = $jenis ?? 'Reguler';
    $isEkskulTab = $active === 'Ekskul';
@endphp
<div class="card card-stat">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold text-uppercase">Data Kelas</h5>
    </div>
    <div class="card-body">
        <ul class="nav nav-tabs nav-success mb-0" role="tablist">
            @foreach($tabs as $label => $target)
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ $active === $label ? 'active' : '' }}"
                       href="{{ route('rombel.index', ['jenis' => $label]) }}">
                        <div class="d-flex align-items-center">
                            <div class="tab-icon"><i class="bx bx-building font-18 me-1"></i></div>
                            <div class="tab-title">{{ $label }}</div>
                        </div>
                    </a>
                </li>
            @endforeach
        </ul>
        <div class="tab-content py-3">
            @foreach($tabs as $label => $target)
                <div class="tab-pane fade {{ $active === $label ? 'show active' : '' }}" id="{{ $target }}" role="tabpanel">
                    @php $rows = $tabRombels[$label] ?? collect(); @endphp
                    @if($rows->isEmpty())
                        <div class="text-muted">Data Kosong.</div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm table-striped table-bordered align-middle">
                                <thead class="table-sd">
                                    <tr>
                                        <th width="45">No</th>
                                        <th>Kurikulum</th>
                                        <th>Nama Kelas</th>
                                        <th>Jenis Rombel</th>
                                        <th>Tingkat</th>
                                        <th>Wali Kelas / Pembina</th>
                                        <th width="90">Jml Siswa</th>
                                        <th width="130">Cek Anggota</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($rows as $i => $r)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $r->kurikulum ?: '-' }}</td>
                                        <td>{{ $r->nama }}</td>
                                        <td>{{ $r->jenis_rombel === 'Ekstrakurikuler' ? 'Ekskul' : $r->jenis_rombel }}</td>
                                        <td>{{ $r->tingkat ?: '-' }}</td>
                                        <td>{{ $r->waliKelas->nama ?? '-' }}</td>
                                        <td class="text-center">{{ $r->anggota_count ?? $r->siswas_count }}</td>
                                        <td>
                                            <button type="button" class="btn btn-primary btn-sm" style="white-space: nowrap;"
                                                data-bs-toggle="modal" data-bs-target="#anggota{{ $r->id }}">
                                                <i class="bx bx-show"></i> Anggota
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>

@foreach($tabRombels as $rows)
    @foreach($rows as $r)
        <div class="modal fade" id="anggota{{ $r->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header card-header-sd">
                        <h5 class="modal-title mb-0">Anggota Kelas: {{ $r->nama }} ({{ $r->anggota_count ?? $r->siswas_count }} siswa)</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body table-responsive">
                        <table class="table table-sm table-bordered table-striped mb-0">
                            <thead class="table-sd"><tr><th width="45">No</th><th>Nama Siswa</th><th>NIS</th><th>NISN</th><th>L/P</th></tr></thead>
                            <tbody>
                            @forelse(($r->anggota ?? $r->siswas) as $idx => $s)
                                <tr><td>{{ $idx + 1 }}</td><td>{{ $s->nama }}</td><td>{{ $s->nis }}</td><td>{{ $s->nisn }}</td><td>{{ $s->jenis_kelamin }}</td></tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">Belum ada siswa di kelas ini.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer"><button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button></div>
                </div>
            </div>
        </div>
    @endforeach
@endforeach
@endsection
