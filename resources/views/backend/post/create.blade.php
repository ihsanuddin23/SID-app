@extends('backend.master')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y d-flex justify-content-center align-items-center">
        <div class="col-md-12">
            <div class="card">
                <h5 class="card-header">Postingan</h5>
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
                    <form action="{{ route('backend.posting.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <!-- Kolom Kiri -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="judul">Judul</label>
                                    <input type="text" name="judul" id="judul" class="form-control"
                                        placeholder="Masukkan judul">
                                    @error('judul')
                                        <div class="error-message text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="slug" class="form-label">Slug</label>
                                    <input type="text" class="form-control" id="slug" name="slug"
                                        placeholder="Slug" readonly />
                                </div>
                                <div class="mb-3">
                                    <label for="gambar" class="form-label">Unggah Gambar</label>
                                    <input type="file" class="form-control" id="gambar" name="gambar"
                                        accept="image/*">
                                    @error('gambar')
                                        <div class="error-message text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="gambar1" class="form-label">Unggah Gambar 1</label>
                                    <input type="file" class="form-control" id="gambar1" name="gambar1"
                                        accept="image/*">
                                    @error('gambar1')
                                        <div class="error-message text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="gambar2" class="form-label">Unggah Gambar 2</label>
                                    <input type="file" class="form-control" id="gambar2" name="gambar2"
                                        accept="image/*">
                                    @error('gambar2')
                                        <div class="error-message text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="gambar2" class="form-label">Unggah Gambar 3</label>
                                    <input type="file" class="form-control" id="gambar2" name="gambar2"
                                        accept="image/*">
                                    @error('gambar2')
                                        <div class="error-message text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="konten" class="form-label">Konten</label>
                                    <textarea class="form-control" id="konten" name="konten">{{ old('konten') }}</textarea>
                                    @error('konten')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Kolom Kanan -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kategori_id" class="form-label">Kategori</label>
                                    <select class="form-select" id="kategori_id" name="kategori_id">
                                        <option value="">Pilih Kategori</option>
                                        @foreach ($kategoris as $kategori)
                                            <option value="{{ $kategori->id }}"
                                                data-title="{{ strtolower($kategori->title) }}"
                                                {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                                {{ ucwords(strtolower($kategori->title)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kategori_id')
                                        <div class="error-message text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Form Conditional -->
                                <div id="usaha-forms" style="display: none;">
                                    <div class="mb-3">
                                        <label for="pengelola_usaha" class="form-label">Pengelola Usaha</label>
                                        <input type="text" class="form-control" id="pengelola_usaha"
                                            name="pengelola_usaha" placeholder="Pengelola usaha (optional)" />
                                        @error('pengelola_usaha')
                                            <div class="error-message text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="produk_usaha" class="form-label">Produk Usaha</label>
                                        <input type="text" class="form-control" id="produk_usaha" name="produk_usaha"
                                            placeholder="Produk usaha (optional)" />
                                        @error('produk_usaha')
                                            <div class="error-message text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="kontak_pengelola" class="form-label">Kontak Pengelola</label>
                                        <input type="text" class="form-control" id="kontak_pengelola"
                                            name="kontak_pengelola" placeholder="Kontak pengelola usaha (optional)" />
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
                                    <option value="1" selected>Diterbitkan</option>
                                    <option value="0">Draf</option>
                                </select>
                                @error('status')
                                    <div class="error-message text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="enable_comment" class="form-label">Aktifkan Komentar</label>
                                <select class="form-select" id="enable_comment" name="enable_comment">
                                    <option value="1" selected>Ya</option>
                                    <option value="0">Tidak</option>
                                </select>
                                @error('enable_comment')
                                    <div class="error-message text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-secondary">Reset</button>
                            <button type="submit" class="btn btn-primary">Tambah</button>
                        </div>
                    </form>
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
        // Menghasilkan slug otomatis berdasarkan judul
        document.getElementById('judul').addEventListener('input', function() {
            let judul = this.value;
            let slug = judul.toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^[-]+|[-]+$/g, '');
            document.getElementById('slug').value = slug;
        });

        document.getElementById('kategori_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const categoryTitle = selectedOption.getAttribute('data-title');
            const usahaForms = document.getElementById('usaha-forms');

            if (categoryTitle && categoryTitle.toLowerCase() === 'pariwisata') {
                usahaForms.style.display = 'block';
            } else {
                usahaForms.style.display = 'none';
            }
        });
    </script>
@endsection
