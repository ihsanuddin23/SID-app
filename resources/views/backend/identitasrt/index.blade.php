@extends('backend.master')
@section('content')
    <div class="content-wrapper">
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
                                <th>Dusun</th>
                                <th>Nomor RW</th>
                                <th>Nomor RT</th>
                                <th>Nama Ketua RT</th>
                                <th>Tanggal Lahir Ketua RT</th>
                                <th>Pendidikan Ketua RT</th>
                                <th>Pekerjaan Ketua RT</th>
                                <th>Nomor Telepon Ketua RT</th>
                                <th>Jumlah Warga</th>
                                <th>Warga Tidak Aktif</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @forelse ($identitasrt as $index => $identitas)
                                <tr>
                                    <td class="text-center">
                                        {{ ($identitasrt->currentPage() - 1) * $identitasrt->perPage() + $loop->iteration }}
                                    </td>
                                    <td>{{ $identitas->dusun->no_dusun }}</td>
                                    <td>{{ $identitas->identitasRw->nomor_rw }}</td>
                                    <td>{{ $identitas->nomor_rt }}</td>
                                    <td>{{ ucwords(strtolower($identitas->nama_ketua_rt)) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($identitas->tanggal_lahir_ketua_rt)->translatedFormat('d F Y') }}
                                    </td>
                                    <td>{{ $identitas->pendidikan_ketua_rt }}</td>
                                    <td>{{ $identitas->pekerjaan_ketua_rt }}</td>
                                    <td>
                                        @php
                                            $nomor = ltrim($identitas->nomor_telepon_ketua_rt, '0');
                                            $nomor = substr_replace($nomor, '-', 3, 0);
                                            $nomor = substr_replace($nomor, '-', 8, 0);
                                        @endphp
                                        {{ '+62 ' . $nomor }}
                                    </td>

                                    <td>{{ $identitas->warga->whereIn('kependudukan', ['TETAP', 'PENDATANG', 'BELUM MENGISI'])->count() }}
                                    </td>
                                    <td>{{ $identitas->warga->where('kependudukan', 'TIDAK AKTIF')->count() }}</td>

                                    <td>
                                        <a href="{{ route('backend.identitasrt.show', $identitas->id) }}"
                                            class="btn btn-info btn-sm">
                                            Detail
                                        </a>
                                        <a href="{{ route('backend.identitasrt.edit', $identitas->id) }}"
                                            class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('backend.identitasrt.destroy', $identitas->id) }}"
                                            method="POST" id="delete-form-{{ $identitas->id }}" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm"
                                                onclick="confirmDelete({{ $identitas->id }})">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center">Data Identitas RT Kosong!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="d-flex justify-content-center mt-3">
                {{ $identitasrt->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda tidak dapat mengembalikan identitas rt ini setelah dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>
@endsection
