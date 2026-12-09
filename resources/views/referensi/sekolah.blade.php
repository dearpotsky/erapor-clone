@extends('layouts.app')
@section('content')
    @if(!$sekolah)
        <div class="alert alert-warning">Data sekolah belum ada. Jalankan seeder atau Ambil Data Dapodik terlebih dahulu.</div>
    @else
        <div class="card card-stat">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold">Detail Data Sekolah</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="fw-bold text-uppercase small text-muted mb-2 border-bottom pb-1">IDENTITAS SEKOLAH</div>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <th width="140">Nama</th>
                                <td>: {{ $sekolah->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Jenjang</th>
                                <td>: {{ $sekolah->jenjang ?? 'SD' }}</td>
                            </tr>
                            <tr>
                                <th>NSS</th>
                                <td>: {{ $sekolah->nss ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>NPSN</th>
                                <td>: {{ $sekolah->npsn ?? '-' }}</td>
                            </tr>
                        </table>

                        <div class="fw-bold text-uppercase small text-muted mb-2 mt-3 border-bottom pb-1">ALAMAT</div>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <th width="140">Jalan</th>
                                <td>: {{ $sekolah->alamat ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Desa/Kelurahan</th>
                                <td>: {{ $sekolah->kelurahan ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Kecamatan</th>
                                <td>: {{ $sekolah->kecamatan ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Kabupaten</th>
                                <td>: {{ $sekolah->kabupaten ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Provinsi</th>
                                <td>: {{ $sekolah->provinsi ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Kode Pos</th>
                                <td>: {{ $sekolah->kode_pos ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <div class="fw-bold text-uppercase small text-muted mb-2 border-bottom pb-1">KONTAK</div>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <th width="160">Telp./Fax.</th>
                                <td>: {{ $sekolah->telepon ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>email</th>
                                <td>: {{ $sekolah->email ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>website</th>
                                <td>: {{ $sekolah->website ?? '-' }}</td>
                            </tr>
                        </table>

                        <div
                            class="fw-bold text-uppercase small text-muted mb-2 mt-3 border-bottom pb-1 d-flex justify-content-between align-items-center">
                            <span>Kepala Sekolah</span>
                            <button class="btn btn-link btn-sm p-0 text-decoration-none" data-bs-toggle="modal"
                                data-bs-target="#modalEditKS"><i class="bx bx-edit"></i> Edit KS</button>
                        </div>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <th width="160">Nama Kepala Sekolah</th>
                                <td>: {{ $sekolah->kepala_sekolah ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>NIP. Kepala Sekolah</th>
                                <td>: {{ $sekolah->nip_kepala_sekolah ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalEditKS" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="{{ route('sekolah.update-ks', $sekolah) }}">
                        @csrf @method('PUT')
                        <div class="modal-header card-header-sd">
                            <h5 class="modal-title mb-0">Edit Data Kepala Sekolah</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-2"><label class="form-label">Nama Kepala Sekolah</label><input name="kepala_sekolah"
                                    class="form-control" value="{{ $sekolah->kepala_sekolah }}" required></div>
                            <div class="mb-2"><label class="form-label">NIP Kepala Sekolah</label><input
                                    name="nip_kepala_sekolah" class="form-control" value="{{ $sekolah->nip_kepala_sekolah }}">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button class="btn btn-primary btn-sm">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    @endif
@endsection