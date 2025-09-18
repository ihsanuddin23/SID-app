@extends('backend.master')

@section('content')
    <div class="content-wrapper">
        <!-- Content -->

        <div class="container-xxl flex-grow-1 container-p-y">
            <!-- Basic Bootstrap Table -->
            <div class="card">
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
                <h5 class="card-header">Pemerintah</h5>
                <div class="table-responsive text-nowrap">

                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Thumbnail</th>
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th>NIAP</th>
                                <th>Tempat, Tanggal Lahir</th>
                                <th>Agama</th>
                                <th>Pendidikan Terakhir</th>
                                <th>Nomor SK</th>
                                <th>Tanggal SK</th>
                                <th>Masa Jabatan</th>
                                <th>Status</th>
                                <th>Tupoksi Jabatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @forelse ($pemerintah as $data)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td class="text-center">
                                        @if ($data->thumbnail)
                                            <img src="{{ asset('storage/' . $data->thumbnail) }}" alt="Gambar"
                                                width="100">
                                        @else
                                            Tidak ada gambar
                                        @endif
                                    </td>
                                    <td>{{ $data->nama }}</td>
                                    <td>{{ $data->jabatan }}</td>
                                    <td>{{ $data->niap }}</td>
                                    <td>{{ $data->tempat_lahir }},
                                        {{ is_string($data->tanggal_lahir) ? date('d M Y', strtotime($data->tanggal_lahir)) : $data->tanggal_lahir->format('d M Y') }}
                                    </td>
                                    <td>{{ $data->agama }}</td>
                                    <td>{{ $data->pendidikan_terakhir }}</td>
                                    <td>{{ $data->nomor_sk ?? '-' }}</td>
                                    <td>{{ is_string($data->tanggal_sk) ? date('d M Y', strtotime($data->tanggal_sk)) : $data->tanggal_sk->format('d M Y') }}
                                    </td>
                                    <td>{{ $data->masa_jabatan }}</td>
                                    <td>{{ $data->status }}</td>
                                    <td>{{ $data->tupoksi_jabatan }}</td>
                                    <td>
                                        <div class="d-flex justify-content-center">
                                            <a href="{{ route('backend.pemerintah.show', $data->id) }}"
                                                class="btn btn-info btn-sm me-1">
                                                Show
                                            </a>
                                            <a href="{{ route('backend.pemerintah.edit', $data->id) }}"
                                                class="btn btn-warning me-1">Edit</a>
                                            <form action="{{ route('backend.pemerintah.destroy', $data->id) }}"
                                                method="POST" id="delete-form-{{ $data->id }}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger"
                                                    onclick="confirmDelete({{ $data->id }})">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="14" class="text-center">Data Pemerintah Kosong!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $pemerintah->links() }}
                    </div>

                </div>
            </div>
            <!--/ Basic Bootstrap Table -->
        </div>
        <!-- / Content -->
    </div>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda tidak dapat mengembalikan pemerintah ini setelah dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Jika konfirmasi di klik, submit form
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>
@endsection
