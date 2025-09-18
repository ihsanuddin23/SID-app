@extends('backend.master')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="col-md-12">
            <div class="card">
                <h5 class="card-header">Edit Data Hasil</h5>
                <div class="card-body">

                    <!-- Success & Error Messages -->
                    @if (Session::has('success'))
                        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                            {{ Session::get('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('backend.posyanduhasil.update', $PosyanduHasil->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <!-- Nomor Tulip -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nomor" class="form-label">Tulip</label>
                                    <!-- SELECT YANG DITAMPILKAN (TIDAK BISA DIUBAH) -->
                                    <select id="nomor" class="form-control" disabled>
                                        <option value="">Pilih Nomor Tulip</option>
                                        @foreach (range(1, 8) as $n)
                                            <option value="{{ $n }}"
                                                {{ $PosyanduHasil->nomor == $n ? 'selected' : '' }}>
                                                {{ $n }}</option>
                                        @endforeach
                                    </select>

                                    <!-- FIELD YANG DIKIRIM KE SERVER -->
                                    <input type="hidden" name="nomor" value="{{ $PosyanduHasil->nomor }}">

                                    @error('nomor')
                                        <div class="error-message text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Bulan -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="bulan" class="form-label">Bulan</label>
                                    <select name="bulan" id="bulan" class="form-control">
                                        @foreach (['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $bulan)
                                            <option value="{{ $bulan }}"
                                                {{ $PosyanduHasil->bulan == $bulan ? 'selected' : '' }}>
                                                {{ $bulan }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('bulan')
                                        <div class="error-message text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Field lainnya --}}
                            @php
                                $fields = [
                                    'jumlah' => 'Jumlah',
                                    'periksa_diri' => 'Jumlah Yang Memeriksakan Diri',
                                    'dapat_fe' => 'Jumlah Yang Dapat Fe',
                                    'ibu_menyusui' => 'Jumlah Ibu Menyusui',
                                    'kondom' => 'Kondom',
                                    'pil' => 'Pil',
                                    'suntik' => 'Suntik',
                                    'semua_balita' => 'Semua Balita(S)',
                                    'punya_kms' => 'Yang Punya KMS(K)',
                                    'yang_ditimbang' => 'Yang Ditimbang(D)',
                                    'yang_naik' => 'Yang Naik(N)',
                                    'yang_bgm' => 'Yang BGM',
                                    'vit_a' => 'Yang Dapat Vit.A',
                                    'kms_keluar' => 'KMS Yang Keluar',
                                    'fe_1' => 'Yang Dapat Fe(1)',
                                    'fe_2' => 'Yang Dapat Fe(2)',
                                    'pmt' => 'Yang Dapat PMT',
                                    'bcg' => 'BCG',
                                    'dpt_i' => 'DPT(1)',
                                    'dpt_ii' => 'DPT(2)',
                                    'dpt_iii' => 'DPT(3)',
                                    'polio_i' => 'Polio(1)',
                                    'polio_ii' => 'Polio(2)',
                                    'polio_iii' => 'Polio(3)',
                                    'polio_iv' => 'Polio(4)',
                                    'campak' => 'Campak',
                                    'hepatitis_i' => 'Hepatitis(1)',
                                    'hepatitis_ii' => 'Hepatitis(2)',
                                    'hepatitis_iii' => 'Hepatitis(3)',
                                    'tt_i' => 'T T(1)',
                                    'tt_ii' => 'T T(2)',
                                    'jumlah_balita_1' => 'Jumlah Balita (Diare)',
                                    'diare_dapat_oralit' => 'Yang Dapat Oralit',
                                    'jumlah_balita_2' => 'Jumlah Balita',
                                ];
                            @endphp

                            @foreach ($fields as $field => $label)
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="{{ $field }}" class="form-label">{{ $label }}</label>
                                        <input type="number" name="{{ $field }}" id="{{ $field }}"
                                            class="form-control" value="{{ old($field, $PosyanduHasil->$field ?? 0) }}"
                                            placeholder="Masukkan {{ $label }}">
                                    </div>
                                </div>
                            @endforeach

                            <!-- Tombol Aksi -->
                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <a href="{{ route('backend.posyanduhasil.index') }}" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
