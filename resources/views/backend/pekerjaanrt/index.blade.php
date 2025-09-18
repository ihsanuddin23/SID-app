@extends('backend.master')
@section('content')
    <div class="content-wrapper">
        <!-- Content -->

        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card">
                <h5 class="card-header">Identitas RT</h5>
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
                                <th>Nomor RT</th>
                                <th>Nomor RW</th>
                                <th>Dusun</th>
                                <th>Nama RT</th>
                                <th>Jumlah Penduduk</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @forelse ($pekerjaanrt as $index => $pekerjaan)
                                <tr>
                                    <td class="text-center">
                                        {{ ($pekerjaanrt->currentPage() - 1) * $pekerjaanrt->perPage() + $loop->iteration }}
                                    </td>
                                    <td>{{ $pekerjaan->identitasRt->nomor_rt ?? '-' }}</td>
                                    <td>{{ $pekerjaan->identitasRt->nomor_rw ?? '-' }}</td>
                                    <td>{{ $pekerjaan->identitasRt->dusun ?? '-' }}</td>
                                    <td>{{ $pekerjaan->identitasRt->nama_ketua_rt ?? '-' }}</td>
                                    <td>{{ $pekerjaan->jumlah_penduduk ?? '0' }}</td>
                                    <td>
                                        <a href="{{ route('backend.pekerjaanrt.show', $pekerjaan->id) }}"
                                            class="btn btn-info btn-sm">Show</a>
                                        <a href="{{ route('backend.pekerjaanrt.edit', $pekerjaan->id) }}"
                                            class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('backend.pekerjaanrt.destroy', $pekerjaan->id) }}"
                                            method="POST" id="delete-form-{{ $pekerjaan->id }}" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm"
                                                onclick="confirmDelete({{ $pekerjaan->id }})">Hapus</button>
                                        </form>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">Data Pekerjaan RT Kosong!</td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>
            <div class="d-flex justify-content-center mt-3">
                {{ $pekerjaanrt->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda tidak dapat mengembalikan pekerjaan rt ini setelah dihapus!",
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
