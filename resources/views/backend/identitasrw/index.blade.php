@extends('backend.master')
@section('content')
    <div class="content-wrapper">
        <!-- Content -->

        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card">
                <h5 class="card-header">Identitas RW</h5>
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
                                <th>Nomor RW</th>
                                <th>Dusun</th>
                                <th>Nama Ketua RW</th>
                                <th>Nomor Telepon</th>
                                <th>Total RT</th>
                                <th>Daftar RT</th>
                                <th>Total Penduduk</th>
                                <th>Warga Tidak Aktif</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($identitasRw->isNotEmpty())
                                @foreach ($identitasRw as $rw)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $rw->nomor_rw }}</td>
                                        <td>{{ $rw->dusun->no_dusun ?? '-' }}</td>
                                        <td>{{ $rw->nama_ketua_rw }}</td>
                                        <td>{{ $rw->nomor_telepon_ketua_rw }}</td>
                                        <td>{{ $rw->identitasRt->count() }}</td>
                                        <td>
                                            @if ($rw->identitasRt->isNotEmpty())
                                                <ul>
                                                    @foreach ($rw->identitasRt as $rt)
                                                        <li>RT {{ $rt->nomor_rt }}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $rw->warga->whereIn('kependudukan', ['TETAP', 'PENDATANG', 'BELUM MENGISI'])->count() }}
                                        </td>
                                        <td>{{ $rw->warga->where('kependudukan', 'TIDAK AKTIF')->count() }}</td>
                                        <td>
                                            <a href="{{ route('backend.identitasrw.show', $rw->id) }}"
                                                class="btn btn-info btn-sm">Detail</a>
                                            <a href="{{ route('backend.identitasrw.edit', $rw->id) }}"
                                                class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('backend.identitasrw.destroy', $rw->id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="9" class="text-center">Data RW Kosong!</td>
                                </tr>
                            @endif

                        </tbody>
                    </table>
                </div>
            </div>
            <div class="d-flex justify-content-center mt-3">
                {{ $identitasRw->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda tidak dapat mengembalikan identitas rw ini setelah dihapus!",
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
