@extends('backend.master')

@section('content')
    <div class="content-wrapper">
        <!-- Content -->

        <div class="container-xxl flex-grow-1 container-p-y">
            <!-- Basic Bootstrap Table -->
            <div class="card">
                <h5 class="card-header">Postingan Terhapus</h5>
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
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Gambar</th>
                                <th>Slug</th>
                                <th>Kontak Pengelola</th>
                                <th>Produk Usaha</th>
                                <th>Pengelola Usaha</th>
                                <th>Konten</th>
                                <th>Status</th>
                                <th>Aktifkan Komentar</th>
                                <th>level</th>
                                <th>action</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($deletedPosts as $post)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $post->judul }}</td>
                                    <td>{{ $post->kategori->title ?? 'Kategori tidak ditemukan' }}</td>
                                    <td>
                                        @if ($post->gambar)
                                            <img src="{{ asset('storage/' . $post->gambar) }}" alt="Gambar" width="100">
                                        @else
                                            Tidak ada gambar
                                        @endif
                                    </td>
                                    <td>
                                        @if ($post->gambar1)
                                            <img src="{{ asset('storage/' . $post->gambar1) }}" alt="Gambar 1"
                                                width="100">
                                        @else
                                            Tidak ada gambar
                                        @endif
                                    </td>
                                    <td>
                                        @if ($post->gambar2)
                                            <img src="{{ asset('storage/' . $post->gambar2) }}" alt="Gambar 2"
                                                width="100">
                                        @else
                                            Tidak ada gambar
                                        @endif
                                    </td>
                                    <td>
                                        @if ($post->gambar3)
                                            <img src="{{ asset('storage/' . $post->gambar3) }}" alt="Gambar 3"
                                                width="100">
                                        @else
                                            Tidak ada gambar
                                        @endif
                                    </td>
                                    <td>{{ $post->slug }}</td>
                                    <td>{{ $post->kontak_pengelola ?? '-' }}</td>
                                    <td>{{ $post->produk_usaha ?? '-' }}</td>
                                    <td>{{ $post->pengelola_usaha ?? '-' }}</td>
                                    <td>
                                        <textarea rows="4" cols="50" readonly>{{ str_replace('&nbsp;', ' ', strip_tags($post->konten)) }}</textarea>
                                    </td>

                                    <td>{{ $post->status ? 'Aktif' : 'Tidak Aktif' }}</td>
                                    <td>{{ $post->enable_comment ? 'Ya' : 'Tidak' }}</td>
                                    <td>{{ $post->user->level }}</td>
                                    <td>
                                        <form id="restore-form-{{ $post->id }}"
                                            action="{{ route('backend.posting.restore', $post->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('PUT')
                                            <button type="button" class="btn btn-success btn-sm"
                                                onclick="confirmRestore({{ $post->id }})">Pulihkan</button>
                                        </form>
                                        <form id="delete-form-{{ $post->id }}"
                                            action="{{ route('backend.posting.forceDelete', $post->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm"
                                                onclick="confirmDelete({{ $post->id }})">Hapus</button>
                                        </form>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <!--/ Basic Bootstrap Table -->
        </div>
    </div>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda tidak dapat mengembalikan postingan ini setelah dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit form dengan ID spesifik
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }

        function confirmRestore(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda ingin memulihkan postingan ini?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, pulihkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit form dengan ID spesifik
                    document.getElementById('restore-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
