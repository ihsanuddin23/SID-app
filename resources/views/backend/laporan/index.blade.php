@extends('backend.master')
@section('content')
    <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card">
                <h5 class="card-header">Daftar Laporan Warga</h5>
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
                                <th>No</th>
                                <th>Nama</th>
                                <th>NIK</th>
                                <th>Jenis Laporan</th>
                                <th>Judul</th>
                                <th>Isi</th>
                                <th>Lampiran</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @if ($laporan->isNotEmpty())
                                @foreach ($laporan as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $item->nama }}</td>
                                        <td>{{ $item->nik }}</td>
                                        <td>{{ ucfirst($item->jenis_laporan) }}</td>
                                        <td>{{ $item->judul_laporan }}</td>
                                        <td>{{ $item->isi_laporan }}</td>
                                        <td>
                                            @if ($item->foto1)
                                                <a href="{{ asset('storage/' . $item->foto1) }}" target="_blank">Lihat 1</a>
                                            @endif
                                            @if ($item->foto2)
                                                <a href="{{ asset('storage/' . $item->foto2) }}" target="_blank">Lihat 2</a>
                                            @endif
                                            @if ($item->foto3)
                                                <a href="{{ asset('storage/' . $item->foto3) }}" target="_blank">Lihat
                                                    3</a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="8" class="text-center">Data Laporan Kosong!</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
