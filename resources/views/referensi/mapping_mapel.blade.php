@extends('layouts.app')
@section('content')
<div class="card card-stat mb-3">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold text-uppercase">Data Mapping Rapor</h5>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold">Kurikulum Sekolah :</label>
                <select name="kurikulum" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Pilih Kurikulum</option>
                    @foreach($kurikulumOptions as $nilai => $label)
                        <option value="{{ $label }}" @selected($kurikulum === $label)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Tingkat :</label>
                <select name="tingkat" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Pilih Tingkat</option>
                    @foreach($tingkatOptions as $t)
                        <option value="{{ $t }}" @selected((string) $tingkat === (string) $t)>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary btn-sm w-100"><i class="bx bx-show me-1"></i>Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<div class="card card-stat">
    <div class="card-body">
        @if(!$kurikulum || !$tingkat)
            <div class="alert alert-warning mb-0">Pilih <strong>Kurikulum</strong> dan <strong>Tingkat</strong> terlebih dahulu untuk menampilkan mapping mapel rapor.</div>
        @else
            <form method="POST" action="{{ route('mapping-mapel.store') }}" id="frm-mapmapel">
                @csrf
                <input type="hidden" name="kurikulum" value="{{ $kurikulum }}">
                <input type="hidden" name="tingkat" value="{{ $tingkat }}">
                <input type="hidden" name="jml_data" value="{{ $mappings->count() }}">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-striped align-middle">
                        <thead class="table-sd">
                            <tr>
                                <th width="45">No</th>
                                <th class="col-md-4">Nama Mapel</th>
                                <th class="col-md-4">Nama Lokal</th>
                                <th class="col-md-2">Kelompok</th>
                                <th class="col-md-1">No Urut Rapor</th>
                                <th width="100">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($mappings as $i => $m)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $m->mataPelajaran->nama ?? '-' }}</td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" name="map[{{ $m->id }}][nama_lokal]" value="{{ $m->nama_lokal ?? ($m->mataPelajaran->nama ?? '') }}">
                                </td>
                                <td>
                                    <select class="form-select form-select-sm" name="map[{{ $m->id }}][kelompok]">
                                        <option value="">Pilih Kelompok</option>
                                        @foreach($kelompoks as $k)
                                            <option value="{{ $k->id }}" @selected($m->kelompok_mapel_id == $k->id)>{{ $k->nama }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" name="map[{{ $m->id }}][urutan]" value="{{ $m->urutan }}">
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm" style="white-space: nowrap;"
                                        onclick="hapusMapping({{ $m->id }})"><i class="bx bx-trash"></i> Hapus</button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">Belum ada mapel untuk tingkat ini.</td></tr>
                        @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="6">
                                    <div class="text-end">
                                        @if($mappings->count())
                                            <button type="submit" class="btn btn-success btn-sm" style="white-space: nowrap;"><i class="bx bx-save"></i> Simpan Perubahan</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </form>

            @foreach($mappings as $m)
                <form method="POST" action="{{ route('mapping-mapel.destroy', $m) }}" id="formHapus{{ $m->id }}" class="d-none">
                    @csrf @method('DELETE')
                </form>
            @endforeach
            <script>
                function hapusMapping(id) {
                    if (confirm('Data mapping mapel ini akan dihapus dari database. Lanjutkan?')) {
                        document.getElementById('formHapus' + id).submit();
                    }
                }
            </script>
        @endif
    </div>
</div>
@endsection
