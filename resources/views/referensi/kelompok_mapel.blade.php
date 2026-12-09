@extends('layouts.app')
@section('content')
<div class="card card-stat">
    <div class="card-header card-header-sd">
        <h6 class="mb-0">DATA KELOMPOK MAPEL RAPOR</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('kelompok-mapel.store') }}">
            @csrf
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-striped align-middle">
                    <thead class="table-sd">
                        <tr><th width="45">No</th><th width="90">Kelompok</th><th>Nama Kelompok</th><th width="160">Status</th></tr>
                    </thead>
                    <tbody>
                    @foreach($items as $i => $k)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td class="fw-bold">{{ $k->kode }}</td>
                            <td><input name="items[{{ $k->id }}][nama]" class="form-control form-control-sm" value="{{ $k->nama }}"></td>
                            <td>
                                <select name="items[{{ $k->id }}][is_aktif]" class="form-select form-select-sm">
                                    <option value="1" @selected($k->is_aktif)>Aktif</option>
                                    <option value="0" @selected(!$k->is_aktif)>Tidak Aktif</option>
                                </select>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <button class="btn btn-primary btn-sm"><i class="bx bx-save me-1"></i>Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
