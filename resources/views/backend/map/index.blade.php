@extends('backend.master')
@section('content')
    <div class="content-wrapper">
        <!-- Content -->

        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card">
                <h5 class="card-header">Peta Wilayah</h5>
                <div class="table-responsive text-nowrap">
                    @if (Session::has('success'))
                        <script>
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: '{{ Session::get('success') }}',
                                timer: 3000,
                                showConfirmButton: false
                            });
                        </script>
                    @endif

                    @if ($errors->any())
                        <script>
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                html: '<ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
                            });
                        </script>
                    @endif
                    <table class="table">
                        <thead class="table-dark">
                            <tr>
                                <th>NO</th>
                                <th>Dusun</th>
                                <th>RW</th>
                                <th>RT</th>
                                <th>Nama Ketua RT</th>
                                <th>Lokasi</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @forelse ($map as $index => $d)
                                <tr>
                                    <td class="text-center">
                                        {{ ($map->currentPage() - 1) * $map->perPage() + $loop->iteration }}
                                    </td>
                                    <td>{{ $d->dusun->no_dusun }}</td>
                                    <td>{{ $d->identitasRw->nomor_rw }}</td>
                                    <td>{{ $d->identitasRt->nomor_rt }}</td>
                                    <td>{{ Str::title($d->identitasRt->nama_ketua_rt) }}</td>
                                    <td>{{ $d->lat_long }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">Data Peta Kosong!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="d-flex justify-content-center mt-3">
                {{ $map->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
