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
                <h5 class="card-header">Postingan</h5>
                <div class="d-flex justify-content-end mb-5">
                    <!-- Tombol Tambah Postingan -->
                    <a href="{{ route('backend.posting.create') }}" class="btn btn-primary btn-sm me-2">
                        Tambah Postingan
                    </a>
                    <!-- Tombol Postingan Terhapus -->
                    <a href="{{ route('backend.posting.trash') }}" class="btn btn-info btn-sm">
                        Postingan Terhapus ({{ \App\Models\Post::onlyTrashed()->count() }})
                    </a>
                </div>
                <div class="table-responsive text-nowrap">

                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Gambar</th>
                                <th>Gambar 1</th>
                                <th>Gambar 2</th>
                                <th>Gambar 3</th>
                                <th>Kontak Pengelola</th>
                                <th>Produk Usaha</th>
                                <th>Pengelola Usaha</th>
                                <th>Konten</th>
                                <th>level</th>
                                <th>action</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @if ($posts->isNotEmpty())
                                @foreach ($posts as $post)
                                    <tr>
                                        <td class="text-center">
                                            {{ ($posts->currentPage() - 1) * $posts->perPage() + $loop->iteration }}
                                        </td>
                                        <td>{{ $post->judul }}</td>
                                        <td>{{ $post->kategori->title ?? 'Kategori tidak ditemukan' }}</td>
                                        <td>
                                            @if ($post->gambar)
                                                <img src="{{ asset('storage/' . $post->gambar) }}" alt="Gambar"
                                                    width="100">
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
                                        <td>{{ $post->kontak_pengelola ?? '-' }}</td>
                                        <td>{{ $post->produk_usaha ?? '-' }}</td>
                                        <td>{{ $post->pengelola_usaha ?? '-' }}</td>
                                        <td>
                                            <textarea rows="4" cols="50" readonly>{{ str_replace('&nbsp;', ' ', strip_tags($post->konten)) }}</textarea>
                                        </td>
                                        <td>{{ $post->user->level }}</td>
                                        <td>

                                            <a href="{{ route('backend.posting.show', $post->id) }}"
                                                class="btn btn-info btn-sm">Show</a>
                                            <a href="{{ route('backend.posting.edit', $post->id) }}"
                                                class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('backend.posting.destroy', $post->id) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="9" class="text-center">Data Posting Kosong!</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $posts->links() }}
                    </div>
                </div>
            </div>
            <!--/ Basic Bootstrap Table -->
        </div>
        <!-- / Content -->
    </div>
@endsection
