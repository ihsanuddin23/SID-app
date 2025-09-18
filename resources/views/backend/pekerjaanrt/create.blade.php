@extends('backend.master')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card shadow-sm">
                        <div class="card-header text-center">
                            <h5 class="mb-0">Form Pekerjaan RT</h5>
                        </div>
                        <div class="card-body">
                            @if (Session::has('success'))
                                <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                                    {{ Session::get('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('backend.pekerjaanrt.store') }}" method="POST">
                                @csrf

                                <!-- Identitas RT -->
                                <div class="row mb-3 align-items-center">
                                    <label for="identitasrt_id" class="col-md-3 col-form-label">Identitas RT</label>
                                    <div class="col-md-9">
                                        <select name="identitasrt_id" id="identitasrt_id"
                                            class="form-select @error('identitasrt_id') is-invalid @enderror">
                                            <option value="">Pilih Identitas RT</option>
                                            @foreach ($identitas as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ old('identitasrt_id') == $item->id ? 'selected' : '' }}>
                                                    RT {{ $item->nomor_rt }} - RW {{ $item->nomor_rw }} - Dusun
                                                    {{ $item->dusun }} - Nama RT:
                                                    {{ ucwords(strtolower($item->nama_ketua_rt)) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('identitasrt_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Jumlah Penduduk (Read-only) -->
                                <div class="row mb-3 align-items-center">
                                    <label for="jumlah_penduduk" class="col-md-3 col-form-label">Jumlah Penduduk</label>
                                    <div class="col-md-9">
                                        <input type="text" name="jumlah_penduduk" id="jumlah_penduduk"
                                            class="form-control" value="{{ old('jumlah_penduduk') }}" readonly>
                                    </div>
                                </div>

                                <!-- Pertanian, Kehutanan, Perikanan -->
                                <div class="row mb-3 align-items-center">
                                    <label for="pertanian_kehutan_perikanan" class="col-md-3 col-form-label">Pertanian,
                                        Kehutanan, Perikanan</label>
                                    <div class="col-md-9">
                                        <input type="number" name="pertanian_kehutan_perikanan"
                                            id="pertanian_kehutan_perikanan"
                                            class="form-control @error('pertanian_kehutan_perikanan') is-invalid @enderror"
                                            value="{{ old('pertanian_kehutan_perikanan', 0) }}" oninput="calculateTotal()"
                                            max="999">
                                        @error('pertanian_kehutan_perikanan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Pertambangan dan Penggalian -->
                                <div class="row mb-3 align-items-center">
                                    <label for="pertambangan_dan_penggalian" class="col-md-3 col-form-label">Pertambangan
                                        dan Penggalian</label>
                                    <div class="col-md-9">
                                        <input type="number" name="pertambangan_dan_penggalian"
                                            id="pertambangan_dan_penggalian"
                                            class="form-control @error('pertambangan_dan_penggalian') is-invalid @enderror"
                                            value="{{ old('pertambangan_dan_penggalian', 0) }}" oninput="calculateTotal()"
                                            max="999">
                                        @error('pertambangan_dan_penggalian')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Industri Pengolahan -->
                                <div class="row mb-3 align-items-center">
                                    <label for="industri_pengolahan" class="col-md-3 col-form-label">Industri
                                        Pengolahan</label>
                                    <div class="col-md-9">
                                        <input type="number" name="industri_pengolahan" id="industri_pengolahan"
                                            class="form-control @error('industri_pengolahan') is-invalid @enderror"
                                            value="{{ old('industri_pengolahan', 0) }}" oninput="calculateTotal()"
                                            max="999">
                                        @error('industri_pengolahan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Pengadaan Listrik, Gas, Uap -->
                                <div class="row mb-3 align-items-center">
                                    <label for="pengadaan_listrik_gas_uap" class="col-md-3 col-form-label">Pengadaan
                                        Listrik, Gas, Uap</label>
                                    <div class="col-md-9">
                                        <input type="number" name="pengadaan_listrik_gas_uap"
                                            id="pengadaan_listrik_gas_uap"
                                            class="form-control @error('pengadaan_listrik_gas_uap') is-invalid @enderror"
                                            value="{{ old('pengadaan_listrik_gas_uap', 0) }}" oninput="calculateTotal()"
                                            max="999">
                                        @error('pengadaan_listrik_gas_uap')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Treatment Air Limbah dan Remediasi -->
                                <div class="row mb-3 align-items-center">
                                    <label for="treatment_air_limbah_dan_remediasi"
                                        class="col-md-3 col-form-label">Treatment Air Limbah dan Remediasi</label>
                                    <div class="col-md-9">
                                        <input type="number" name="treatment_air_limbah_dan_remediasi"
                                            id="treatment_air_limbah_dan_remediasi"
                                            class="form-control @error('treatment_air_limbah_dan_remediasi') is-invalid @enderror"
                                            value="{{ old('treatment_air_limbah_dan_remediasi', 0) }}"
                                            oninput="calculateTotal()" max="999">
                                        @error('treatment_air_limbah_dan_remediasi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Konstruksi -->
                                <div class="row mb-3 align-items-center">
                                    <label for="konstruksi" class="col-md-3 col-form-label">Konstruksi</label>
                                    <div class="col-md-9">
                                        <input type="number" name="konstruksi" id="konstruksi"
                                            class="form-control @error('konstruksi') is-invalid @enderror"
                                            value="{{ old('konstruksi', 0) }}" oninput="calculateTotal()"
                                            max="999">
                                        @error('konstruksi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Perdagangan Besar dan Eceran -->
                                <div class="row mb-3 align-items-center">
                                    <label for="perdagangan_besar_eceran" class="col-md-3 col-form-label">Perdagangan
                                        Besar dan Eceran</label>
                                    <div class="col-md-9">
                                        <input type="number" name="perdagangan_besar_eceran"
                                            id="perdagangan_besar_eceran"
                                            class="form-control @error('perdagangan_besar_eceran') is-invalid @enderror"
                                            value="{{ old('perdagangan_besar_eceran', 0) }}" oninput="calculateTotal()"
                                            max="999">
                                        @error('perdagangan_besar_eceran')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Pengangkutan dan Pergudangan -->
                                <div class="row mb-3 align-items-center">
                                    <label for="pengangkutan_dan_pergudangan" class="col-md-3 col-form-label">Pengangkutan
                                        dan Pergudangan</label>
                                    <div class="col-md-9">
                                        <input type="number" name="pengangkutan_dan_pergudangan"
                                            id="pengangkutan_dan_pergudangan"
                                            class="form-control @error('pengangkutan_dan_pergudangan') is-invalid @enderror"
                                            value="{{ old('pengangkutan_dan_pergudangan', 0) }}"
                                            oninput="calculateTotal()" max="999">
                                        @error('pengangkutan_dan_pergudangan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Penyediaan Akomodasi dan Makan Minum -->
                                <div class="row mb-3 align-items-center">
                                    <label for="penyediaan_akomodasi_dan_makan_minum"
                                        class="col-md-3 col-form-label">Penyediaan Akomodasi dan Makan Minum</label>
                                    <div class="col-md-9">
                                        <input type="number" name="penyediaan_akomodasi_dan_makan_minum"
                                            id="penyediaan_akomodasi_dan_makan_minum"
                                            class="form-control @error('penyediaan_akomodasi_dan_makan_minum') is-invalid @enderror"
                                            value="{{ old('penyediaan_akomodasi_dan_makan_minum', 0) }}"
                                            oninput="calculateTotal()" max="999">
                                        @error('penyediaan_akomodasi_dan_makan_minum')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Informasi dan Komunikasi -->
                                <div class="row mb-3 align-items-center">
                                    <label for="informasi_dan_komunikasi" class="col-md-3 col-form-label">Informasi dan
                                        Komunikasi</label>
                                    <div class="col-md-9">
                                        <input type="number" name="informasi_dan_komunikasi"
                                            id="informasi_dan_komunikasi"
                                            class="form-control @error('informasi_dan_komunikasi') is-invalid @enderror"
                                            value="{{ old('informasi_dan_komunikasi', 0) }}" oninput="calculateTotal()"
                                            max="999">
                                        @error('informasi_dan_komunikasi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Aktivitas Keuangan dan Asuransi -->
                                <div class="row mb-3 align-items-center">
                                    <label for="aktivitas_keuangan_dan_asuransi" class="col-md-3 col-form-label">Aktivitas
                                        Keuangan dan Asuransi</label>
                                    <div class="col-md-9">
                                        <input type="number" name="aktivitas_keuangan_dan_asuransi"
                                            id="aktivitas_keuangan_dan_asuransi"
                                            class="form-control @error('aktivitas_keuangan_dan_asuransi') is-invalid @enderror"
                                            value="{{ old('aktivitas_keuangan_dan_asuransi', 0) }}"
                                            oninput="calculateTotal()" max="999">
                                        @error('aktivitas_keuangan_dan_asuransi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Real Estat -->
                                <div class="row mb-3 align-items-center">
                                    <label for="real_estat" class="col-md-3 col-form-label">Real Estat</label>
                                    <div class="col-md-9">
                                        <input type="number" name="real_estat" id="real_estat"
                                            class="form-control @error('real_estat') is-invalid @enderror"
                                            value="{{ old('real_estat', 0) }}" oninput="calculateTotal()"
                                            max="999">
                                        @error('real_estat')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Aktivitas Profesional Ilmiah dan Teknis -->
                                <div class="row mb-3 align-items-center">
                                    <label for="aktivitas_profesional_ilmiah_teknis"
                                        class="col-md-3 col-form-label">Aktivitas Profesional Ilmiah dan Teknis</label>
                                    <div class="col-md-9">
                                        <input type="number" name="aktivitas_profesional_ilmiah_teknis"
                                            id="aktivitas_profesional_ilmiah_teknis"
                                            class="form-control @error('aktivitas_profesional_ilmiah_teknis') is-invalid @enderror"
                                            value="{{ old('aktivitas_profesional_ilmiah_teknis', 0) }}"
                                            oninput="calculateTotal()" max="999">
                                        @error('aktivitas_profesional_ilmiah_teknis')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Aktivitas Penyewaan dan Opsi -->
                                <div class="row mb-3 align-items-center">
                                    <label for="aktivitas_penyewaan_dan_opsi" class="col-md-3 col-form-label">Aktivitas
                                        Penyewaan dan Opsi</label>
                                    <div class="col-md-9">
                                        <input type="number" name="aktivitas_penyewaan_dan_opsi"
                                            id="aktivitas_penyewaan_dan_opsi"
                                            class="form-control @error('aktivitas_penyewaan_dan_opsi') is-invalid @enderror"
                                            value="{{ old('aktivitas_penyewaan_dan_opsi', 0) }}"
                                            oninput="calculateTotal()" max="999">
                                        @error('aktivitas_penyewaan_dan_opsi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Administrasi Pemerintahan dan Pertahanan -->
                                <div class="row mb-3 align-items-center">
                                    <label for="administrasi_pemerintahan_pertahanan"
                                        class="col-md-3 col-form-label">Administrasi Pemerintahan dan Pertahanan</label>
                                    <div class="col-md-9">
                                        <input type="number" name="administrasi_pemerintahan_pertahanan"
                                            id="administrasi_pemerintahan_pertahanan"
                                            class="form-control @error('administrasi_pemerintahan_pertahanan') is-invalid @enderror"
                                            value="{{ old('administrasi_pemerintahan_pertahanan', 0) }}"
                                            oninput="calculateTotal()" max="999">
                                        @error('administrasi_pemerintahan_pertahanan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Pendidikan -->
                                <div class="row mb-3 align-items-center">
                                    <label for="pendidikan" class="col-md-3 col-form-label">Pendidikan</label>
                                    <div class="col-md-9">
                                        <input type="number" name="pendidikan" id="pendidikan"
                                            class="form-control @error('pendidikan') is-invalid @enderror"
                                            value="{{ old('pendidikan', 0) }}" oninput="calculateTotal()"
                                            max="999">
                                        @error('pendidikan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Aktivitas Kesehatan dan Sosial -->
                                <div class="row mb-3 align-items-center">
                                    <label for="aktivitas_kesehatan_dan_sosial" class="col-md-3 col-form-label">Aktivitas
                                        Kesehatan dan Sosial</label>
                                    <div class="col-md-9">
                                        <input type="number" name="aktivitas_kesehatan_dan_sosial"
                                            id="aktivitas_kesehatan_dan_sosial"
                                            class="form-control @error('aktivitas_kesehatan_dan_sosial') is-invalid @enderror"
                                            value="{{ old('aktivitas_kesehatan_dan_sosial', 0) }}"
                                            oninput="calculateTotal()" max="999">
                                        @error('aktivitas_kesehatan_dan_sosial')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Kesenian, Hiburan, dan Rekreasi -->
                                <div class="row mb-3 align-items-center">
                                    <label for="kesenian_hiburan_dan_rekreasi" class="col-md-3 col-form-label">Kesenian,
                                        Hiburan, dan Rekreasi</label>
                                    <div class="col-md-9">
                                        <input type="number" name="kesenian_hiburan_dan_rekreasi"
                                            id="kesenian_hiburan_dan_rekreasi"
                                            class="form-control @error('kesenian_hiburan_dan_rekreasi') is-invalid @enderror"
                                            value="{{ old('kesenian_hiburan_dan_rekreasi', 0) }}"
                                            oninput="calculateTotal()" max="999">
                                        @error('kesenian_hiburan_dan_rekreasi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Aktivitas Jasa Lainnya -->
                                <div class="row mb-3 align-items-center">
                                    <label for="aktivitas_jasa_lainnya" class="col-md-3 col-form-label">Aktivitas Jasa
                                        Lainnya</label>
                                    <div class="col-md-9">
                                        <input type="number" name="aktivitas_jasa_lainnya" id="aktivitas_jasa_lainnya"
                                            class="form-control @error('aktivitas_jasa_lainnya') is-invalid @enderror"
                                            value="{{ old('aktivitas_jasa_lainnya', 0) }}" oninput="calculateTotal()"
                                            max="999">
                                        @error('aktivitas_jasa_lainnya')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Aktivitas Keluarga Pemberi Kerja -->
                                <div class="row mb-3 align-items-center">
                                    <label for="aktivitas_keluarga_pemberi_kerja"
                                        class="col-md-3 col-form-label">Aktivitas Keluarga Pemberi Kerja</label>
                                    <div class="col-md-9">
                                        <input type="number" name="aktivitas_keluarga_pemberi_kerja"
                                            id="aktivitas_keluarga_pemberi_kerja"
                                            class="form-control @error('aktivitas_keluarga_pemberi_kerja') is-invalid @enderror"
                                            value="{{ old('aktivitas_keluarga_pemberi_kerja', 0) }}"
                                            oninput="calculateTotal()" max="999">
                                        @error('aktivitas_keluarga_pemberi_kerja')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Aktivitas Badan Internasional dan BEI -->
                                <div class="row mb-3 align-items-center">
                                    <label for="aktivitas_badan_internasional_dan_bei"
                                        class="col-md-3 col-form-label">Aktivitas Badan Internasional dan BEI</label>
                                    <div class="col-md-9">
                                        <input type="number" name="aktivitas_badan_internasional_dan_bei"
                                            id="aktivitas_badan_internasional_dan_bei"
                                            class="form-control @error('aktivitas_badan_internasional_dan_bei') is-invalid @enderror"
                                            value="{{ old('aktivitas_badan_internasional_dan_bei', 0) }}"
                                            oninput="calculateTotal()" max="999">
                                        @error('aktivitas_badan_internasional_dan_bei')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Tombol Aksi -->
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="reset" class="btn btn-secondary">Reset</button>
                                    <button type="submit" class="btn btn-primary">Tambah</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Implementasi fungsi calculateTotal() -->
    <script>
        function calculateTotal() {
            // Daftar ID dari input yang ingin dijumlahkan
            const fields = [
                'pertanian_kehutan_perikanan',
                'pertambangan_dan_penggalian',
                'industri_pengolahan',
                'pengadaan_listrik_gas_uap',
                'treatment_air_limbah_dan_remediasi',
                'konstruksi',
                'perdagangan_besar_eceran',
                'pengangkutan_dan_pergudangan',
                'penyediaan_akomodasi_dan_makan_minum',
                'informasi_dan_komunikasi',
                'aktivitas_keuangan_dan_asuransi',
                'real_estat',
                'aktivitas_profesional_ilmiah_teknis',
                'aktivitas_penyewaan_dan_opsi',
                'administrasi_pemerintahan_pertahanan',
                'pendidikan',
                'aktivitas_kesehatan_dan_sosial',
                'kesenian_hiburan_dan_rekreasi',
                'aktivitas_jasa_lainnya',
                'aktivitas_keluarga_pemberi_kerja',
                'aktivitas_badan_internasional_dan_bei'
            ];

            let total = 0;
            fields.forEach(function(field) {
                // Ambil nilai dari input, parsing ke integer; jika tidak ada nilai (NaN), anggap 0
                const value = parseInt(document.getElementById(field).value) || 0;
                total += value;
            });
            // Update input jumlah_penduduk dengan total yang telah dihitung
            document.getElementById('jumlah_penduduk').value = total;
        }

        // Opsional: panggil calculateTotal() saat halaman pertama kali dimuat untuk memastikan nilai default terhitung
        document.addEventListener('DOMContentLoaded', calculateTotal);
    </script>
@endsection
