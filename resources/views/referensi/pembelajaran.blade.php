@extends('layouts.app')
@section('content')
<div class="card card-stat">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold text-uppercase">Data Pembelajaran</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-bordered table-striped align-middle">
                <thead class="table-sd">
                    <tr>
                        <th width="45">No</th>
                        <th>Nama Mata Pelajaran</th>
                        <th>Tingkat/Kelas</th>
                        <th>Guru Mapel</th>
                        <th>Sub Pembelajaran</th>
                        <th width="110">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($pembelajarans as $i => $p)
                    @php
                        $namaMapel = $p->mataPelajaran->nama ?? '-';
                        $bisaHapus = !in_array($namaMapel, ['Pendidikan Agama Islam dan Budi Pekerti', 'Guru Kelas SD/MI/SLB'], true);
                    @endphp
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $namaMapel }}</td>
                        <td>{{ $p->rombel->tingkat ?? '-' }} / {{ $p->rombel->nama ?? '-' }}</td>
                        <td>{{ $p->guru->nama ?? '-' }}</td>
                        <td>
                            @if($p->subPembelajarans->isNotEmpty())
                                <ul class="list-unstyled mb-1">
                                    @foreach($p->subPembelajarans as $sub)
                                        <li class="d-flex align-items-center gap-1">
                                            <form method="POST" action="{{ route('pembelajaran.sub.destroy', $sub) }}" class="d-inline" onsubmit="return confirm('Hapus sub pembelajaran ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-link text-danger p-0 lh-1" title="Hapus {{ $sub->mataPelajaran->nama ?? '' }}"><i class="bx bx-trash"></i></button>
                                            </form>
                                            <span>{{ $sub->mataPelajaran->nama ?? '-' }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                            <button type="button" class="btn btn-sm btn-outline-primary" style="white-space: nowrap;"
                                data-bs-toggle="modal" data-bs-target="#modalSub"
                                data-action="{{ route('pembelajaran.sub.store', $p) }}"
                                data-label="{{ $namaMapel }} - {{ $p->rombel->nama ?? '' }}">
                                Tambah Sub Pembelajaran
                            </button>
                        </td>
                        <td>
                            @if($bisaHapus)
                                <form method="POST" action="{{ route('pembelajaran.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus pembelajaran ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" style="white-space: nowrap;"><i class="bx bx-trash"></i> Hapus</button>
                                </form>
                            @else
                                <button type="button" class="btn btn-danger btn-sm disabled" style="white-space: nowrap;"><i class="bx bx-trash"></i> Hapus</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Belum ada data pembelajaran.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalSub" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="formSub">
                @csrf
                <div class="modal-header card-header-sd">
                    <h5 class="modal-title mb-0">Tambah Sub Pembelajaran</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2 text-muted small" id="subInfo"></div>
                    <label class="form-label">Mata Pelajaran</label>
                    <select name="mata_pelajaran_id" class="form-select" required>
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        @foreach($mapels as $m)
                            @continue($m->nama === 'Guru Kelas SD/MI/SLB')
                            <option value="{{ $m->id }}">{{ $m->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary btn-sm"><i class="bx bx-save me-1"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalSub = document.getElementById('modalSub');
    if (!modalSub) return;
    modalSub.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        if (!button) return;
        document.getElementById('formSub').setAttribute('action', button.getAttribute('data-action'));
        document.getElementById('subInfo').textContent = button.getAttribute('data-label');
    });
});
</script>
@endsection
