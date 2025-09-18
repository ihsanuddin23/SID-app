@extends('frontend.master')

@section('content')
    <main class="main">
        <div class="page-title">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Data Pekerjaan Warga Desa Cikedokan</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Data Pekerjaan Warga Desa Cikedokan</li>
                    </ol>
                </nav>
            </div>
        </div>

        <section class="starter-section section">
            <div class="container-default bg-gray">
                <div class="container">
                    <div class="row gy-4">
                        <!-- Grafik Pekerjaan -->
                        <div class="col-12">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <div id="pekerjaanChart" style="height: 400px;"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Tabel Pekerjaan -->
                        <div class="col-12">
                            <div class="card shadow-sm">
                                <div class="card-header bg-dark text-white text-center">
                                    <h5 class="mb-0">TABEL DATA DEMOGRAFI BERDASAR PEKERJAAN</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table
                                            class="table table-striped table-bordered table-hover align-middle animate-table">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th rowspan="2" class="text-center"><i class="bi bi-hash"></i> NO
                                                    </th>
                                                    <th rowspan="2" class="text-center"><i class="bi bi-briefcase"></i>
                                                        PEKERJAAN</th>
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
                                                @foreach ($jobCounts as $index => $job)
                                                    <tr
                                                        @if ($index >= 10) class="extra-row" style="display: none;" @endif>
                                                        <td class="text-center">{{ $index + 1 }}</td>
                                                        <td>{{ $job->pekerjaan }}</td>
                                                        <td class="text-center">{{ $job->total }}</td>
                                                        <td class="text-center">{{ $job->persentase }}%</td>
                                                        <td></td>
                                                        <td class="text-center">{{ $job->laki_laki }}</td>
                                                        <td class="text-center">{{ $job->persentase_laki }}%</td>
                                                        <td></td>
                                                        <td class="text-center">{{ $job->perempuan }}</td>
                                                        <td class="text-center">{{ $job->persentase_perempuan }}%</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot class="table-dark text-white">
                                                <tr>
                                                    <th colspan="2" class="text-center">TOTAL</th>
                                                    <th class="text-center">{{ $totalWarga }}</th>
                                                    <th class="text-center">100%</th>
                                                    <th></th>
                                                    <th class="text-center">{{ $jobCounts->sum('laki_laki') }}</th>
                                                    <th class="text-center">
                                                        {{ $totalWarga > 0 ? round(($jobCounts->sum('laki_laki') / $totalWarga) * 100, 2) : 0 }}%
                                                    </th>
                                                    <th></th>
                                                    <th class="text-center">{{ $jobCounts->sum('perempuan') }}</th>
                                                    <th class="text-center">
                                                        {{ $totalWarga > 0 ? round(($jobCounts->sum('perempuan') / $totalWarga) * 100, 2) : 0 }}%
                                                    </th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                        <div class="d-flex justify-content-end">
                                            <button id="toggleButton" class="btn btn-primary">Selengkapnya</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Highcharts dan Script Toggle -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Definisikan array warna
            var colors = ['#ff5733', '#33ff57', '#3357ff', '#ff33a1', '#a133ff', '#33fff6'];

            // Buat array fullData dari seluruh jobCounts
            var fullData = [
                @foreach ($jobCounts as $index => $job)
                    {
                        name: "{{ $job->pekerjaan }}",
                        y: {{ $job->total }},
                        color: colors[{{ $index % 6 }}]
                    }
                    @if (!$loop->last)
                        ,
                    @endif
                @endforeach
            ];

            // Ambil data limited (10 data pertama)
            var limitedData = fullData.slice(0, 10);

            // Inisialisasi grafik dengan limitedData
            var chart = Highcharts.chart('pekerjaanChart', {
                chart: {
                    type: 'pie'
                },
                title: {
                    text: 'GRAFIK DATA DEMOGRAFI BERDASAR PEKERJAAN'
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
                    data: limitedData
                }]
            });

            // Logika toggle untuk menampilkan/menyembunyikan baris ekstra dan memperbarui grafik
            var toggleButton = document.getElementById('toggleButton');
            var expanded = false; // false: tampil terbatas, true: tampil semua

            toggleButton.addEventListener('click', function() {
                // Toggle visibilitas baris tambahan di tabel
                var extraRows = document.querySelectorAll('.extra-row');
                extraRows.forEach(function(row) {
                    row.style.display = expanded ? 'none' : 'table-row';
                });

                // Perbarui data grafik
                if (expanded) {
                    chart.series[0].setData(limitedData);
                    toggleButton.textContent = "Selengkapnya";
                } else {
                    chart.series[0].setData(fullData);
                    toggleButton.textContent = "Tampilkan Sedikit";
                }
                expanded = !expanded;
            });
        });
    </script>

    <style>
        .card-header {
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
