@extends('backend.master')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h5 class="mb-4">Data Keluarga Tidak Aktif</h5>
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
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($wargaTidakAktif->isNotEmpty())
                                @foreach ($wargaTidakAktif as $warga)
                                    <tr>
                                        <td class="text-center">
                                            {{ ($wargaTidakAktif->currentPage() - 1) * $wargaTidakAktif->perPage() + $loop->iteration }}
                                        </td>
                                        <td>{{ $warga->nik }}</td>
                                        <td>{{ $warga->nomor_kk }}</td>
                                        <td>{{ $warga->nama }}</td>
                                        <td>{{ $warga->kependudukan }}</td>
                                        <td>{{ $warga->status_dasar }}</td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center">
                                                <a href="{{ route('backend.kartukeluarga.detailtidakaktif', $warga->id) }}"
                                                    class="btn btn-info btn-sm mt-2 me-2">Detail</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada data warga tidak aktif!</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $wargaTidakAktif->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
