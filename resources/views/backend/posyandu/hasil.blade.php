@extends('backend.master')

@section('content')
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            font-size: 11px;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 3px;
            text-align: center;
            vertical-align: middle;
            height: 25px;
        }

        th {
            font-weight: bold;
            background-color: #f2f2f2;
        }

        .rotate-long {
            writing-mode: horizontal-tb;
            white-space: normal;
            /* ini memungkinkan teks turun ke bawah */
            word-wrap: break-word;
            /* untuk kompatibilitas lama */
            overflow-wrap: break-word;
            /* standar modern */
            font-size: 10px;
            max-width: 60px;
            /* sesuaikan sesuai kebutuhan */
        }


        .rotate {
            writing-mode: vertical-lr;
            transform: rotate(180deg);
            white-space: nowrap;
            min-height: 120px;
            max-width: 35px;
            font-size: 8px;
            letter-spacing: -0.5px;
            word-spacing: -1px;
        }

        /* Menyesuaikan kolom 'YANG DAPAT Fe' agar teks tidak keluar dari kolom */
        th.rotate-long {
            max-width: 70px;
            /* Membatasi lebar kolom 'YANG DAPAT Fe' */
            font-size: 10px;
        }

        .number-cell {
            width: 15px;
            font-size: 10px;
            background-color: #e6e6e6;
        }

        h1 {
            text-align: center;
            font-size: 18px;
            margin-bottom: 15px;
        }

        .empty-row td {
            height: 30px;
        }
    </style>
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <!-- Judul Data Pengunjung Posyandu -->
            <h3 class="mb-3">Data Hasil Posyandu</h3>

            <div class="card">

                <!-- Filter Form -->
                <div class="card-body">
                    <form action="{{ route('backend.posyanduhasil.index') }}" method="GET" class="d-flex gap-2 mb-3">
                        <!-- Filter Nomor -->
                        <select name="nomor" class="form-control">
                            <option value="">Pilih Nomor Posyandu</option>
                            @php
                                $nomorList = range(1, 8); // Nomor dari 1 sampai 8
                            @endphp
                            @foreach ($nomorList as $nmr)
                                <option value="{{ $nmr }}" {{ request('nomor') == $nmr ? 'selected' : '' }}>
                                    {{ $nmr }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('backend.posyandu.index') }}" class="btn btn-secondary">Reset</a>
                    </form>
                </div>

                <!-- Success & Error Messages -->
                @if (Session::has('success'))
                    <script>
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: '{{ Session::get('success') }}',
                            timer: 3000,
                            showConfirmButton: false
                        });
                    </script>
                @endif

                @if ($errors->any())
                    <script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            html: '<ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>'
                        });
                    </script>
                @endif

                <!-- Table -->
                <div class="table-responsive text-nowrap">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th rowspan="4">NO</th>
                                <th colspan="4">IBU HAMIL</th>
                                <th rowspan="4">JUMLAH<br>IBU<br>MENYUSUI</th>
                                <th colspan="3">JML PESERTA<br>KB YG DAPAT<br>PELAYANAN<br>ULANG</th>
                                <th colspan="5">JUMLAH BALITA<br>YANG DITIMBANG</th>
                                <th colspan="5">JUMLAH BALITA</th>
                                <th colspan="14">BALITA YANG DI IMUNISASI</th>
                                <th colspan="4">BALITA YANG<br>MENDERITA<br>DIARE</th>
                            </tr>
                            <tr>
                                <th rowspan="3">B<br>U<br>L<br>A<br>N</th>
                                <th rowspan="3" class="rotate">HAMIL</th>
                                <th rowspan="3" class="rotate-long">JUMLAH YG MEMERIKSAKAN DIRI</th>
                                <th rowspan="3" class="rotate">JUMLAH YANG DAPAT Fe</th>

                                <th rowspan="3">K<br>O<br>N<br>D<br>O<br>M</th>
                                <th rowspan="3">P<br>I<br>L</th>
                                <th rowspan="3">S<br>U<br>N<br>T<br>I<br>K</th>

                                <th rowspan="3" class="rotate">SEMUA BALITA (S)</th>
                                <th rowspan="3" class="rotate">YANG PUNYA KMS</th>
                                <th rowspan="3" class="rotate">YANG DITIMBANG</th>
                                <th rowspan="3" class="rotate">YANG NAIK</th>
                                <th rowspan="3" class="rotate">YANG BGM</th>

                                <th rowspan="3" class="rotate">YANG DAPAT VIT. A</th>
                                <th rowspan="3" class="rotate">KMS YANG KELUAR</th>
                                <th colspan="2" class="rotate">YANG DAPAT Fe</th>
                                <th rowspan="3" class="rotate">YANG DAPAT PMT</th>

                                <th rowspan="3">BCG</th>
                                <th colspan="3">DPT</th>
                                <th colspan="4">POLIO</th>
                                <th rowspan="3">C<br>A<br>M<br>P<br>A<br>K</th>
                                <th colspan="3">HEPATITIS</th>
                                <th colspan="2">TT</th>
                                <th rowspan="3">JUMLAH<br>BALITA</th>
                                <th rowspan="3">YG DAPAT<br>ORALIT</th>
                                <th rowspan="3">JUMLAH BALITA</th>
                                <th rowspan="3">Aksi</th>

                            </tr>
                            <tr>
                                <th rowspan="2">I</th>
                                <th rowspan="2">II</th>

                                <th rowspan="2">I</th>
                                <th rowspan="2">II</th>
                                <th rowspan="2">III</th>

                                <th rowspan="2">I</th>
                                <th rowspan="2">II</th>
                                <th rowspan="2">III</th>
                                <th rowspan="2">IV</th>

                                <th rowspan="2">I</th>
                                <th rowspan="2">II</th>
                                <th rowspan="2">III</th>

                                <th rowspan="2">I</th>
                                <th rowspan="2">II</th>
                            </tr>
                            <tr>
                            </tr>
                            <tr>
                                <td class="number-cell">1</td>
                                <td class="number-cell">2</td>
                                <td class="number-cell">3</td>
                                <td class="number-cell">4</td>
                                <td class="number-cell">5</td>
                                <td class="number-cell">6</td>
                                <td class="number-cell">7</td>
                                <td class="number-cell">8</td>
                                <td class="number-cell">9</td>
                                <td class="number-cell">10</td>
                                <td class="number-cell">11</td>
                                <td class="number-cell">12</td>
                                <td class="number-cell">13</td>
                                <td class="number-cell">14</td>
                                <td class="number-cell">15</td>
                                <td class="number-cell">16</td>
                                <td class="number-cell">17</td>
                                <td class="number-cell">18</td>
                                <td class="number-cell">19</td>
                                <td class="number-cell">20</td>
                                <td class="number-cell">21</td>
                                <td class="number-cell">22</td>
                                <td class="number-cell">23</td>
                                <td class="number-cell">24</td>
                                <td class="number-cell">25</td>
                                <td class="number-cell">26</td>
                                <td class="number-cell">27</td>
                                <td class="number-cell">28</td>
                                <td class="number-cell">29</td>
                                <td class="number-cell">30</td>
                                <td class="number-cell">31</td>
                                <td class="number-cell">32</td>
                                <td class="number-cell">33</td>
                                <td class="number-cell">34</td>
                                <td class="number-cell" colspan="2">35</td>
                                <td class="number-cell">36</td>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $key => $row)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $row->bulan }}</td>
                                    <td>{{ $row->jumlah }}</td>
                                    <td>{{ $row->periksa_diri }}</td>
                                    <td>{{ $row->dapat_fe }}</td>
                                    <td>{{ $row->ibu_menyusui }}</td>
                                    <td>{{ $row->kondom }}</td>
                                    <td>{{ $row->pil }}</td>
                                    <td>{{ $row->suntik }}</td>
                                    <td>{{ $row->semua_balita }}</td>
                                    <td>{{ $row->punya_kms }}</td>
                                    <td>{{ $row->yang_ditimbang }}</td>
                                    <td>{{ $row->yang_naik }}</td>
                                    <td>{{ $row->yang_bgm }}</td>
                                    <td>{{ $row->vit_a }}</td>
                                    <td>{{ $row->kms_keluar }}</td>
                                    <td>{{ $row->fe_1 }}</td>
                                    <td>{{ $row->fe_2 }}</td>
                                    <td>{{ $row->pmt }}</td>
                                    <td>{{ $row->bcg }}</td>
                                    <td>{{ $row->dpt_i }}</td>
                                    <td>{{ $row->dpt_ii }}</td>
                                    <td>{{ $row->dpt_iii }}</td>
                                    <td>{{ $row->polio_i }}</td>
                                    <td>{{ $row->polio_ii }}</td>
                                    <td>{{ $row->polio_iii }}</td>
                                    <td>{{ $row->polio_iv }}</td>
                                    <td>{{ $row->campak }}</td>
                                    <td>{{ $row->hepatitis_i }}</td>
                                    <td>{{ $row->hepatitis_ii }}</td>
                                    <td>{{ $row->hepatitis_iii }}</td>
                                    <td>{{ $row->tt_i }}</td>
                                    <td>{{ $row->tt_ii }}</td>
                                    <td>{{ $row->jumlah_balita_1 }}</td>
                                    <td>{{ $row->diare_dapat_oralit }}</td>
                                    <td>{{ $row->jumlah_balita_2 }}</td>
                                    <td>
                                        <a href="{{ route('backend.posyanduhasil.show', $row->id) }}"
                                            class="btn btn-info btn-sm">Show</a>
                                        <!-- Tombol Ubah -->
                                        <a href="{{ route('backend.posyanduhasil.edit', $row->id) }}"
                                            class="btn btn-warning btn-sm">Ubah</a>
                                        <form id="delete-form-{{ $row->id }}"
                                            action="{{ route('backend.posyanduhasil.destroy', $row->id) }}"
                                            method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm"
                                                onclick="confirmDelete({{ $row->id }})">Delete</button>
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

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda tidak dapat mengembalikan data hasil ini setelah dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Jika konfirmasi di klik, submit form
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>
@endsection
