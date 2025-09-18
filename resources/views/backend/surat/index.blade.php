@extends('backend.master')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card">
                <h5 class="card-header">Daftar Warga dan Jumlah Surat yang Dibuat</h5>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama Warga</th>
                                <th>Nomor Surat</th>
                                <th>Jenis Surat</th>
                                <th>Ditandatangani Oleh</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($allSurat as $index => $surat)
                                <tr>
                                    <td>{{ $index + 1 }}</td> <!-- Nomor urut dimulai dari 1 -->
                                    <td>{{ $surat->warga->nama ?? 'Tidak Diketahui' }}</td>
                                    <td>{{ $surat->nomor_surat }}</td>
                                    <td>{{ $surat->jenis_surat }}</td>
                                    <td>{{ $surat->pemerintah->nama ?? 'Tidak Diketahui' }}</td>
                                    <td>{{ $surat->created_at->locale('id')->format('d F Y H:i:s') }}</td>
                                    <td>
                                        <!-- Tombol Download PDF untuk Surat -->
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
