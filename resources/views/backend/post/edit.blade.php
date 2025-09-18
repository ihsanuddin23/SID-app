@extends('backend.master')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y d-flex justify-content-center align-items-center">
            <div class="col-md-12">
                <div class="card">
                    <h5 class="card-header">Edit Postingan</h5>
                    <div class="card-body">
                        @if (Session::has('success'))
                            <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                                {{ Session::get('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form action="{{ route('backend.posting.update', $post->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <!-- Kolom Kiri -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="judul">Judul</label>
                                        <input type="text" name="judul" id="judul" class="form-control"
                                            placeholder="Masukkan judul" value="{{ old('judul', $post->judul) }}">

                                        @error('judul')
                                            <div class="error-message text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="slug" class="form-label">Slug</label>
                                        <input type="text" class="form-control" id="slug" name="slug"
                                            placeholder="Slug" readonly value="{{ old('slug', $post->slug) }}" />
                                    </div>
                                    <div class="mb-3">
                                        <label for="gambar" class="form-label">Unggah Gambar</label>
                                        <input type="file" class="form-control" id="gambar" name="gambar"
                                            accept="image/*">
                                        @error('gambar')
                                            <div class="error-message text-danger">{{ $message }}</div>
                                        @enderror
                                        @if ($post->gambar)
                                            <img src="{{ asset('storage/' . $post->gambar) }}" alt="Current Image"
                                                width="100" class="mt-2">
                                        @endif
                                    </div>
                                    <div class="mb-3">
                                        <label for="gambar1" class="form-label">Unggah Gambar 1</label>
                                        <input type="file" class="form-control" id="gambar1" name="gambar1"
                                            accept="image/*">
                                        @error('gambar1')
                                            <div class="error-message text-danger">{{ $message }}</div>
                                        @enderror
                                        @if ($post->gambar1)
                                            <img src="{{ asset('storage/' . $post->gambar1) }}" alt="Current Image"
                                                width="100" class="mt-2">
                                        @endif
                                    </div>
                                    <div class="mb-3">
                                        <label for="gambar2" class="form-label">Unggah Gambar 2</label>
                                        <input type="file" class="form-control" id="gambar2" name="gambar2"
                                            accept="image/*">
                                        @error('gambar2')
                                            <div class="error-message text-danger">{{ $message }}</div>
                                        @enderror
                                        @if ($post->gambar2)
                                            <img src="{{ asset('storage/' . $post->gambar2) }}" alt="Current Image"
                                                width="100" class="mt-2">
                                        @endif
                                    </div>
                                    <div class="mb-3">
                                        <label for="gambar3" class="form-label">Unggah Gambar 3</label>
                                        <input type="file" class="form-control" id="gambar3" name="gambar3"
                                            accept="image/*">
                                        @error('gambar3')
                                            <div class="error-message text-danger">{{ $message }}</div>
                                        @enderror
                                        @if ($post->gambar3)
                                            <img src="{{ asset('storage/' . $post->gambar3) }}" alt="Current Image"
                                                width="100" class="mt-2">
                                        @endif
                                    </div>
                                    <div class="mb-3">
                                        <label for="konten" class="form-label">Konten</label>
                                        <textarea class="form-control" id="konten" name="konten" rows="5" placeholder="Isi konten">{{ old('konten', $post->konten) }}</textarea>
                                        @error('konten')
                                            <div class="error-message text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Kolom Kanan -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="kategori" class="form-label">Kategori</label>
                                        <select class="form-select" id="kategori" name="kategori_id">
                                            <option value="">Pilih Kategori</option>
                                            @foreach ($kategoris as $kategori)
                                                <option value="{{ $kategori->id }}"
                                                    data-title="{{ strtolower($kategori->title) }}"
                                                    {{ old('kategori_id', $post->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                                    {{ ucwords($kategori->title) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('kategori_id')
                                            <div class="error-message text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Form Conditional untuk kategori Pariwisata -->
                                    <div id="usaha-forms"
                                        style="{{ old('kategori_id', $post->kategori_id) == 'pariwisata' || $post->kategori_id == 'pariwisata' ? 'display: block;' : 'display: none;' }}">
                                        <div class="mb-3">
                                            <label for="pengelola_usaha" class="form-label">Pengelola Usaha</label>
                                            <input type="text" class="form-control" id="pengelola_usaha"
                                                name="pengelola_usaha" placeholder="Pengelola usaha (optional)"
                                                value="{{ old('pengelola_usaha', $post->pengelola_usaha) }}" />
                                            @error('pengelola_usaha')
                                                <div class="error-message text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="produk_usaha" class="form-label">Produk Usaha</label>
                                            <input type="text" class="form-control" id="produk_usaha"
                                                name="produk_usaha" placeholder="Produk usaha (optional)"
                                                value="{{ old('produk_usaha', $post->produk_usaha) }}" />
                                            @error('produk_usaha')
                                                <div class="error-message text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="kontak_pengelola" class="form-label">Kontak Pengelola</label>
                                            <input type="text" class="form-control" id="kontak_pengelola"
                                                name="kontak_pengelola" placeholder="Kontak pengelola usaha (optional)"
                                                value="{{ old('kontak_pengelola', $post->kontak_pengelola) }}" />
                                            @error('kontak_pengelola')
                                                <div class="error-message text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="1" {{ old('status', $post->status) == 1 ? 'selected' : '' }}>
                                            Diterbitkan</option>
                                        <option value="0" {{ old('status', $post->status) == 0 ? 'selected' : '' }}>
                                            Draf</option>
                                    </select>
                                    @error('status')
                                        <div class="error-message text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="enable_comment" class="form-label">Aktifkan Komentar</label>
                                    <select class="form-select" id="enable_comment" name="enable_comment">
                                        <option value="1"
                                            {{ old('enable_comment', $post->enable_comment) == 1 ? 'selected' : '' }}>Ya
                                        </option>
                                        <option value="0"
                                            {{ old('enable_comment', $post->enable_comment) == 0 ? 'selected' : '' }}>Tidak
                                        </option>
                                    </select>
                                    @error('enable_comment')
                                        <div class="error-message text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('backend.posting.index') }}" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary">Perbarui</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        window.onload = function() {
            $(document).ready(function() {
                $('#konten').summernote({
                    height: 300,
                    placeholder: 'Masukkan konten di sini...',
                    toolbar: [
                        ['style', ['bold', 'italic', 'underline', 'clear']],
                        ['font', ['strikethrough', 'superscript', 'subscript']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link', 'picture', 'video']],
                        ['view', ['fullscreen', 'codeview', 'help']]
                    ]
                });
            });
        };
        // Menghasilkan slug otomatis berdasarkan judul
        document.getElementById('judul').addEventListener('input', function() {
            let judul = this.value;
            let slug = judul.toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^[-]+|[-]+$/g, '');
            document.getElementById('slug').value = slug;
        });

        // Tampilkan form usaha jika kategori adalah Pariwisata
        document.getElementById('kategori').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const categoryTitle = selectedOption.getAttribute('data-title');
            const usahaForms = document.getElementById('usaha-forms');

            // Reset nilai form usaha jika kategori bukan 'pariwisata'
            if (categoryTitle !== 'pariwisata') {
                document.getElementById('pengelola_usaha').value = ''; // Reset Pengelola Usaha
                document.getElementById('produk_usaha').value = ''; // Reset Produk Usaha
                document.getElementById('kontak_pengelola').value = ''; // Reset Kontak Pengelola
            }

            // Menampilkan atau menyembunyikan form usaha berdasarkan kategori
            if (categoryTitle === 'pariwisata') {
                usahaForms.style.display = 'block';
            } else {
                usahaForms.style.display = 'none';
            }
        });

        // Cek kategori yang sudah dipilih saat halaman pertama kali dimuat
        window.addEventListener('DOMContentLoaded', function() {
            const selectedOption = document.getElementById('kategori').options[document.getElementById('kategori')
                .selectedIndex];
            const categoryTitle = selectedOption.getAttribute('data-title');
            const usahaForms = document.getElementById('usaha-forms');

            // Jika kategori 'pariwisata', tampilkan form usaha
            if (categoryTitle === 'pariwisata') {
                usahaForms.style.display = 'block';
            }
        });
    </script>
@endsection
