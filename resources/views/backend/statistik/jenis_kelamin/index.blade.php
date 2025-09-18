@extends('backend.master')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card">
                <h5 class="card-header">Daftar Warga Berdasarkan Jenis Kelamin</h5>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>Jenis Kelamin</th>
                                <th>Jumlah</th>
                                <th>Laki-Laki</th>
                                <th>Perempuan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($genderFinal as $index => $gender)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $gender->jenis_kelamin }}</td>
                                    <td>{{ $gender->total }} | {{ $gender->persen_total }}%</td>
                                    <td>
                                        @if ($gender->jenis_kelamin == 'LAKI-LAKI')
                                            {{ $gender->total }} | {{ $gender->persen_total }}%
                                        @else
                                            0 | 0.00%
                                        @endif
                                    </td>
                                    <td>
                                        @if ($gender->jenis_kelamin == 'PEREMPUAN')
                                            {{ $gender->total }} | {{ $gender->persen_total }}%
                                        @else
                                            0 | 0.00%
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="font-weight-bold bg-light">
                                <td colspan="2" class="text-center">TOTAL</td>
                                <td>{{ $totalWarga }} | 100%</td>
                                <td>{{ $totalLaki }} |
                                    {{ $totalWarga > 0 ? round(($totalLaki / $totalWarga) * 100, 2) : 0 }}%</td>
                                <td>{{ $totalPerempuan }} |
                                    {{ $totalWarga > 0 ? round(($totalPerempuan / $totalWarga) * 100, 2) : 0 }}%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
