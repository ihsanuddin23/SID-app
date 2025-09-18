@extends('frontend.master')

@section('content')
    <style>
        /* Gaya untuk tabel Data Hasil Posyandu */
        .data-hasil-posyandu {
            border-collapse: collapse;
            width: 100%;
            font-size: 11px;
            margin-bottom: 20px;
        }

        .data-hasil-posyandu th,
        .data-hasil-posyandu td {

            padding: 3px;
            text-align: center;
            vertical-align: middle;
            height: 25px;
        }

        .data-hasil-posyandu th {
            font-weight: bold;
        }

        /* Menyusun kolom dengan teks panjang */
        .data-hasil-posyandu .rotate-long {
            writing-mode: horizontal-tb;
            white-space: normal;
            word-wrap: break-word;
            overflow-wrap: break-word;
            font-size: 10px;
            max-width: 60px;
            /* Sesuaikan panjang kolom */
        }

        /* Menyusun kolom dengan teks vertikal (rotasi) */
        .data-hasil-posyandu .rotate {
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
        .data-hasil-posyandu th.rotate-long {
            max-width: 70px;
            font-size: 10px;
        }

        .data-hasil-posyandu .number-cell {
            width: 15px;
            font-size: 10px;
            background-color: #e6e6e6;
        }

        /* Menyesuaikan baris kosong */
        .data-hasil-posyandu .empty-row td {
            height: 30px;
        }
    </style>
    <main class="main">
        <div class="page-title">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Data Posyandu</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Posyandu</li>
                    </ol>
                </nav>
            </div>
        </div>

        <section class="starter-section section">
            <div class="container-default bg-gray">
                <div class="container">
                    <!-- Filter Form -->
                    <div class="card-body">
                        <form action="{{ route('frontend.posyandu.index') }}" method="GET"
                            class="d-flex gap-2 mb-3 ms-auto justify-content-end">
                            <!-- Filter Nomor -->
                            <select name="nomor" class="form-control form-control-sm w-auto">
                                <option value="">Pilih Nomor Posyandu</option>
                                @foreach ($nomorList as $nmr)
                                    <option value="{{ $nmr }}" {{ request('nomor') == $nmr ? 'selected' : '' }}>
                                        {{ $nmr }}
                                    </option>
                                @endforeach
                            </select>

                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="{{ route('frontend.posyandu.index') }}" class="btn btn-secondary">Reset</a>
                        </form>
                    </div>
                    <div class="row gy-4">
                        <div class="col-12">
                            <div class="card shadow-sm">
                                <div class="card-header text-center bg-dark text-white">
                                    <h5 class="mb-0 text-white">DATA PENGUNJUNG POSYANDU</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th rowspan="3" class="text-center align-middle">NO</th>
                                                    <th rowspan="3" class="text-center align-middle">Tulip</th>
                                                    <th rowspan="3" class="text-center align-middle">BULAN</th>
                                                    <th colspan="6" class="text-center align-middle">JUMLAH PENGUNJUNG
                                                    </th>
                                                    <th colspan="2" class="text-center align-middle">JUMLAH BAYI</th>
                                                    <th rowspan="3" class="text-center align-middle">JUMLAH KEMATIAN</th>
                                                    <th colspan="3" class="text-center align-middle">JUMLAH PETUGAS HADIR
                                                    </th>
                                                    <th rowspan="3" class="text-center align-middle">KET</th>
                                                </tr>
                                                <tr>
                                                    <th rowspan="2" class="text-center align-middle">BAYI 0-12 BULAN</th>
                                                    <th rowspan="2" class="text-center align-middle">BALITA 1-5 TAHUN
                                                    </th>
                                                    <th rowspan="2" class="text-center align-middle">WUS</th>
                                                    <th colspan="3" class="text-center align-middle">IBU</th>
                                                    <th rowspan="2" class="text-center align-middle">LAHIR</th>
                                                    <th rowspan="2" class="text-center align-middle">MENINGGAL</th>
                                                    <th rowspan="2" class="text-center align-middle">KADER PKK</th>
                                                    <th rowspan="2" class="text-center align-middle">PLKB</th>
                                                    <th rowspan="2" class="text-center align-middle">MEDIS & PARA MEDIS
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <th class="text-center align-middle">PUS</th>
                                                    <th class="text-center align-middle">HAMIL</th>
                                                    <th class="text-center align-middle">MENYUSUI</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($posyanduData as $index => $item)
                                                    <tr>
                                                        <td class="text-center">{{ $index + 1 }}</td>
                                                        <td class="text-center">{{ $item->nomor }}</td>
                                                        <td class="text-center">{{ $item->bulan }}</td>
                                                        <td class="text-center">{{ $item->jumlah_bayi_0_12_bulan }}</td>
                                                        <td class="text-center">{{ $item->jumlah_balita_1_5_tahun }}</td>
                                                        <td class="text-center">{{ $item->jumlah_wus }}</td>
                                                        <td class="text-center">{{ $item->jumlah_pus }}</td>
                                                        <td class="text-center">{{ $item->jumlah_hamil }}</td>
                                                        <td class="text-center">{{ $item->jumlah_menyusui }}</td>
                                                        <td class="text-center">{{ $item->jumlah_bayi_lahir }}</td>
                                                        <td class="text-center">{{ $item->jumlah_bayi_meninggal }}</td>
                                                        <td class="text-center">
                                                            {{ $item->jumlah_kematian_ibu_hamil + $item->jumlah_ibu_melahirkan + $item->jumlah_nifas }}
                                                        </td>
                                                        <td class="text-center">{{ $item->jumlah_petugas_kader_pkk }}</td>
                                                        <td class="text-center">{{ $item->jumlah_petugas_plkb }}</td>
                                                        <td class="text-center">{{ $item->jumlah_petugas_medis_paramedis }}
                                                        </td>
                                                        <td class="text-center">{{ $item->keterangan }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="18" class="text-center">Data Posyandu Kosong!</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="starter-section section">
            <div class="container-default bg-gray">
                <div class="container">
                    <div class="row gy-4">
                        <div class="col-12">
                            <div class="card shadow-sm">
                                <div class="card-header text-center bg-dark text-white">
                                    <h5 class="mb-0 text-white">DATA HASIL POSYANDU</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive text-nowrap">
                                        <table class="table table-bordered data-hasil-posyandu">
                                            <thead>
                                                <tr>
                                                    <th rowspan="4">NO</th>
                                                    <th rowspan="4">Tulip</th>
                                                    <th colspan="4">IBU HAMIL</th>
                                                    <th rowspan="4">JUMLAH<br>IBU<br>MENYUSUI</th>
                                                    <th colspan="3">JML PESERTA<br>KB YG DAPAT<br>PELAYANAN<br>ULANG
                                                    </th>
                                                    <th colspan="5">JUMLAH BALITA<br>YANG DITIMBANG</th>
                                                    <th colspan="5">JUMLAH BALITA</th>
                                                    <th colspan="14">BALITA YANG DI IMUNISASI</th>
                                                    <th colspan="4">BALITA YANG<br>MENDERITA<br>DIARE</th>
                                                </tr>
                                                <tr>
                                                    <th rowspan="3">B<br>U<br>L<br>A<br>N</th>
                                                    <th rowspan="3" class="rotate">HAMIL</th>
                                                    <th rowspan="3" class="rotate-long">JUMLAH YG MEMERIKSAKAN DIRI
                                                    </th>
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
                                            </thead>
                                            <tbody>
                                                @forelse ($posyanduHasilData as $key => $row)
                                                    <tr>
                                                        <td>{{ $key + 1 }}</td>
                                                        <td>{{ $row->nomor }}</td>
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
                                                    @empty
                                                    <tr>
                                                        <td colspan="37" class="text-center">Data Posyandu Kosong!</td>
                                                    </tr>
                                                @endforelse
                                                </tr>
                                            </tbody>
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
@endsection
