@extends('layouts.app')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-stat">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 text-uppercase">Data Ekstra Kurikuler</h6>
            </div>
            <div class="card-body">
                @if($items->isEmpty())
                    <div class="text-muted">Data Kosong.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-striped table-bordered align-middle">
                            <thead class="table-sd">
                                <tr>
                                    <th width="45">No</th>
                                    <th>Nama Ekstrakurikuler</th>
                                    <th width="180">Nama Singkat</th>
                                    <th>Pembina</th>
                                    <th width="100">Opsi</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($items as $i => $e)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $e->nama }}</td>
                                    <td>{{ $e->nama_singkat ?: '-' }}</td>
                                    <td>{{ optional($gurus->firstWhere('id', $e->guru_id))->nama ?? '-' }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('ekskul.destroy', $e) }}" onsubmit="return confirm('Hapus ekstrakurikuler ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm"><i class="bx bx-trash"></i> Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
