@extends('backend.master')

@section('content')
    <div class="content-wrapper">
        <!-- Content -->

        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card">
                <h5 class="card-header">Sarana Prasarana</h5>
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
                                <th>Jenis Sarana Prasarana</th>
                                <th>Kondisi</th>
                                <th>Jumlah/Volume (m²)</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @if ($saranaprasarana->isNotEmpty())
                                @foreach ($saranaprasarana as $s)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $s->sarana_prasarana }}</td>
                                        <td>{{ $s->kondisi }}</td>
                                        <td>{{ $s->jumlah }}</td>
                                        <td>{{ $s->keterangan ?? '-' }}</td>
                                        <td style="display: flex; align-items: center;">
                                            <a href="{{ route('backend.saranaprasarana.edit', $s->id) }}"
                                                class="btn btn-sm btn-warning me-2">Edit</a>
                                            <form action="{{ route('backend.saranaprasarana.destroy', $s->id) }}"
                                                method="POST" class="d-inline" id="delete-form-{{ $s->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-danger"
                                                    onclick="confirmDelete({{ $s->id }})">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class="text-center">Data Sarana Prasarana Kosong!</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda tidak dapat mengembalikan sarana prasarana ini setelah dihapus!",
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
