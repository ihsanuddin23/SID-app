@extends('backend.master')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h5 class="mb-4">Data Warga Tidak Aktif</h5>
            <div class="card">
                <div class="card-header">
                    <!-- Bisa disertakan search/filter khusus jika diperlukan -->
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center">No</th>
                                <th>NIK</th>
                                <th>Nomor KK</th>
                                <th>Nama</th>
                                <th>Kependudukan</th>
                                <th>Status</th>
                                <th>Tanggal Peristiwa</th>
                                <th>Catatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($wargas->isNotEmpty())
                                @foreach ($wargas as $warga)
                                    <tr>
                                        <td class="text-center">
                                            {{ ($wargas->currentPage() - 1) * $wargas->perPage() + $loop->iteration }}
                                        </td>
                                        <td>{{ $warga->nik }}</td>
                                        <td>{{ $warga->nomor_kk }}</td>
                                        <td>{{ $warga->nama }}</td>
                                        <td>{{ $warga->kependudukan }}</td>
                                        <td>{{ $warga->status_dasar }}</td>
                                        <td>{{ $warga->tanggal_peristiwa }}</td>
                                        <td>{{ $warga->catatan }}</td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center">
                                                <a href="{{ route('backend.warga.show', $warga->id) }}"
                                                    class="btn btn-info btn-sm mt-2 me-2">Show</a>
                                                <a href="{{ route('backend.warga.edit', $warga->id) }}"
                                                    class="btn btn-warning btn-sm mt-2">Edit</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="9" class="text-center">Tidak ada data warga tidak aktif!</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $wargas->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
