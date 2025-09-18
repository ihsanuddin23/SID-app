@extends('backend.master')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="d-flex align-items-start row">
                            <div class="col-sm-7">
                                <div class="card-body">
                                    <h5 class="card-title text-primary mb-3">Halo {{ strtoupper(Auth::user()->name) }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-6 col-sm-12 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Distribusi Jenis Kelamin Warga</h5>
                            <div id="gender-chart"></div>
                        </div>
                    </div>
                </div>
                <!-- Card Total Postingan -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <a href="{{ route('backend.posting.index') }}" class="text-decoration-none">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Total Postingan</h5>
                                <h2 class="text-primary">{{ $totalPostingan ?? 0 }}</h2>
                                <p class="card-text">Jumlah postingan yang telah dibuat</p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Card Draft Postingan -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <a href="{{ route('backend.posting.index', ['status' => 0]) }}" class="text-decoration-none">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Draft Postingan</h5>
                                <h2 class="text-primary">{{ $totalDraft ?? 0 }}</h2>
                                <p class="card-text">Jumlah postingan yang masih dalam draft</p>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Card Total Warga -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <a href="{{ route('backend.warga.index') }}" class="text-decoration-none">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Total Warga</h5>
                                <h2 class="text-primary">{{ $totalWarga ?? 0 }}</h2>
                                <p class="card-text">Jumlah warga yang terdaftar</p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Card Total TidaK Tetap -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <a href="{{ route('backend.warga.index') }}" class="text-decoration-none">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Total Warga Tidak Tetap</h5>
                                <h2 class="text-primary">{{ $tidakTetap ?? 0 }}</h2>
                                <p class="card-text">Jumlah warga yang tidak tetap</p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Card Total Komentar -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <a href="{{ route('backend.comments.index') }}" class="text-decoration-none">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Total Komentar</h5>
                                <h2 class="text-primary">{{ $totalKomentar ?? 0 }}</h2>
                                <p class="card-text">Jumlah komentar yang ada</p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Card Total Dusun -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <a href="{{ route('backend.dusun.index') }}" class="text-decoration-none">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Total Dusun</h5>
                                <h2 class="text-primary">{{ $dusun ?? 0 }}</h2>
                                <p class="card-text">Jumlah dusun yang ada</p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Card Total RW -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <a href="{{ route('backend.identitasrw.index') }}" class="text-decoration-none">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Total RW</h5>
                                <h2 class="text-primary">{{ $rw ?? 0 }}</h2>
                                <p class="card-text">Jumlah RW yang ada</p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Card Total RT -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <a href="{{ route('backend.identitasrt.index') }}" class="text-decoration-none">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Total RT</h5>
                                <h2 class="text-primary">{{ $rt ?? 0 }}</h2>
                                <p class="card-text">Jumlah RT yang ada</p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Card Total KK (Distinct nomor_kk) -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <a href="{{ route('backend.kartukeluarga.index') }}" class="text-decoration-none">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Total KK</h5>
                                <h2 class="text-primary">{{ $totalKK ?? 0 }}</h2>
                                <p class="card-text">Jumlah KK unik (berdasarkan nomor kk)</p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Card Warga dengan nomor_kk = 0 atau NULL -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">Warga tanpa KK</h5>
                            <h2 class="text-danger">{{ $totalKKInvalid ?? 0 }}</h2>
                            <p class="card-text">Jumlah warga yang tidak memiliki nomor KK</p>
                        </div>
                    </div>
                </div>
                <!-- Card Warga dengan dusun_id, identitas_rw_id, atau identitas_rt_id = NULL -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">Warga Tanpa Identitas</h5>
                            <h2 class="text-danger">{{ $totalWargaNullIdentitas ?? 0 }}</h2>
                            <p class="card-text">Jumlah warga yang tidak memiliki dusun_id, identitas_rw_id, atau
                                identitas_rt_id</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <a href="{{ route('backend.laporan.index') }}" class="text-decoration-none">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Laporan Warga</h5>
                                <h2 class="text-primary">{{ $totalLaporan ?? 0 }}</h2>
                                <p class="card-text">Jumlah laporan yang ada</p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Card Layanan Surat -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <a href="{{ route('backend.surat.index') }}" class="text-decoration-none">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Layanan Surat</h5>
                                <h2 class="text-danger">{{ $totalLayananSurat ?? 0 }}</h2>
                                <p class="card-text">Jumlah total layanan surat yang mencakup Surat dan Surat Pindah
                                    Penduduk
                                </p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Card Total Chatbot Letters -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <a href="{{ route('backend.chatbot-letters.index') }}" class="text-decoration-none">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Total Permohonan Chatbot</h5>
                                <h2 class="text-primary">{{ $totalChatbotLetters ?? 0 }}</h2>
                                <p class="card-text">Jumlah total permohonan surat melalui chatbot</p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Card Permohonan Pending -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <a href="{{ route('backend.chatbot-letters.index', ['status' => 'pending']) }}"
                        class="text-decoration-none">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Permohonan Pending</h5>
                                <h2 class="text-primary">{{ $pendingChatbotLetters ?? 0 }}</h2>
                                <p class="card-text">Permohonan surat yang menunggu diproses</p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Card Permohonan Diproses -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <a href="{{ route('backend.chatbot-letters.index', ['status' => 'processing']) }}"
                        class="text-decoration-none">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Sedang Diproses</h5>
                                <h2 class="text-primary">{{ $processingChatbotLetters ?? 0 }}</h2>
                                <p class="card-text">Permohonan surat yang sedang diproses</p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Card Permohonan Selesai -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <a href="{{ route('backend.chatbot-letters.index', ['status' => 'completed']) }}"
                        class="text-decoration-none">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Permohonan Selesai</h5>
                                <h2 class="text-primary">{{ $completedChatbotLetters ?? 0 }}</h2>
                                <p class="card-text">Permohonan surat yang telah selesai diproses</p>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Card Permohonan Ditolak -->
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <a href="{{ route('backend.chatbot-letters.index', ['status' => 'rejected']) }}"
                        class="text-decoration-none">
                        <div class="card text-center">
                            <div class="card-body">
                                <h5 class="card-title">Permohonan Ditolak</h5>
                                <h2 class="text-danger">{{ $rejectedChatbotLetters ?? 0 }}</h2>
                                <p class="card-text">Permohonan surat yang ditolak</p>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </div>
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script type="text/javascript">
        Highcharts.chart('gender-chart', {
            chart: {
                type: 'pie'
            },
            title: {
                text: 'Distribusi Jenis Kelamin Warga'
            },
            series: [{
                name: 'Jumlah',
                colorByPoint: true,
                data: [{
                    name: 'Laki-laki',
                    y: {{ $jumlahLakiLaki }},
                    color: '#3498db'
                }, {
                    name: 'Perempuan',
                    y: {{ $jumlahPerempuan }},
                    color: '#e74c3c'
                }]
            }]
        });
    </script>
@endsection
