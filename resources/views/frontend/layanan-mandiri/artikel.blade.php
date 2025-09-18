@extends('frontend.master')
@section('content')
    @if (session('success'))
        <script>
            Swal.fire({
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        </script>
    @endif

    <main class="main">
        <div class="page-title">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-1">Tambah Artikel Pariwisata</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li class="current">Tambah Artikel Pariwisata</li>
                    </ol>
                </nav>
            </div>
        </div>

        @include('frontend.layanan-mandiri.index')

        <section class="section py-5">
            <div class="container">
                <div class="mb-4 text-center">
                    <h4 class="fw-bold text-dark">Buat Artikel</h4>
                    <p class="text-muted">Silakan isi formulir artikel dengan lengkap.</p>
                </div>
                <div class="row bg-light p-4 rounded shadow-lg">
                    <div class="col-md-12">
                        <form action="{{ route('frontend.layanan.mandiri.storeArtikel') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-bold">Judul Artikel</label>
                                <input type="text" name="judul"
                                    class="form-control @error('judul') is-invalid @enderror"
                                    placeholder="Masukkan judul artikel" value="{{ old('judul') }}">
                                @error('judul')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark">Kategori Desa</label>
                                <select name="kategori_id"
                                    class="form-select text-dark @error('kategori_id') is-invalid @enderror">
                                    <option value="" disabled selected class="text-dark">Pilih kategori</option>
                                    @foreach ($kategori as $item)
                                        <option value="{{ $item->id }}" class="text-dark"
                                            {{ old('kategori_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kategori_id')
                                    <div class="invalid-feedback text-dark">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Gambar Utama</label>
                                <input type="file" name="gambar"
                                    class="form-control @error('gambar') is-invalid @enderror">
                                @error('gambar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Gambar 1</label>
                                <input type="file" name="gambar1"
                                    class="form-control @error('gambar1') is-invalid @enderror">
                                @error('gambar1')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Gambar 2</label>
                                <input type="file" name="gambar2"
                                    class="form-control @error('gambar2') is-invalid @enderror">
                                @error('gambar2')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Gambar 3</label>
                                <input type="file" name="gambar3"
                                    class="form-control @error('gambar3') is-invalid @enderror">
                                @error('gambar3')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark">Isi Artikel</label>
                                <textarea name="konten" id="summernote" class="form-control @error('konten') is-invalid @enderror" rows="6">{{ old('konten') }}</textarea>
                                @error('konten')
                                    <div class="invalid-feedback text-dark">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Produk/Usaha</label>
                                <input type="text" name="produk_usaha"
                                    class="form-control @error('produk_usaha') is-invalid @enderror"
                                    placeholder="Masukkan nama produk/usaha" value="{{ old('produk_usaha') }}">
                                @error('produk_usaha')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Pengelola</label>
                                <input type="text" name="pengelola_usaha" class="form-control"
                                    value="{{ Session::has('warga') ? Session::get('warga')->nama : old('pengelola_usaha') }}"
                                    readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Nomor Kontak Pengelola</label>
                                <input type="text" name="kontak_pengelola"
                                    class="form-control @error('kontak_pengelola') is-invalid @enderror"
                                    placeholder="Masukkan nomor kontak" value="{{ old('kontak_pengelola') }}">
                                @error('kontak_pengelola')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-dark w-100 mt-3">
                                <i class="fa fa-paper-plane"></i> Kirim Artikel
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#summernote').summernote({
                placeholder: 'Tulis isi artikel di sini...',
                tabsize: 2,
                height: 300,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['strikethrough', 'superscript', 'subscript']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
        });
    </script>
@endsection
