@extends('backend.master')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card shadow-lg border-0 rounded">
                        <div class="card-header bg-info text-white text-center py-4">
                            <h3 class="mb-0">
                                <i class="fas fa-file-alt me-2"></i> Detail Postingan
                            </h3>
                        </div>
                        <div class="card-body p-5">
                            <!-- Baris Judul dan Slug -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h5 class="text-muted">Judul</h5>
                                    <p class="fs-5 fw-semibold text-dark">{{ $post->judul }}</p>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="text-muted">Slug</h5>
                                    <p class="fs-5 fw-semibold text-dark">{{ $post->slug }}</p>
                                </div>
                            </div>

                            <!-- Baris Konten -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <h5 class="text-muted">Konten</h5>
                                    <div class="border rounded p-3" style="min-height: 150px;">
                                        {!! $post->konten !!}
                                    </div>
                                </div>
                            </div>

                            <!-- Baris Kategori & Gambar -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h5 class="text-muted">Kategori</h5>
                                    <p class="fs-5 fw-semibold text-dark">{{ $post->kategori->title ?? '-' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="text-muted">Gambar</h5>
                                    @if ($post->gambar)
                                        <img src="{{ asset('storage/' . $post->gambar) }}" alt="Gambar Postingan"
                                            class="img-fluid rounded" style="max-width: 200px; height: auto;">
                                    @else
                                        <p class="fs-5 fw-semibold text-dark">Tidak ada gambar.</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Baris Data Usaha (jika kategori Pariwisata) -->
                            @if (isset($post->kategori->title) && strtolower($post->kategori->title) == 'pariwisata')
                                <div class="row mb-4">
                                    <div class="col-md-4">
                                        <h5 class="text-muted">Pengelola Usaha</h5>
                                        <p class="fs-5 fw-semibold text-dark">{{ $post->pengelola_usaha }}</p>
                                    </div>
                                    <div class="col-md-4">
                                        <h5 class="text-muted">Produk Usaha</h5>
                                        <p class="fs-5 fw-semibold text-dark">{{ $post->produk_usaha }}</p>
                                    </div>
                                    <div class="col-md-4">
                                        <h5 class="text-muted">Kontak Pengelola</h5>
                                        <p class="fs-5 fw-semibold text-dark">{{ $post->kontak_pengelola }}</p>
                                    </div>
                                </div>
                            @endif

                            <!-- Baris Status dan Komentar -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h5 class="text-muted">Status</h5>
                                    <p class="fs-5 fw-semibold text-dark">
                                        {{ $post->status ? 'Diterbitkan' : 'Draf' }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="text-muted">Aktifkan Komentar</h5>
                                    <p class="fs-5 fw-semibold text-dark">
                                        {{ $post->enable_comment ? 'Ya' : 'Tidak' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Tombol Aksi -->
                            <div class="d-flex justify-content-end mt-4">
                                <a href="{{ route('backend.posting.index') }}" class="btn btn-outline-secondary me-2">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                                <a href="{{ route('backend.posting.edit', $post->id) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
