@extends('frontend.master')

@section('content')
    <!-- Page Title -->
    <div class="page-title">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">Seluruh Berita Desa Cikedokan</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li class="current">Seluruh Berita Desa Cikedokan</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container section-title" data-aos="fade-up" style="margin-bottom: 20px !important;">
        <div class="section-title-container d-flex align-items-center justify-content-between">
        </div>
    </div>

    <!-- Semua Berita -->
    <section id="all-news" class="all-news section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row">
                <div class="col-md-12">
                    @foreach ($allPosts as $post)
                        <div class="d-lg-flex post-entry mb-4 align-items-start">
                            <a href="{{ route('frontend.posting', $post->slug) }}"
                                class="me-4 thumbnail mb-4 mb-lg-0 d-inline-block">
                                <img src="{{ asset('storage/' . $post->gambar) }}" alt="{{ $post->judul }}"
                                    class="news-image" style="width: 600px; height: 450px; object-fit: cover;">
                            </a>

                            <div>
                                <div class="post-meta">
                                    <span class="date">{{ $post->kategori->nama }}</span>
                                    <span class="mx-1">•</span>
                                    <span>{{ $post->created_at->translatedFormat('d F Y') }}</span>
                                </div>
                                <h3>
                                    <a href="{{ route('frontend.posting', $post->slug) }}">
                                        {{ strtolower($post->judul) }}
                                    </a>
                                </h3>
                                <p>{!! Str::limit(strtolower(strip_tags($post->konten)), 150, '...') !!}</p>
                                <div class="d-flex align-items-center justify-content-between w-100">
                                    <div class="d-flex align-items-center">
                                        <div class="photo"><i class="bi bi-person"></i></div>
                                        <div class="name ms-2">
                                            <h6 class="m-0 p-0 small">{{ $post->user->name ?? 'Guest' }}</h6>
                                        </div>
                                    </div>
                                    <span class="text-muted small">{{ $post->views }} views</span>
                                </div>

                            </div>
                        </div>
                    @endforeach

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        <nav aria-label="Page navigation">
                            <ul class="pagination shadow-sm">
                                <!-- Tombol Previous -->
                                @if ($allPosts->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">&laquo; Prev</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $allPosts->previousPageUrl() }}"
                                            aria-label="Previous">
                                            <span aria-hidden="true">&laquo; Prev</span>
                                        </a>
                                    </li>
                                @endif

                                <!-- Nomor Halaman -->
                                @foreach ($allPosts->links()->elements[0] as $page => $url)
                                    <li class="page-item {{ $page == $allPosts->currentPage() ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                @endforeach

                                <!-- Tombol Next -->
                                @if ($allPosts->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $allPosts->nextPageUrl() }}" aria-label="Next">
                                            <span aria-hidden="true">Next &raquo;</span>
                                        </a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link">Next &raquo;</span>
                                    </li>
                                @endif
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
