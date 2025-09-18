@extends('backend.master')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card">
                <h5 class="card-header">Komentar</h5>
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
                                <th>Nama</th>
                                <th>Judul</th>
                                <th>Komentar & Balasan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @if ($comments->isNotEmpty())
                                @foreach ($comments as $comment)
                                    <tr>
                                        <td>{{ $comment->name }}</td>
                                        <td>{{ Str::title(trim($comment->post->judul ?? 'Tidak ada judul')) }}</td>
                                        <td>
                                            <strong>{{ $comment->name }}:</strong> {{ $comment->comment }} <br>
                                            @if ($comment->replies->isNotEmpty())
                                                <hr>
                                                @foreach ($comment->replies as $reply)
                                                    <div class="ps-3 border-start border-3">
                                                        <strong>{{ $reply->name }}:</strong> {{ $reply->comment }}
                                                    </div>
                                                @endforeach
                                            @endif
                                        </td>
                                        <td>{{ $comment->is_approved ? 'Disetujui' : 'Menunggu' }}</td>
                                        <td>
                                            <form action="{{ route('backend.comments.update', $comment->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-warning">Ubah Status</button>
                                            </form>

                                            <form action="{{ route('backend.comments.destroy', $comment->id) }}"
                                                method="POST" id="delete-form-{{ $comment->id }}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-sm"
                                                    onclick="confirmDelete({{ $comment->id }})">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5" class="text-center">Data Komentar Kosong!</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Konfirmasi Hapus dengan SweetAlert -->
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda tidak dapat mengembalikan komentar ini setelah dihapus!",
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
            });
        }
    </script>
@endsection
