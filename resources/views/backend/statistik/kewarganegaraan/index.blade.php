@extends('backend.master')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card">
                <h5 class="card-header">Daftar Warga Berdasarkan Kewarganegaraan</h5>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>Jenis Kewarganegaraan</th>
                                <th>Jumlah (Total)</th>
                                <th>Laki-Laki</th>
                                <th>Perempuan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalSemua = 0;
                                $totalLaki = 0;
                                $totalPerempuan = 0;
                            @endphp
                            @foreach ($citizenshipFinal as $index => $citizen)
                                @php
                                    $totalSemua += $citizen->total;
                                    $totalLaki += $citizen->laki;
                                    $totalPerempuan += $citizen->perempuan;
                                @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $citizen->kewarganegaraan }}</td>
                                    <td>{{ $citizen->total }} | {{ $citizen->persen_total }}%</td>
                                    <td>{{ $citizen->laki }} | {{ $citizen->persen_laki }}%</td>
                                    <td>{{ $citizen->perempuan }} | {{ $citizen->persen_perempuan }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="font-weight-bold bg-light">
                                <td colspan="2" class="text-center">Total Keseluruhan</td>
                                <td>
                                    {{ $totalSemua }} |
                                    {{ $totalWarga > 0 ? round(($totalSemua / $totalWarga) * 100, 2) : 0 }}%
                                </td>
                                <td>
                                    {{ $totalLaki }} |
                                    {{ $totalSemua > 0 ? round(($totalLaki / $totalSemua) * 100, 2) : 0 }}%
                                </td>
                                <td>
                                    {{ $totalPerempuan }} |
                                    {{ $totalSemua > 0 ? round(($totalPerempuan / $totalSemua) * 100, 2) : 0 }}%
                                </td>
                            </tr>
                        </tfoot>
                    </table>

                </div>
            </div>
        </div>
    </div>
@endsection
