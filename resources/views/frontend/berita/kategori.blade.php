@extends('frontend.master')

@section('content')
    <!-- Page Title -->
    <div class="page-title">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0"> {{ ucfirst($kategori->slug) }} Desa Cikedokan</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li class="current">{{ ucfirst($kategori->slug) }} Desa Cikedokan</li>
                </ol>
            </nav>
        </div>
    </div>


    <div class="container section-title" data-aos="fade-up" style="margin-bottom: 20px !important;">
        <div class="section-title-container d-flex align-items-center justify-content-between">
        </div>
    </div>
    <section id="category-news" class="category-news section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row">
                <div class="col-md-12">
                    @forelse ($posts as $post)
                        <div class="d-lg-flex post-entry mb-4 align-items-center">
                            <a href="{{ route('frontend.posting', $post->slug) }}"
                                class="me-4 thumbnail mb-4 mb-lg-0 d-inline-block">
                                <img src="{{ asset('storage/' . $post->gambar) }}" alt="{{ $post->judul }}"
                                    class="news-image" style="width: 700px; height: 300px; object-fit: cover;">
                            </a>

                            <div>
                                <div class="post-meta">
                                    <span class="date">{{ $post->kategori->nama }}</span>
                                    <span class="mx-1">•</span>
                                    <span>{{ $post->created_at->translatedFormat('d F Y') }}</span>
                                </div>
                                <h3>
                                    <a href="{{ route('frontend.posting', $post->slug) }}">
                                        {{ ucfirst($post->judul) }}
                                    </a>
                                </h3>
                                <p>{!! Str::limit(strtolower(strip_tags($post->konten)), 150) !!}</p>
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
                    @empty
                        <p class="text-center">Tidak ada berita untuk kategori ini.</p>
                    @endforelse



                </div>
            </div>
        </div>
    </section>
@endsection
