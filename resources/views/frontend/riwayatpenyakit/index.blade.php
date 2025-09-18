@extends('frontend.master')

@section('content')
    <main class="main">
        <div class="page-title">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Data Riwayat Penyakit Desa Cikedokan</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Data Riwayat Penyakit Desa Cikedokan</li>
                    </ol>
                </nav>
            </div>
        </div>

        <section class="starter-section section">
            <div class="container-default bg-gray">
                <div class="container">
                    <div class="row gy-4">
                        <div class="col-12">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <div id="penyakitChart" style="height: 400px;"></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="card shadow-sm">
                                <div class="card-header bg-dark text-white text-center">
                                    <h5 class="mb-0">TABEL DATA DEMOGRAFI BERDASAR RIWAYAT PENYAKIT</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table
                                            class="table table-striped table-bordered table-hover align-middle animate-table">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th rowspan="2" class="text-center"><i class="bi bi-hash"></i> NO
                                                    </th>
                                                    <th rowspan="2" class="text-center"><i class="bi bi-people"></i>
                                                        KELOMPOK</th>
                                                    <th colspan="2" class="text-center"><i class="bi bi-bar-chart"></i>
                                                        JUMLAH</th>
                                                    <th></th>
                                                    <th colspan="2" class="text-center"><i class="bi bi-gender-male"></i>
                                                        LAKI-LAKI</th>
                                                    <th></th>
                                                    <th colspan="2" class="text-center"><i
                                                            class="bi bi-gender-female"></i> PEREMPUAN</th>
                                                </tr>
                                                <tr>
                                                    <th class="text-center">JUMLAH</th>
                                                    <th class="text-center"><i class="bi bi-percent"></i> PERSENTASE</th>
                                                    <th></th>
                                                    <th class="text-center">JUMLAH</th>
                                                    <th class="text-center"><i class="bi bi-percent"></i> PERSENTASE</th>
                                                    <th></th>
                                                    <th class="text-center">JUMLAH</th>
                                                    <th class="text-center"><i class="bi bi-percent"></i> PERSENTASE</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($riwayatPenyakitCounts as $index => $penyakit)
                                                    <tr>
                                                        <td class="text-center">{{ $index + 1 }}</td>
                                                        <td>{{ $penyakit->riwayat_penyakit }}</td>
                                                        <td class="text-center">{{ $penyakit->total }}</td>
                                                        <td class="text-center">{{ $penyakit->persentase }}%</td>
                                                        <td></td>
                                                        <td class="text-center">{{ $penyakit->laki_laki }}</td>
                                                        <td class="text-center">
                                                            {{ $totalWarga > 0 ? round(($penyakit->laki_laki / $totalWarga) * 100, 2) : 0 }}%
                                                        </td>
                                                        <td></td>
                                                        <td class="text-center">{{ $penyakit->perempuan }}</td>
                                                        <td class="text-center">
                                                            {{ $totalWarga > 0 ? round(($penyakit->perempuan / $totalWarga) * 100, 2) : 0 }}%
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="10" class="text-center">Tidak ada data</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                            <tfoot class="table-dark text-white">
                                                <tr>
                                                    <th colspan="2" class="text-center">TOTAL</th>
                                                    <th class="text-center">{{ $totalWarga }}</th>
                                                    <th class="text-center">100%</th>
                                                    <th></th>
                                                    <th class="text-center">{{ $riwayatPenyakitCounts->sum('laki_laki') }}
                                                    </th>
                                                    <th class="text-center">100%</th>
                                                    <th></th>
                                                    <th class="text-center">{{ $riwayatPenyakitCounts->sum('perempuan') }}
                                                    </th>
                                                    <th class="text-center">100%</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Highcharts.chart('penyakitChart', {
                chart: {
                    type: 'pie'
                },
                title: {
                    text: 'GRAFIK DATA DEMOGRAFI BERDASAR RIWAYAT PENYAKIT'
                },
                tooltip: {
                    pointFormat: '<b>{point.y}</b> orang ({point.percentage:.1f}%)'
                },
                plotOptions: {
                    pie: {
                        allowPointSelect: true,
                        cursor: 'pointer',
                        dataLabels: {
                            enabled: true,
                            format: '<b>{point.name}</b>: {point.y} orang'
                        }
                    }
                },
                credits: {
                    enabled: false
                },
                series: [{
                    name: 'Jumlah Warga',
                    data: [
                        @foreach ($riwayatPenyakitCounts as $penyakit)
                            {
                                name: "{{ $penyakit->riwayat_penyakit }}",
                                y: {{ $penyakit->total }},
                                color: "{{ ['#ff5733', '#33ff57', '#3357ff', '#f0c808', '#a833ff', '#ff33a8', '#00aaff'][$loop->index % 7] }}"
                            }
                            @if (!$loop->last)
                                ,
                            @endif
                        @endforeach
                    ]
                }]
            });
        });
    </script>

    <style>
        div .card-header {
            background-color: #060606 !important;
        }

        h5 {
            color: white !important;
        }

        /* Efek Hover */
        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.1);
            transition: all 0.3s ease-in-out;
            transform: scale(1.02);
        }

        /* Animasi Fade-in */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-table {
            animation: fadeIn 0.8s ease-in-out;
        }

        /* Tampilan Header */
        .table-dark th {
            background-color: #060606 !important;
            color: white !important;
        }
    </style>
@endsection
