@extends('frontend.master')

@section('content')
    <main class="main">
        <!-- Page Title -->
        <div class="page-title">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-1">Pemerintah Desa Cikedokan</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li class="current">Pemerintah Desa Cikedokan</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- End Page Title -->

        @include('frontend.layanan-mandiri.index')

        <!-- Section -->
        <section class="starter-section section">
            <div class="container-default bg-gray">
                <div class="container">
                    <div class="row">
                        <!-- Daftar Pemerintah (8 kolom) -->
                        <div class="col-md-8">
                            @foreach ($pemerintah as $data)
                                <div class="card mb-4 shadow-lg animate__animated animate__fadeInUp animated-card"
                                    data-aos="fade-up" data-aos-duration="1000">
                                    <div class="row g-0 d-flex align-items-stretch">
                                        <div class="col-md-4 col-sm-12">
                                            <div class="block-foto-pemerintah p-3 text-center">
                                                <img src="{{ asset('storage/' . $data->thumbnail) }}"
                                                    class="img-fluid rounded border border-primary foto-pemerintah"
                                                    alt="{{ $data->nama }}">
                                            </div>
                                            <div class="text-center mt-3 mb-3">
                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#tupoksiModal{{ $data->id }}">
                                                    <i class="fa fa-info-circle"></i> Tupoksi Jabatan
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-8 col-sm-12">
                                            <div class="card-body d-flex flex-column">
                                                <table class="table table-hover">
                                                    <tbody>
                                                        <tr>
                                                            <th scope="row">Nama</th>
                                                            <td>{{ $data->nama }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Jabatan</th>
                                                            <td>{{ $data->jabatan }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">NIAP</th>
                                                            <td>{{ $data->niap }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Tempat, Tanggal Lahir</th>
                                                            <td>{{ $data->tempat_lahir }},
                                                                {{ \Carbon\Carbon::parse($data->tanggal_lahir)->translatedFormat('d F Y') }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Agama</th>
                                                            <td>{{ $data->agama }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Pendidikan Terakhir</th>
                                                            <td>{{ $data->pendidikan_terakhir }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Nomor SK</th>
                                                            <td>{{ $data->nomor_sk ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Tanggal SK</th>
                                                            <td>{{ \Carbon\Carbon::parse($data->tanggal_sk)->translatedFormat('d F Y') }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Masa Jabatan</th>
                                                            <td>{{ $data->masa_jabatan }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Status</th>
                                                            <td>{{ $data->status }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Tupoksi -->
                                <div class="modal fade" id="tupoksiModal{{ $data->id }}" tabindex="-1"
                                    aria-labelledby="tupoksiModalLabel{{ $data->id }}" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="tupoksiModalLabel{{ $data->id }}">
                                                    Tupoksi {{ $data->jabatan }} - {{ $data->nama }}
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Jabatan:</strong> {{ $data->jabatan }}</p>
                                                <p><strong>Deskripsi Tupoksi Jabatan:</strong>
                                                    {{ ucwords(strtolower($data->tupoksi_jabatan)) }}
                                                </p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Widget Kategori (4 kolom) -->
                        <div class="col-md-4">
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

                            <div class="widget-item shadow-sm p-3 mt-4 text-white" data-aos="fade-up"
                                data-aos-duration="800" style="border-radius: 10px; background: #060606;">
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
                    </div><!-- /.row -->
                </div>
            </div>
        </section>
    </main>
@endsection
