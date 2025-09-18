@extends('frontend.master')
@section('content')
    <style>
        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3) translateY(50px);
            }

            50% {
                opacity: 1;
                transform: scale(1.1) translateY(-10px);
            }

            70% {
                transform: scale(0.95) translateY(5px);
            }

            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes shimmer {
            0% {
                left: -100%;
            }

            100% {
                left: 100%;
            }
        }

        @keyframes celebrate {
            0% {
                opacity: 0;
                font-size: 20px;
                transform: translateY(100px);
            }

            50% {
                opacity: 1;
                font-size: 60px;
                transform: translateY(-20px);
            }

            100% {
                opacity: 0;
                font-size: 80px;
                transform: translateY(-100px);
            }
        }

        /* Perbaikan untuk loading spinner */
        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Hover effects untuk buttons */
        .chatbot-download-btn:hover {
            transform: translateY(-4px) scale(1.05) !important;
            box-shadow: 0 12px 35px rgba(40, 167, 69, 0.5) !important;
        }

        /* Pulse effect untuk important buttons */
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(40, 167, 69, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(40, 167, 69, 0);
            }
        }

        .chatbot-download-button {
            animation: pulse 2s infinite;
        }

        /* Responsive design untuk mobile */
        @media (max-width: 768px) {
            .chatbot-download-button {
                margin: 15px 0 !important;
                padding: 20px !important;
            }

            .chatbot-download-btn {
                padding: 15px 25px !important;
                font-size: 16px !important;
            }
        }
    </style>
    <main class="main">
        @include('frontend.layanan-mandiri.index')
        <!-- Section -->
        <!-- Chatbot Component -->
        <div class="chatbot-container">
            <div class="chatbot-toggle" id="chatbot-toggle">
                <i class="fas fa-comments"></i> Layanan Interaktif Surat
            </div>
            <div class="chatbot-box" id="chatbot-box">
                <div class="chatbot-header">
                    <h5>Chatbot Layanan Desa</h5>
                    <button type="button" class="btn-close" id="chatbot-close"></button>
                </div>
                <div class="chatbot-messages" id="chatbot-messages">
                    <!-- Chat messages will appear here -->
                </div>
                <div class="chatbot-input">
                    <input type="text" id="chatbot-input-field" class="form-control" placeholder="Ketik pesan...">
                    <button id="chatbot-send" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- End Section -->
        <!-- Slider Section -->
        <section id="slider" class="slider section dark-background">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="swiper init-swiper">
                    <script type="application/json" class="swiper-config">
                        {
                            "loop": true,
                            "speed": 900,
                            "autoplay": {
                                "delay": 6000
                            },
                            "slidesPerView": 1,
                            "centeredSlides": true,
                            "pagination": {
                                "el": ".swiper-pagination",
                                "type": "bullets",
                                "clickable": true
                            },
                            "navigation": {
                                "nextEl": ".swiper-button-next",
                                "prevEl": ".swiper-button-prev"
                            }
                        }
                    </script>

                    <div class="swiper-wrapper">
                        @foreach ($sliderPosts as $post)
                            <div class="swiper-slide" style="position: relative; height: 100vh;">
                                <!-- Menambah tinggi slider 100% viewport height -->
                                <!-- Container Gambar tanpa latar belakang abu-abu -->
                                <div class="image-container"
                                    style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; overflow: hidden;">
                                    <img src="{{ asset('storage/' . $post->gambar) }}" alt="{{ $post->judul }}"
                                        class="slide-image">
                                </div>

                                <!-- Container Teks dengan Background Transparan atau Lebih Gelap -->
                                <div class="text-container"
                                    style="position: absolute; bottom: 20px; left: 0; right: 0; background: rgba(0, 0, 0, 0.5); padding: 20px; color: white; text-align: center; transition: all 0.3s ease;">
                                    <h2>
                                        <a href="{{ route('frontend.posting', $post->slug) }}"
                                            style="font-size: 32px; color: white; font-weight: bold; text-decoration: none; text-shadow: 2px 2px 5px rgba(255, 255, 255, 0.4); transition: transform 0.4s ease-in-out;">
                                            {{ $post->judul }}
                                        </a>
                                    </h2>
                                    <p
                                        style="font-size: 16px; margin-top: 10px; line-height: 1.5; color: #f1f1f1; opacity: 0.9;">
                                        {!! Str::limit(strtolower(strip_tags($post->konten)), 50) !!}
                                    </p>
                                    <a href="{{ route('frontend.posting', $post->slug) }}"
                                        style="margin-top: 15px; display: inline-block; color: #f9c83e; font-weight: bold; text-decoration: none; padding: 8px 20px; background-color: #333; border-radius: 30px; transition: background-color 0.3s ease;">
                                        Baca Selengkapnya
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Navigasi dan Pagination -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </section>

        <style>
            /* Gambar Slider */
            .slide-image {
                width: 100%;
                height: 100%;
                object-fit: cover;
                /* Agar gambar memenuhi seluruh kontainer tanpa terpotong */
                transition: transform 0.5s ease-in-out;
            }

            /* Efek Parallax pada Gambar */
            .swiper-slide:hover .slide-image {
                transform: scale(1.05);
            }

            /* Teks Slider dengan Background Transparan */
            .text-container {
                background: rgba(0, 0, 0, 0.5);
                /* Transparan dengan sedikit gelap */
                padding: 20px;
                color: white;
                text-align: center;
                opacity: 0;
                transform: translateY(50px);
                transition: opacity 0.5s ease, transform 0.5s ease;
            }

            .swiper-slide:hover .text-container {
                opacity: 1;
                transform: translateY(0);
            }

            /* Efek hover pada Judul */
            .text-container h2 a:hover {
                transform: translateY(-5px);
                color: #f9c83e;
            }

            /* Tombol Baca Selengkapnya */
            .text-container a:hover {
                background-color: #f9c83e;
                color: #333;
                transform: scale(1.05);
            }

            /* Tampilan Responsif */
            @media (max-width: 768px) {
                .text-container h2 a {
                    font-size: 24px;
                }

                .text-container p {
                    font-size: 14px;
                }
            }

            /* Menambahkan gaya pada tombol navigasi */
            .swiper-button-next,
            .swiper-button-prev {
                background-color: rgba(0, 0, 0, 0.5);
                /* Menambahkan latar belakang transparan agar lebih terlihat */
                color: white;
                /* Warna tombol */
                border-radius: 50%;
                /* Membuat tombol bulat */
                padding: 10px;
                /* Menambah padding agar tombol lebih besar */
                z-index: 10;
                /* Agar tombol tetap di atas konten slider */
            }

            .swiper-button-next:hover,
            .swiper-button-prev:hover {
                background-color: #f9c83e;
                /* Warna latar belakang saat hover */
                color: #333;
                /* Warna teks saat hover */
            }

            /* Menambah jarak tombol dari tepi slider agar lebih mudah diakses */
            .swiper-button-next {
                right: 10px;
            }

            .swiper-button-prev {
                left: 10px;
            }

            /* Menambah efek hover pada tombol */
            .swiper-button-next,
            .swiper-button-prev {
                transition: all 0.3s ease;
            }
        </style>
        <!-- End Slider Section -->

        <section id="counts" class="section my-5">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="swiper counts-slider">
                    <div class="swiper-wrapper">
                        <!-- Slide Warga -->
                        <div class="swiper-slide">
                            <div class="card text-center shadow custom-card card-warga">
                                <div class="background-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="card-body py-5">
                                    <h4 class="card-title">Warga</h4>
                                    <p class="card-text display-4">{{ $wargaCount }}</p>
                                </div>
                            </div>
                        </div>
                        <!-- Slide RT -->
                        <div class="swiper-slide">
                            <div class="card text-center shadow custom-card card-rt">
                                <div class="background-icon">
                                    <i class="fas fa-home"></i>
                                </div>
                                <div class="card-body py-5">
                                    <h4 class="card-title">RT</h4>
                                    <p class="card-text display-4">{{ $rtCount }}</p>
                                </div>
                            </div>
                        </div>
                        <!-- Slide RW -->
                        <div class="swiper-slide">
                            <div class="card text-center shadow custom-card card-rw">
                                <div class="background-icon">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div class="card-body py-5">
                                    <h4 class="card-title">RW</h4>
                                    <p class="card-text display-4">{{ $rwCount }}</p>
                                </div>
                            </div>
                        </div>
                        <!-- Slide Dusun -->
                        <div class="swiper-slide">
                            <div class="card text-center shadow custom-card card-dusun">
                                <div class="background-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="card-body py-5">
                                    <h4 class="card-title">Dusun</h4>
                                    <p class="card-text display-4">{{ $dusunCount }}</p>
                                </div>
                            </div>
                        </div>
                        <!-- Slide Laki-Laki -->
                        <div class="swiper-slide">
                            <div class="card text-center shadow custom-card card-laki">
                                <div class="background-icon">
                                    <i class="fas fa-male"></i>
                                </div>
                                <div class="card-body py-5">
                                    <h4 class="card-title">Laki-Laki</h4>
                                    <p class="card-text display-4">{{ $lakiCount }}</p>
                                </div>
                            </div>
                        </div>
                        <!-- Slide Perempuan -->
                        <div class="swiper-slide">
                            <div class="card text-center shadow custom-card card-perempuan">
                                <div class="background-icon">
                                    <i class="fas fa-female"></i>
                                </div>
                                <div class="card-body py-5">
                                    <h4 class="card-title">Perempuan</h4>
                                    <p class="card-text display-4">{{ $perempuanCount }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Pagination dihilangkan -->
                </div>
            </div>
        </section>

        <section id="cek-nik-kk" class="section my-5">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row align-items-center bg-light p-4 rounded shadow">
                    <!-- Teks Informasi di Kiri -->
                    <div class="col-md-6">
                        <h4 class="font-weight-bold text-primary">Apakah NIK/KK Anda Sudah Terdaftar Pada Sistem?</h4>
                        <p class="text-muted">Silakan cek NIK/KK Anda apakah sudah terdaftar atau terdaftar sebagai
                            penerima
                            bantuan.</p>
                    </div>
                    <!-- Kolom Pencarian di Kanan -->
                    <div class="col-md-6">
                        <div class="input-group">
                            <input type="text" id="nikInput" class="form-control border-primary me-2"
                                placeholder="Masukkan NIK/KK Anda" aria-label="Masukkan NIK/KK Anda">
                            <button class="btn btn-primary" type="button" onclick="cekNik()">Cek</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Modal Bootstrap 5 -->
        <div class="modal fade" id="cekNikModal" tabindex="-1" aria-labelledby="cekNikModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="cekNikModalLabel">Hasil Pengecekan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="modalContent">
                        <!-- Hasil akan ditampilkan di sini -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>


        <!-- Culture Category Section -->
        <section id="culture-category" class="culture-category section">
            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <div class="section-title-container d-flex align-items-center justify-content-between">
                    <h2>Berita Terbaru</h2>
                </div>
            </div>
            <!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row">
                    <div class="col-md-9">
                        @foreach ($allPosts as $post)
                            <div class="d-lg-flex post-entry">
                                <a href="{{ route('frontend.posting', $post->slug) }}"
                                    class="me-4 thumbnail mb-4 mb-lg-0 d-inline-block">
                                    <img src="{{ asset('storage/' . $post->gambar) }}" alt="{{ $post->judul }}"
                                        class="img-fluid" style="width: 100%; height: 400px; object-fit: cover;">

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

                        <!-- Tombol Tampilkan Semua di Bawah Daftar Berita -->
                        <div class="text-center mt-4">
                            <a href="{{ route('frontend.berita') }}" class="btn btn-dark btn-lg mb-5">
                                Tampilkan Semua
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="widget-item shadow-sm p-3 text-white"
                            style="border-radius: 10px; background: #060606;">
                            <h3 class="widget-title text-white">Video</h3>
                            <div class="list-group-item p-2 shadow-sm"
                                style="border-radius: 8px; margin-bottom: 10px; transition: 0.3s ease-in-out; background: #060606; color: white;">
                                <div class="ratio ratio-16x9"
                                    style="background: #060606; border-radius: 8px; overflow: hidden;">
                                    <iframe src="https://www.youtube.com/embed/2Manrn2cW1k" title="YouTube Video"
                                        allowfullscreen style="border: none;"></iframe>
                                </div>
                                <h6 class="mt-2 text-white text-center">Desa Cikedokan</h6>
                            </div>
                        </div>
                        <div class="widget-item shadow-sm p-3 text-white"
                            style="border-radius: 10px; background: #060606;">
                            <h3 class="widget-title text-white">Nyamuk Kebon</h3>
                            <div class="list-group-item p-2 shadow-sm"
                                style="border-radius: 8px; margin-bottom: 10px; transition: 0.3s ease-in-out; background: #060606; color: white;">
                                <div class="ratio ratio-16x9"
                                    style="background: #060606; border-radius: 8px; overflow: hidden;">
                                    <iframe src="https://www.youtube.com/embed/FV5pQtdTm5s?si=em8RgdlPq4ukz3VN"
                                        title="YouTube Video" allowfullscreen style="border: none;"></iframe>
                                </div>
                                <h6 class="mt-2 text-white text-center">Desa Cikedokan</h6>
                            </div>
                        </div>
                        <div class="widget-item shadow-sm p-3 text-white"
                            style="border-radius: 10px; background: #060606;">
                            <h3 class="widget-title text-white">Kategori</h3>
                            <div class="list-group">
                                @foreach ($categories as $category)
                                    <a href="{{ route('frontend.kategori', $category->slug) }}"
                                        class="list-group-item list-group-item-action d-flex align-items-center p-2 shadow-sm"
                                        style="border-radius: 8px; margin-bottom: 10px; transition: 0.3s ease-in-out; background: #060606; color: white;">
                                        <div class="me-3">
                                            <i class="fas fa-folder text-primary fa-lg"></i>
                                        </div>
                                        <h6 class="mb-0 text-white">{{ $category->title }}</h6>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="widget-item shadow-sm p-3 mt-4 text-white" data-aos="fade-up" data-aos-duration="800"
                            style="border-radius: 10px; background: #060606;">
                            <h3 class="widget-title text-white">Postingan Populer</h3>
                            @foreach ($populer as $post)
                                <div class="post-item d-flex mb-3 p-2 shadow-sm"
                                    style="border-radius: 8px; background: #060606; color: white; transition: 0.3s ease-in-out;">
                                    <img src="{{ asset('storage/' . $post->gambar) }}" alt=""
                                        style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                                    <div class="ms-3">
                                        <h6 class="mb-1">
                                            <a href="{{ route('frontend.posting', $post->slug) }}" class="text-white">
                                                {{ strtolower(Str::limit($post->judul, 15)) }}
                                            </a>
                                        </h6>
                                        <small class="text-white">
                                            {{ $post->created_at->translatedFormat('d F Y') }} |
                                            {{ $post->views }} views |
                                            {{ $post->kategori->title ?? 'Kategori tidak ditemukan' }}
                                        </small>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <!-- /Culture Category Section -->

        <!-- Pemerintah Category Section -->
        <section id="pemerintah-category" class="pemerintah-category section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <h2 class="text-center mb-2">Daftar Pemerintah Desa</h2>
                <p class="text-center mb-4">Meningkatkan Ilmu Pengetahuan, Keterampilan, Kedisiplinan dan Etos Kerja
                    Pemerintah Desa</p>

                <div class="swiper-container">
                    <div class="swiper-wrapper">
                        @foreach ($pemerintah as $p)
                            <div class="swiper-slide">
                                <div class="card text-center shadow-sm card-hover floating" data-aos="flip-left"
                                    data-aos-duration="800"
                                    style="border-radius: 10px; overflow: hidden; position: relative; transition: all 0.4s ease;">
                                    <div class="glow"></div>
                                    <div class="d-flex justify-content-center mt-3">
                                        <img src="{{ asset('storage/' . $p->thumbnail) }}" class="card-img-top img-fluid"
                                            alt="{{ $p->nama }}"
                                            style="max-width: 350px; height: 250px; object-fit: contain; transition: transform 0.4s;">
                                    </div>
                                    <div class="card-body">
                                        <h6 class="card-title mb-1 small"><strong>{{ $p->nama }}</strong></h6>
                                        <p class="card-text text-muted mb-0 small text-white">{{ $p->niap }}</p>
                                        <p class="card-text text-muted mb-0 small text-white">
                                            {{ ucwords(strtolower($p->jabatan)) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Navigasi Swiper -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </section>
        <!-- End Pemerintah Category Section -->

        <!-- Pariwisata Category Section -->
        <section id="pariwisata-category" class="pariwisata-category section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <h2 class="text-center mb-1">Destinasi Pariwisata</h2>
                <p class="text-center mb-4">Jelajahi keindahan wisata di Desa Cikedokan</p>

                <div class="swiper-container pariwisata-swiper">
                    <div class="swiper-wrapper">
                        @foreach ($pariwisataPosts as $post)
                            <div class="swiper-slide">
                                <div class="card text-center shadow-sm card-hover floating" data-aos="flip-left"
                                    data-aos-duration="800"
                                    style="border-radius: 12px; overflow: hidden; transition: all 0.4s ease; background: #060606; color: white; width: 90%; margin: auto;">
                                    <div class="d-flex justify-content-center mt-3">
                                        <a href="{{ route('frontend.posting', $post->slug) }}">
                                            <img src="{{ asset('storage/' . $post->gambar) }}"
                                                class="card-img-top img-fluid" alt="{{ $post->judul }}"
                                                style="width: 100%; height: 200px; object-fit: cover; border-radius: 10px; transition: transform 0.3s ease-in-out;">
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <h6 class="card-title mb-1 small text-white">
                                            <a href="{{ route('frontend.posting', $post->slug) }}" class="text-white">
                                                <strong>{{ Str::lower(Str::limit($post->judul, 15)) }}</strong>
                                            </a>
                                        </h6>
                                        <p class="card-text small text-white">{{ $post->created_at->format('d M Y') }}</p>
                                        <p class="card-text small text-white">
                                            {{ Str::lower(Str::limit($post->kategori->judul ?? 'Pariwisata', 50)) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Navigasi Swiper -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </section>
        <!-- End Pariwisata Category Section -->

        <!-- Section APBDes -->
        <section id="apbd-section" class="container mt-4">
            <h2 class="text-center mb-4">Laporan APBD & Realisasi</h2>
            <div class="row">
                @foreach ($apbdes as $data)
                    <div class="col-md-4">
                        <div class="card mb-3">
                            <div class="card-body text-center">
                                <h5 class="card-title">APBDes
                                    {{ $data->tahun != '-' ? $data->tahun : 'Data belum diinput' }}</h5>
                                <p class="card-text">
                                    Status:
                                    <strong>
                                        {{ $data->realisasi_status != 'tidak ada data'
                                            ? ($data->realisasi_status == 'ya'
                                                ? 'Sudah Direalisasikan'
                                                : 'Belum Direalisasikan')
                                            : 'Data belum diinput' }}
                                    </strong>
                                </p>
                                @if ($data->id != 'dummy0' && $data->id != 'dummy1' && $data->id != 'dummy2')
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#modalApbdes{{ $data->id }}">
                                        Lihat Detail
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if ($data->id != 'dummy0' && $data->id != 'dummy1' && $data->id != 'dummy2')
                        <!-- Modal Detail APBD -->
                        <div class="modal fade" id="modalApbdes{{ $data->id }}" tabindex="-1"
                            aria-labelledby="modalApbdesLabel{{ $data->id }}" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalApbdesLabel{{ $data->id }}">Detail APBDes
                                            {{ $data->tahun }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        @if ($data->gambar)
                                            <img src="{{ asset('storage/' . $data->gambar) }}" class="img-fluid mb-3"
                                                alt="APBDes {{ $data->tahun }}">
                                        @else
                                            <p class="text-muted">Gambar belum tersedia</p>
                                        @endif
                                        <p>Status:
                                            <strong>{{ $data->realisasi_status == 'ya' ? 'Sudah Direalisasikan' : 'Belum Direalisasikan' }}</strong>
                                        </p>
                                        <p>Tahun: {{ $data->tahun }}</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </section>

        <script>
            // Inisialisasi Swiper untuk slider utama
            document.addEventListener("DOMContentLoaded", function() {
                var mainSwiper = new Swiper(".swiper-container", {
                    loop: false, // Nonaktifkan loop jika jumlah slide kurang
                    slidesPerView: 1,
                    spaceBetween: 10,
                    pagination: {
                        el: ".swiper-pagination",
                        clickable: true,
                    },
                    navigation: {
                        nextEl: ".swiper-button-next",
                        prevEl: ".swiper-button-prev",
                    },
                    breakpoints: {
                        576: {
                            slidesPerView: 2
                        },
                        768: {
                            slidesPerView: 3
                        },
                        992: {
                            slidesPerView: 4
                        },
                        1200: {
                            slidesPerView: 5
                        }
                    }
                });
            });

            // Efek hover pada card
            document.querySelectorAll('.card-hover').forEach((card) => {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;
                    const rotateX = (y - centerY) / 20;
                    const rotateY = (centerX - x) / 20;
                    card.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
                    // Jika menggunakan pseudo-element ::before, pastikan sudah didefinisikan di CSS
                });
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'rotateX(0) rotateY(0)';
                });
            });

            // Inisialisasi Swiper untuk pariwisata-swiper
            document.addEventListener("DOMContentLoaded", function() {
                var pariwisataSwiper = new Swiper(".pariwisata-swiper", {
                    loop: false,
                    slidesPerView: 3,
                    spaceBetween: 15,
                    navigation: {
                        nextEl: ".swiper-button-next",
                        prevEl: ".swiper-button-prev",
                    },
                    pagination: {
                        el: ".swiper-pagination",
                        clickable: true,
                    },
                    breakpoints: {
                        1024: {
                            slidesPerView: 3
                        },
                        768: {
                            slidesPerView: 2
                        },
                        576: {
                            slidesPerView: 1
                        }
                    }
                });

                // Efek hover untuk gambar
                document.querySelectorAll(".card-img-top").forEach(img => {
                    img.addEventListener("mouseenter", () => img.style.transform = "scale(1.05)");
                    img.addEventListener("mouseleave", () => img.style.transform = "scale(1)");
                });
            });

            // Inisialisasi Swiper untuk counts-slider
            document.addEventListener("DOMContentLoaded", function() {
                var countsSlider = new Swiper('.counts-slider', {
                    loop: false,
                    autoplay: {
                        delay: 2500,
                        disableOnInteraction: false,
                    },
                    slidesPerView: 1,
                    spaceBetween: 20,
                    breakpoints: {
                        576: {
                            slidesPerView: 2
                        },
                        768: {
                            slidesPerView: 3
                        },
                        992: {
                            slidesPerView: 4
                        }
                    }
                });
            });

            function cekNik() {
                // Ambil nilai input NIK/KK
                const nik = document.getElementById("nikInput").value;

                // Lakukan fetch ke route yang telah didefinisikan, misalnya '/cek-nik'
                fetch(`/cek-nik?nik_kk=${encodeURIComponent(nik)}`)
                    .then(response => response.json())
                    .then(data => {
                        // Set pesan yang didapatkan ke dalam konten modal
                        document.getElementById("modalContent").innerHTML = data.message;

                        // Buat instance modal dan tampilkan
                        const cekNikModal = new bootstrap.Modal(document.getElementById('cekNikModal'));
                        cekNikModal.show();
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
            }
        </script>
    </main>
@endsection
