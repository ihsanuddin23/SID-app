@extends('backend.master')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card">
                <h5 class="card-header">Detail Surat Warga: {{ $allSurats->first()->warga->nama ?? 'Tidak Diketahui' }}</h5>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>Nomor Surat</th>
                                <th>Jenis Surat</th>
                                <th>Keperluan</th>
                                <th>Keterangan</th>
                                <th>Ditandatangani Oleh</th>
                                <th>Tanggal Surat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($allSurats as $index => $surat)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $surat->nomor_surat }}</td>
                                    <td>{{ $surat->jenis_surat }}</td>
                                    <td>{{ $surat->keperluan }}</td>
                                    <td>{{ $surat->keterangan }}</td>
                                    <td>{{ $surat->ditandatangani_oleh }}</td>
                                    <td>{{ $surat->tanggal_tandatangan }}</td>
                                    <td>
                                        <!-- Tombol Download PDF -->
                                        <form
                                            action="{{ route('backend.surat.download', ['warga_id' => $surat->warga_id, 'nomor_surat' => $surat->nomor_surat]) }}"
                                            method="GET" target="_blank">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">Download PDF</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
