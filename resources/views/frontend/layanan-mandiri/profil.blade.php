@extends('frontend.master')
@section('content')
    <!-- CSS tambahan untuk menyelaraskan titik dua -->
    <style>
        /* Pastikan semua elemen th pada tabel memiliki posisi relatif */
        .table th {
            position: relative;
            padding-right: 10px;
            text-align: left;
        }

        /* Tambahkan titik dua secara otomatis dan posisikan secara absolut */
        .table th::after {
            content: ":";
            position: absolute;
            right: 10px;
        }

        /* Opsional: atur padding pada td agar jaraknya serasi */
        .table td {
            padding-left: 20px;
        }

        .table th {
            width: 200px;
            /* Sesuaikan lebar sesuai kebutuhan */
            white-space: nowrap;
            /* Mencegah teks dalam <th> terpotong */
        }
    </style>

    <main class="main">
        <!-- Page Title -->
        <div class="page-title">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-1">Profil Penduduk Cikedokan</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li class="current">Profil Penduduk Cikedokan</li>
                    </ol>
                </nav>
            </div>
        </div>

        @include('frontend.layanan-mandiri.index')

        <section id="bio-section" class="bio-section my-5 py-5">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row justify-content-center">
                    <div class="col-md-3">
                        <div class="card text-center shadow-lg rounded-lg p-4 bg-white" style="border: 2px solid #060606;">
                            <div class="bio-icon bg-light d-flex justify-content-center align-items-center rounded-circle mx-auto shadow"
                                style="width: 120px; height: 120px;">
                                <i class="fas fa-user fa-4x text-dark"></i>
                            </div>
                            <h5 class="mt-3 font-weight-bold text-dark">{{ $warga->nama }}</h5>
                            <p class="text-muted">NIK: {{ $warga->nik }}</p>

                            <!-- Button Cetak Kartu Keluarga -->
                            <a href="{{ route('frontend.layanan.mandiri.cetakKK', $warga->id) }}"
                                class="btn btn-primary w-100 py-2 mt-2" target="_blank">
                                <i class="fas fa-print"></i> Cetak Kartu Keluarga
                            </a>

                            <!-- Button Cetak Biodata -->
                            <a href="{{ route('frontend.layanan.mandiri.cetak_biodata') }}"
                                class="btn btn-primary w-100 py-2 mt-2">
                                <i class="fas fa-print"></i> Cetak Biodata
                            </a>

                            <!-- Button Ubah Biodata -->
                            <button type="button" class="btn btn-warning w-100 py-2 mt-2" data-bs-toggle="modal"
                                data-bs-target="#ubahBiodataModal">
                                <i class="fas fa-edit"></i> Ubah Biodata
                            </button>

                            <!-- Button Logout -->
                            <form action="{{ route('frontend.layanan.mandiri.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger w-100 py-2 mt-2">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Modal Ubah Biodata -->
                    <div class="modal fade" id="ubahBiodataModal" tabindex="-1" aria-labelledby="ubahBiodataLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title text-primary" id="ubahBiodataLabel"><i
                                            class="fas fa-info-circle"></i> Informasi Pemuktahiran Data</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p>Untuk pemuktahiran data kependudukan, silakan hubungi Operator atau datang ke Kantor
                                        Desa Cikedokan.</p>
                                    <p>Sertakan persyaratan kelengkapan dokumen:</p>
                                    <ul>
                                        <li>KTP/E-KTP</li>
                                        <li>Kartu Keluarga</li>
                                        <li>Akta Kelahiran</li>
                                        <li>Ijazah Terakhir (apabila tidak memiliki Akta Kelahiran)</li>
                                    </ul>
                                    <p>Untuk memudahkan pemuktahiran data, silakan hubungi nomor telepon.</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-9">
                        <div class="card shadow-lg rounded-lg p-4 bg-white" style="border: 2px solid #060606;">

                            <h4 class="text-center font-weight-bold mb-4 text-dark">Data Penduduk</h4>

                            <!-- Data Personal -->
                            <div class="table-responsive">
                                <h5 class="text-primary"><i class="fas fa-id-card"></i> Data Personal</h5>
                                <table class="table table-striped table-bordered">
                                    <tbody>
                                        <tr>
                                            <th class="bg-light">Nama</th>
                                            <td class="text-capitalize">{{ $warga->nama }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">NIK</th>
                                            <td>{{ $warga->nik }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Nomor KK</th>
                                            <td>{{ $warga->nomor_kk }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">TTL</th>
                                            <td>{{ $warga->tempat_lahir }}, {{ $warga->tanggal_lahir }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Alamat</th>
                                            <td>
                                                {{ $warga->alamat_sekarang }},
                                                DUSUN {{ $warga->dusun->no_dusun ?? '-' }}
                                                RT. {{ $warga->identitasRt->nomor_rt ?? '-' }}
                                                RW. {{ $warga->identitasRw->nomor_rw ?? '-' }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <th class="bg-light">Jenis Kelamin</th>
                                            <td>{{ $warga->jenis_kelamin }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Data Biografi -->
                            <div class="table-responsive mt-4">
                                <h5 class="text-primary"><i class="fas fa-book"></i> Data Biografi</h5>
                                <table class="table table-striped table-bordered">
                                    <tbody>
                                        <tr>
                                            <th class="bg-light">Agama</th>
                                            <td>{{ $warga->agama }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Status Kependudukan</th>
                                            <td>{{ $warga->kependudukan }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Akta Kelahiran</th>
                                            <td>
                                                @if ($warga->no_akta)
                                                    {{ $warga->no_akta }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Pendidikan Dalam KK</th>
                                            <td>{{ $warga->pendidikan }}</td>
                                        </tr>
                                        @php
                                            $pendidikanMapping = [
                                                1 => 'BELUM MASUK TK/KELOMPOK BERMAIN',
                                                2 => 'SEDANG TK/KELOMPOK BERMAIN',
                                                3 => 'TIDAK PERNAH SEKOLAH',
                                                4 => 'SEDANG SD/SEDERAJAT',
                                                5 => 'TIDAK TAMAT SD/SEDERAJAT',
                                                6 => 'SEDANG SLTP/SEDERAJAT',
                                                7 => 'SEDANG SLTA/SEDERAJAT',
                                                8 => 'SEDANG D-1/SEDERAJAT',
                                                9 => 'SEDANG D-2/SEDERAJAT',
                                                10 => 'SEDANG D-3/SEDERAJAT',
                                                11 => 'SEDANG S-1/SEDERAJAT',
                                                12 => 'SEDANG S-2/SEDERAJAT',
                                                13 => 'SEDANG S-3/SEDERAJAT',
                                                14 => 'SEDANG SLB A/SEDERAJAT',
                                                15 => 'SEDANG SLB B/SEDERAJAT',
                                                16 => 'SEDANG SLB C/SEDERAJAT',
                                                17 => 'TIDAK DAPAT MEMBACA DAN MENULIS HURUF LATIN/ARAB',
                                                18 => 'TIDAK SEDANG SEKOLAH',
                                            ];
                                        @endphp

                                        <tr>
                                            <th class="bg-light">Pendidikan yang sedang ditempuh</th>
                                            <td>
                                                {{ $pendidikanMapping[$warga->pendidikan_ditempuh] ?? $warga->pendidikan_ditempuh }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Pekerjaan</th>
                                            <td>{{ $warga->pekerjaan }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Status Perkawinan</th>
                                            <td>{{ $warga->status }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Warga Negara</th>
                                            <td>{{ $warga->kewarganegaraan }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Data Kesehatan -->
                            <div class="table-responsive mt-4">
                                <h5 class="text-primary"><i class="fas fa-users"></i> Data Kesehatan</h5>
                                <table class="table table-striped table-bordered">
                                    <tbody>
                                        <tr>
                                            <th class="bg-light">Golongan Darah</th>
                                            <td>{{ $warga->gol_darah }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Riwayat Cacat</th>
                                            <td>{{ $warga->riwayat_cacat }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Riwayat Penyakit</th>
                                            <td>{{ $warga->riwayat_penyakit }}</td>
                                        </tr>
                                        @php
                                            $akseptorMapping = [
                                                1 => 'PIL',
                                                2 => 'IUD',
                                                3 => 'SUNTIK',
                                                4 => 'KONDOM',
                                                5 => 'SUSUK KB',
                                                6 => 'STERILISASI WANITA',
                                                7 => 'STERILISASI PRIA',
                                                8 => 'LAINNYA',
                                                9 => 'BELUM MENGISI',
                                            ];
                                        @endphp

                                        <tr>
                                            <th class="bg-light">Akseptor KB</th>
                                            <td>{{ $akseptorMapping[$warga->akseptor_kb] ?? $warga->akseptor_kb }}</td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                            <!-- Data Orang Tua -->
                            <div class="table-responsive mt-4">
                                <h5 class="text-primary"><i class="fas fa-users"></i> Data Orang Tua</h5>
                                <table class="table table-striped table-bordered">
                                    <tbody>
                                        <tr>
                                            <th class="bg-light">NIK Ayah</th>
                                            <td>{{ $warga->nik_ayah }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Nama Ayah</th>
                                            <td>{{ $warga->nama_ayah_kandung }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">NIK Ibu</th>
                                            <td>{{ $warga->nik_ibu }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Nama Ibu</th>
                                            <td>{{ $warga->nama_ibu_kandung }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
