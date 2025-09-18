@extends('backend.master')
@section('content')
    <div class="content-wrapper">
        <!-- Content -->

        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card">
                <h5 class="card-header">Dusun</h5>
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
                                <th>Nomor Dusun</th>
                                <th>Nama Kawil</th>
                                <th>Total RW</th>
                                <th>Daftar RW</th>
                                <th>Total RT</th>
                                <th>Daftar RT</th>
                                <th>Total Penduduk</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @forelse ($dusun as $index => $d)
                                <tr>
                                    <td class="text-center">
                                        {{ ($dusun->currentPage() - 1) * $dusun->perPage() + $loop->iteration }}
                                    </td>
                                    <td>{{ $d->no_dusun }}</td>
                                    <td>{{ $d->nama_kawil }}</td>
                                    <td>{{ $d->identitasRw->count() }}</td>
                                    <td>
                                        @if ($d->identitasRw->isNotEmpty())
                                            <ul>
                                                @foreach ($d->identitasRw as $rw)
                                                    <li>RW {{ $rw->nomor_rw }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $d->identitasRt->count() }}</td>
                                    <td>
                                        @if ($d->identitasRt->isNotEmpty())
                                            <ul>
                                                @foreach ($d->identitasRt as $rt)
                                                    <li>RT {{ $rt->nomor_rt }} (RW {{ $rt->identitasRw->nomor_rw ?? '-' }})
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $d->warga->count() }}</td>
                                    <td>
                                        <a href="{{ route('backend.dusun.show', $d->id) }}"
                                            class="btn btn-info btn-sm">Detail</a>
                                        <a href="{{ route('backend.dusun.edit', $d->id) }}"
                                            class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('backend.dusun.destroy', $d->id) }}" method="POST"
                                            id="delete-form-{{ $d->id }}" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm"
                                                onclick="confirmDelete({{ $d->id }})">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">Data Dusun Kosong!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="d-flex justify-content-center mt-3">
                {{ $dusun->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda tidak dapat mengembalikan dusun ini setelah dihapus!",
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
