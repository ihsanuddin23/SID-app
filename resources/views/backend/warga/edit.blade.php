@extends('backend.master')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y d-flex justify-content-center align-items-center">
            <div class="col-md-12">
                <div class="card">
                    <h5 class="card-header">Postingan</h5>
                    <div class="card-body">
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
                        <form action="{{ route('backend.warga.update', $warga->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row mb-3">
                                <div class="col">
                                    <label for="dusun_id" class="form-label">Dusun</label>
                                    <select name="dusun_id" id="dusun_id"
                                        class="form-control @error('dusun_id') is-invalid @enderror">
                                        <option value="">Pilih Dusun</option>
                                        @foreach ($dusun as $d)
                                            <option value="{{ $d->id }}"
                                                {{ $d->id == $warga->dusun_id ? 'selected' : '' }}>
                                                {{ $d->no_dusun }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('dusun_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col">
                                    <label for="identitas_rw_id" class="form-label">RW</label>
                                    <select name="identitas_rw_id" id="identitas_rw_id"
                                        data-selected="{{ $warga->identitas_rw_id }}"
                                        class="form-control
                                            @error('identitas_rw_id') is-invalid @enderror">
                                        <option value="">Pilih RW</option>
                                    </select>
                                    @error('identitas_rw_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col">
                                    <label for="identitas_rt_id" class="form-label">RT</label>
                                    <select name="identitas_rt_id" id="identitas_rt_id"
                                        data-selected="{{ $warga->identitas_rt_id }}"
                                        class="form-control @error('identitas_rt_id') is-invalid @enderror">
                                        <option value="">Pilih RT</option>
                                    </select>
                                    @error('identitas_rt_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="nik" class="form-label">NIK</label>
                                    <input type="number" name="nik" id="nik"
                                        class="form-control @error('nik') is-invalid @enderror" placeholder="Masukkan NIK"
                                        value="{{ old('nik', $warga->nik) }}">
                                    @error('nik')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-8">
                                    <label for="nama" class="form-label">Nama Lengkap (tanpa gelar)</label>
                                    <input type="text" name="nama" id="nama"
                                        class="form-control @error('nama') is-invalid @enderror" placeholder="Masukkan Nama"
                                        value="{{ old('nama', $warga->nama) }}">
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Status Kepemilikan KTP</label>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Wajib KTP</th>
                                            <th>KTP Elektronik</th>
                                            <th>Status Rekam</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td id="wajibKTP">
                                                <!-- If there's an input or display for Wajib KTP, add it here -->
                                            </td>
                                            <td>
                                                <select name="status_ktp_elektronik" id="status_ktp_elektronik"
                                                    class="form-control @error('status_ktp_elektronik') is-invalid @enderror">
                                                    <option value="">Pilih KTP-EL</option>
                                                    <option value="1"
                                                        {{ old('status_ktp_elektronik', $warga->status_ktp_elektronik) == '1' ? 'selected' : '' }}>
                                                        BELUM
                                                    </option>
                                                    <option value="2"
                                                        {{ old('status_ktp_elektronik', $warga->status_ktp_elektronik) == '2' ? 'selected' : '' }}>
                                                        KTP-EL
                                                    </option>
                                                </select>
                                                @error('status_ktp_elektronik')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </td>
                                            <td>
                                                <select name="status_rekam" id="status_rekam"
                                                    class="form-control @error('status_rekam') is-invalid @enderror">
                                                    <option value="">Pilih Status Rekam</option>
                                                    <option value="1"
                                                        {{ old('status_rekam', $warga->status_rekam) == '1' ? 'selected' : '' }}>
                                                        BELUM WAJIB
                                                    </option>
                                                    <option value="2"
                                                        {{ old('status_rekam', $warga->status_rekam) == '2' ? 'selected' : '' }}>
                                                        BELUM REKAM
                                                    </option>
                                                    <option value="3"
                                                        {{ old('status_rekam', $warga->status_rekam) == '3' ? 'selected' : '' }}>
                                                        SUDAH REKAM
                                                    </option>
                                                    <option value="4"
                                                        {{ old('status_rekam', $warga->status_rekam) == '4' ? 'selected' : '' }}>
                                                        CARD PRINTED
                                                    </option>
                                                    <option value="5"
                                                        {{ old('status_rekam', $warga->status_rekam) == '5' ? 'selected' : '' }}>
                                                        PRINT READY RECORD
                                                    </option>
                                                    <option value="6"
                                                        {{ old('status_rekam', $warga->status_rekam) == '6' ? 'selected' : '' }}>
                                                        CARD SHIPPED
                                                    </option>
                                                    <option value="7"
                                                        {{ old('status_rekam', $warga->status_rekam) == '7' ? 'selected' : '' }}>
                                                        SENT FOR CARD PRINTING
                                                    </option>
                                                    <option value="8"
                                                        {{ old('status_rekam', $warga->status_rekam) == '8' ? 'selected' : '' }}>
                                                        CARD ISSUED
                                                    </option>
                                                </select>
                                                @error('status_rekam')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="nomor_kk" class="form-label">Nomor KK</label>
                                    <input type="number" name="nomor_kk" id="nomor_kk"
                                        class="form-control @error('nomor_kk') is-invalid @enderror"
                                        placeholder="Masukkan Nomor KK"
                                        value="{{ old('nomor_kk', $warga->nomor_kk ?? 0) }}">
                                    @error('nomor_kk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="hubungan_keluarga" class="form-label">Status Dalam Keluarga</label>
                                    <select name="hubungan_keluarga" id="hubungan_keluarga"
                                        class="form-control @error('hubungan_keluarga') is-invalid @enderror">
                                        <option value="">Pilih Status</option>
                                        <option value="1"
                                            {{ old('hubungan_keluarga', $warga->hubungan_keluarga) == '1' ? 'selected' : '' }}>
                                            Kepala Keluarga
                                        </option>
                                        <option value="2"
                                            {{ old('hubungan_keluarga', $warga->hubungan_keluarga) == '2' ? 'selected' : '' }}>
                                            Suami
                                        </option>
                                        <option value="3"
                                            {{ old('hubungan_keluarga', $warga->hubungan_keluarga) == '3' ? 'selected' : '' }}>
                                            Istri
                                        </option>
                                        <option value="4"
                                            {{ old('hubungan_keluarga', $warga->hubungan_keluarga) == '4' ? 'selected' : '' }}>
                                            Anak
                                        </option>
                                        <option value="5"
                                            {{ old('hubungan_keluarga', $warga->hubungan_keluarga) == '5' ? 'selected' : '' }}>
                                            Menantu
                                        </option>
                                        <option value="6"
                                            {{ old('hubungan_keluarga', $warga->hubungan_keluarga) == '6' ? 'selected' : '' }}>
                                            Cucu
                                        </option>
                                        <option value="7"
                                            {{ old('hubungan_keluarga', $warga->hubungan_keluarga) == '7' ? 'selected' : '' }}>
                                            Orang Tua
                                        </option>
                                        <option value="8"
                                            {{ old('hubungan_keluarga', $warga->hubungan_keluarga) == '8' ? 'selected' : '' }}>
                                            Mertua
                                        </option>
                                        <option value="9"
                                            {{ old('hubungan_keluarga', $warga->hubungan_keluarga) == '9' ? 'selected' : '' }}>
                                            Famili
                                        </option>
                                        <option value="10"
                                            {{ old('hubungan_keluarga', $warga->hubungan_keluarga) == '10' ? 'selected' : '' }}>
                                            Pembantu
                                        </option>
                                        <option value="11"
                                            {{ old('hubungan_keluarga', $warga->hubungan_keluarga) == '11' ? 'selected' : '' }}>
                                            Lainnya
                                        </option>
                                    </select>
                                    @error('hubungan_keluarga')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                    <select name="jenis_kelamin" id="jenis_kelamin"
                                        class="form-control @error('jenis_kelamin') is-invalid @enderror">
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="LAKI-LAKI"
                                            {{ old('jenis_kelamin', $warga->jenis_kelamin) == 'LAKI-LAKI' ? 'selected' : '' }}>
                                            Laki-laki
                                        </option>
                                        <option value="PEREMPUAN"
                                            {{ old('jenis_kelamin', $warga->jenis_kelamin) == 'PEREMPUAN' ? 'selected' : '' }}>
                                            Perempuan
                                        </option>
                                    </select>
                                    @error('jenis_kelamin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="agama" class="form-label">Agama</label>
                                    <select name="agama" id="agama"
                                        class="form-control @error('agama') is-invalid @enderror">
                                        <option value="">Pilih Agama</option>
                                        <option value="ISLAM"
                                            {{ old('agama', $warga->agama) == 'ISLAM' ? 'selected' : '' }}>ISLAM</option>
                                        <option value="KRISTEN"
                                            {{ old('agama', $warga->agama) == 'KRISTEN' ? 'selected' : '' }}>KRISTEN
                                        </option>
                                        <option value="KATHOLIK"
                                            {{ old('agama', $warga->agama) == 'KATHOLIK' ? 'selected' : '' }}>KATHOLIK
                                        </option>
                                        <option value="HINDU"
                                            {{ old('agama', $warga->agama) == 'HINDU' ? 'selected' : '' }}>HINDU</option>
                                        <option value="BUDDHA"
                                            {{ old('agama', $warga->agama) == 'BUDDHA' ? 'selected' : '' }}>BUDDHA</option>
                                        <option value="KONGHUCU"
                                            {{ old('agama', $warga->agama) == 'KONGHUCU' ? 'selected' : '' }}>KONGHUCU
                                        </option>
                                        <option value="Kepercayaan Terhadap Tuhan YME / Lainnya"
                                            {{ old('agama', $warga->agama) == 'Kepercayaan Terhadap Tuhan YME / Lainnya' ? 'selected' : '' }}>
                                            Kepercayaan Terhadap Tuhan YME / Lainnya
                                        </option>
                                        <option value="BELUM MENGISI"
                                            {{ old('agama', $warga->agama) == 'BELUM MENGISI' ? 'selected' : '' }}>
                                            BELUM MENGISI
                                        </option>
                                    </select>
                                    @error('agama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="kependudukan" class="form-label">Kependudukan</label>
                                    <select name="kependudukan" id="kependudukan"
                                        class="form-control @error('kependudukan') is-invalid @enderror">
                                        <option value="">Pilih Kependudukan</option>
                                        <option value="TETAP"
                                            {{ old('kependudukan', $warga->kependudukan) == 'TETAP' ? 'selected' : '' }}>
                                            TETAP</option>
                                        <option value="TIDAK TETAP"
                                            {{ old('kependudukan', $warga->kependudukan) == 'TIDAK TETAP' ? 'selected' : '' }}>
                                            TIDAK TETAP</option>
                                        <option value="TIDAK AKTIF"
                                            {{ old('kependudukan', $warga->kependudukan) == 'TIDAK AKTIF' ? 'selected' : '' }}>
                                            TIDAK AKTIF</option>
                                        <option value="PENDATANG"
                                            {{ old('kependudukan', $warga->kependudukan) == 'PENDATANG' ? 'selected' : '' }}>
                                            PENDATANG</option>
                                        <option value="BELUM MENGISI"
                                            {{ old('kependudukan', $warga->kependudukan) == 'BELUM MENGISI' ? 'selected' : '' }}>
                                            BELUM MENGISI
                                        </option>
                                    </select>
                                    @error('kependudukan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="status_dasar">Status Dasar</label>
                                    <select name="status_dasar" id="status_dasar" class="form-control">
                                        <option value="HIDUP" {{ $warga->status_dasar == 'HIDUP' ? 'selected' : '' }}>
                                            HIDUP</option>
                                        <option value="MATI" {{ $warga->status_dasar == 'MATI' ? 'selected' : '' }}>MATI
                                        </option>
                                        <option value="HILANG" {{ $warga->status_dasar == 'HILANG' ? 'selected' : '' }}>
                                            HILANG
                                        </option>
                                        <option value="PINDAH" {{ $warga->status_dasar == 'PINDAH' ? 'selected' : '' }}>
                                            PINDAH
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-4" id="tanggalPeristiwaContainer">
                                    <label for="tanggal_peristiwa" class="form-label">Tanggal Peristiwa</label>
                                    <input type="date" name="tanggal_peristiwa" id="tanggal_peristiwa"
                                        class="form-control @error('tanggal_peristiwa') is-invalid @enderror"
                                        value="{{ old('tanggal_peristiwa', $warga->tanggal_peristiwa) }}">
                                    @error('tanggal_peristiwa')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4" id="catatanContainer">
                                    <label for="catatan">Catatan</label>
                                    <textarea name="catatan" id="catatan" class="form-control @error('catatan') is-invalid @enderror" rows="4">{{ old('catatan', $warga->catatan) }}</textarea>
                                    @error('catatan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text" style="color: red;">
                                        *mati/hilang terangkan penyebabnya, pindah tuliskan alamat pindah.
                                    </small>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group subtitle_head">
                                    <label for="" class="text-right px-3 py-2 d-block text-white"
                                        style="background-color: black;">Data Kelahiran :</label>
                                </div>
                            </div>
                            <div class="row mb-3 mt-3">
                                <div class="col-md-4">
                                    <label for="no_akta" class="form-label">Nomor Akta Kelahiran</label>
                                    <input type="text" name="no_akta" id="no_akta"
                                        class="form-control @error('no_akta') is-invalid @enderror"
                                        placeholder="Nomor Akta Kelahiran" value="{{ old('no_akta', $warga->no_akta) }}">
                                    @error('no_akta')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-8">
                                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" id="tempat_lahir"
                                        class="form-control @error('tempat_lahir') is-invalid @enderror"
                                        placeholder="Masukkan Tempat Lahir"
                                        value="{{ old('tempat_lahir', $warga->tempat_lahir) }}">
                                    @error('tempat_lahir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                                        class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                        value="{{ old('tanggal_lahir', $warga->tanggal_lahir) }}">
                                    @error('tanggal_lahir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="waktu_lahir" class="form-label">Waktu Lahir</label>
                                    <input type="time" name="waktu_lahir" id="waktu_lahir"
                                        class="form-control @error('waktu_lahir') is-invalid @enderror"
                                        value="{{ old('waktu_lahir', $warga->waktu_lahir) }}">
                                    @error('waktu_lahir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="tempat_dilahirkan" class="form-label">Tempat Dilahirkan</label>
                                    <select name="tempat_dilahirkan" id="tempat_dilahirkan"
                                        class="form-control @error('tempat_dilahirkan') is-invalid @enderror">
                                        <option value="">Pilih Tempat Dilahirkan</option>
                                        <option value="1"
                                            {{ old('tempat_dilahirkan', $warga->tempat_dilahirkan) == '1' ? 'selected' : '' }}>
                                            RS/RB
                                        </option>
                                        <option value="2"
                                            {{ old('tempat_dilahirkan', $warga->tempat_dilahirkan) == '2' ? 'selected' : '' }}>
                                            PUSKESMAS
                                        </option>
                                        <option value="3"
                                            {{ old('tempat_dilahirkan', $warga->tempat_dilahirkan) == '3' ? 'selected' : '' }}>
                                            POLINDES
                                        </option>
                                        <option value="4"
                                            {{ old('tempat_dilahirkan', $warga->tempat_dilahirkan) == '4' ? 'selected' : '' }}>
                                            RUMAH
                                        </option>
                                        <option value="5"
                                            {{ old('tempat_dilahirkan', $warga->tempat_dilahirkan) == '5' ? 'selected' : '' }}>
                                            LAINNYA
                                        </option>
                                    </select>
                                    @error('tempat_dilahirkan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="jenis_kelahiran" class="form-label">Jenis Kelahiran</label>
                                    <select name="jenis_kelahiran" id="jenis_kelahiran"
                                        class="form-control @error('jenis_kelahiran') is-invalid @enderror">
                                        <option value="">Pilih Jenis Kelahiran</option>
                                        <option value="1"
                                            {{ old('jenis_kelahiran', $warga->jenis_kelahiran) == '1' ? 'selected' : '' }}>
                                            TUNGGAL
                                        </option>
                                        <option value="2"
                                            {{ old('jenis_kelahiran', $warga->jenis_kelahiran) == '2' ? 'selected' : '' }}>
                                            KEMBAR 2
                                        </option>
                                        <option value="3"
                                            {{ old('jenis_kelahiran', $warga->jenis_kelahiran) == '3' ? 'selected' : '' }}>
                                            KEMBAR 3
                                        </option>
                                        <option value="4"
                                            {{ old('jenis_kelahiran', $warga->jenis_kelahiran) == '4' ? 'selected' : '' }}>
                                            KEMBAR 4
                                        </option>
                                    </select>
                                    @error('jenis_kelahiran')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="anak_ke" class="form-label">Anak Ke (isi dengan angka)</label>
                                    <input type="text" name="anak_ke" id="anak_ke"
                                        class="form-control @error('anak_ke') is-invalid @enderror"
                                        placeholder="Anak Ke Berapa" value="{{ old('anak_ke', $warga->anak_ke ?? 0) }}"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                    @error('anak_ke')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="penolong_kelahiran" class="form-label">Penolong Kelahiran</label>
                                    <select name="penolong_kelahiran" id="penolong_kelahiran"
                                        class="form-control @error('penolong_kelahiran') is-invalid @enderror">
                                        <option value="">Pilih Penolong Kelahiran</option>
                                        <option value="1"
                                            {{ old('penolong_kelahiran', $warga->penolong_kelahiran) == '1' ? 'selected' : '' }}>
                                            DOKTER
                                        </option>
                                        <option value="2"
                                            {{ old('penolong_kelahiran', $warga->penolong_kelahiran) == '2' ? 'selected' : '' }}>
                                            BIDAN PERAWAT
                                        </option>
                                        <option value="3"
                                            {{ old('penolong_kelahiran', $warga->penolong_kelahiran) == '3' ? 'selected' : '' }}>
                                            DUKUN
                                        </option>
                                        <option value="4"
                                            {{ old('penolong_kelahiran', $warga->penolong_kelahiran) == '4' ? 'selected' : '' }}>
                                            LAINNYA
                                        </option>
                                    </select>
                                    @error('penolong_kelahiran')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="berat_lahir" class="form-label">Berat Lahir (Kg)</label>
                                    <input type="text" name="berat_lahir" id="berat_lahir"
                                        class="form-control @error('berat_lahir') is-invalid @enderror"
                                        placeholder="Berat Lahir" value="{{ old('berat_lahir', $warga->berat_lahir) }}"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                    @error('berat_lahir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="panjang_lahir" class="form-label">Panjang Lahir (cm)</label>
                                    <input type="text" name="panjang_lahir" id="panjang_lahir"
                                        class="form-control @error('panjang_lahir') is-invalid @enderror"
                                        placeholder="Panjang Lahir"
                                        value="{{ old('panjang_lahir', $warga->panjang_lahir) }}"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                    @error('panjang_lahir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group subtitle_head">
                                    <label for="" class="text-right px-3 py-2 d-block text-white"
                                        style="background-color: black;">PENDIDIKAN DAN PEKERJAAN :</label>
                                </div>
                            </div>
                            <div class="row mb-3 mt-3">
                                <div class="col-md-4">
                                    <label for="pendidikan" class="form-label">Pendidikan Dalam KK</label>
                                    <select name="pendidikan" id="pendidikan"
                                        class="form-control @error('pendidikan') is-invalid @enderror">
                                        <option value="">Pilih Pendidikan (Dalam KK)</option>
                                        <option value="TIDAK / BELUM SEKOLAH"
                                            {{ old('pendidikan', $warga->pendidikan) == 'TIDAK / BELUM SEKOLAH' ? 'selected' : '' }}>
                                            TIDAK / BELUM SEKOLAH</option>
                                        <option value="BELUM TAMAT SD/SEDERAJAT"
                                            {{ old('pendidikan', $warga->pendidikan) == 'BELUM TAMAT SD/SEDERAJAT' ? 'selected' : '' }}>
                                            BELUM TAMAT SD/SEDERAJAT</option>
                                        <option value="TAMAT SD / SEDERAJAT"
                                            {{ old('pendidikan', $warga->pendidikan) == 'TAMAT SD / SEDERAJAT' ? 'selected' : '' }}>
                                            TAMAT SD / SEDERAJAT</option>
                                        <option value="SLTP/SEDERAJAT"
                                            {{ old('pendidikan', $warga->pendidikan) == 'SLTP/SEDERAJAT' ? 'selected' : '' }}>
                                            SLTP/SEDERAJAT</option>
                                        <option value="SLTA / SEDERAJAT"
                                            {{ old('pendidikan', $warga->pendidikan) == 'SLTA / SEDERAJAT' ? 'selected' : '' }}>
                                            SLTA / SEDERAJAT</option>
                                        <option value="DIPLOMA I / II"
                                            {{ old('pendidikan', $warga->pendidikan) == 'DIPLOMA I / II' ? 'selected' : '' }}>
                                            DIPLOMA I / II</option>
                                        <option value="AKADEMI/ DIPLOMA III/S. MUDA"
                                            {{ old('pendidikan', $warga->pendidikan) == 'AKADEMI/ DIPLOMA III/S. MUDA' ? 'selected' : '' }}>
                                            AKADEMI/ DIPLOMA III/S. MUDA</option>
                                        <option value="DIPLOMA IV/ STRATA I"
                                            {{ old('pendidikan', $warga->pendidikan) == 'DIPLOMA IV/ STRATA I' ? 'selected' : '' }}>
                                            DIPLOMA IV/ STRATA I</option>
                                        <option value="STRATA II"
                                            {{ old('pendidikan', $warga->pendidikan) == 'STRATA II' ? 'selected' : '' }}>
                                            STRATA II</option>
                                        <option value="STRATA III"
                                            {{ old('pendidikan', $warga->pendidikan) == 'STRATA III' ? 'selected' : '' }}>
                                            STRATA III</option>
                                        <option value="BELUM MENGISI"
                                            {{ old('pendidikan', $warga->pendidikan) == 'BELUM MENGISI' ? 'selected' : '' }}>
                                            BELUM MENGISI</option>
                                    </select>
                                    @error('pendidikan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="pendidikan_ditempuh" class="form-label">Pendidikan Sedang Ditempuh</label>
                                    <select name="pendidikan_ditempuh" id="pendidikan_ditempuh"
                                        class="form-control @error('pendidikan_ditempuh') is-invalid @enderror">
                                        <option value="">Pilih Pendidikan</option>
                                        <option value="1"
                                            {{ old('pendidikan_ditempuh', $warga->pendidikan_ditempuh) == '1' ? 'selected' : '' }}>
                                            BELUM MASUK TK/KELOMPOK BERMAIN
                                        </option>
                                        <option value="2"
                                            {{ old('pendidikan_ditempuh', $warga->pendidikan_ditempuh) == '2' ? 'selected' : '' }}>
                                            SEDANG TK/KELOMPOK BERMAIN
                                        </option>
                                        <option value="3"
                                            {{ old('pendidikan_ditempuh', $warga->pendidikan_ditempuh) == '3' ? 'selected' : '' }}>
                                            TIDAK PERNAH SEKOLAH
                                        </option>
                                        <option value="4"
                                            {{ old('pendidikan_ditempuh', $warga->pendidikan_ditempuh) == '4' ? 'selected' : '' }}>
                                            SEDANG SD/SEDERAJAT
                                        </option>
                                        <option value="5"
                                            {{ old('pendidikan_ditempuh', $warga->pendidikan_ditempuh) == '5' ? 'selected' : '' }}>
                                            TIDAK TAMAT SD/SEDERAJAT
                                        </option>
                                        <option value="6"
                                            {{ old('pendidikan_ditempuh', $warga->pendidikan_ditempuh) == '6' ? 'selected' : '' }}>
                                            SEDANG SLTP/SEDERAJAT
                                        </option>
                                        <option value="7"
                                            {{ old('pendidikan_ditempuh', $warga->pendidikan_ditempuh) == '7' ? 'selected' : '' }}>
                                            SEDANG SLTA/SEDERAJAT
                                        </option>
                                        <option value="8"
                                            {{ old('pendidikan_ditempuh', $warga->pendidikan_ditempuh) == '8' ? 'selected' : '' }}>
                                            SEDANG D-1/SEDERAJAT
                                        </option>
                                        <option value="9"
                                            {{ old('pendidikan_ditempuh', $warga->pendidikan_ditempuh) == '9' ? 'selected' : '' }}>
                                            SEDANG D-2/SEDERAJAT
                                        </option>
                                        <option value="10"
                                            {{ old('pendidikan_ditempuh', $warga->pendidikan_ditempuh) == '10' ? 'selected' : '' }}>
                                            SEDANG D-3/SEDERAJAT
                                        </option>
                                        <option value="11"
                                            {{ old('pendidikan_ditempuh', $warga->pendidikan_ditempuh) == '11' ? 'selected' : '' }}>
                                            SEDANG S-1/SEDERAJAT
                                        </option>
                                        <option value="12"
                                            {{ old('pendidikan_ditempuh', $warga->pendidikan_ditempuh) == '12' ? 'selected' : '' }}>
                                            SEDANG S-2/SEDERAJAT
                                        </option>
                                        <option value="13"
                                            {{ old('pendidikan_ditempuh', $warga->pendidikan_ditempuh) == '13' ? 'selected' : '' }}>
                                            SEDANG S-3/SEDERAJAT
                                        </option>
                                        <option value="14"
                                            {{ old('pendidikan_ditempuh', $warga->pendidikan_ditempuh) == '14' ? 'selected' : '' }}>
                                            SEDANG SLB A/SEDERAJAT
                                        </option>
                                        <option value="15"
                                            {{ old('pendidikan_ditempuh', $warga->pendidikan_ditempuh) == '15' ? 'selected' : '' }}>
                                            SEDANG SLB B/SEDERAJAT
                                        </option>
                                        <option value="16"
                                            {{ old('pendidikan_ditempuh', $warga->pendidikan_ditempuh) == '16' ? 'selected' : '' }}>
                                            SEDANG SLB C/SEDERAJAT
                                        </option>
                                        <option value="17"
                                            {{ old('pendidikan_ditempuh', $warga->pendidikan_ditempuh) == '17' ? 'selected' : '' }}>
                                            TIDAK DAPAT MEMBACA DAN MENULIS HURUF LATIN/ARAB
                                        </option>
                                        <option value="18"
                                            {{ old('pendidikan_ditempuh', $warga->pendidikan_ditempuh) == '18' ? 'selected' : '' }}>
                                            TIDAK SEDANG SEKOLAH
                                        </option>
                                    </select>
                                    @error('pendidikan_ditempuh')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="pekerjaan" class="form-label">Pekerjaan</label>
                                    <select name="pekerjaan" id="pekerjaan"
                                        class="form-control @error('pekerjaan') is-invalid @enderror">
                                        <option value="">Pilih Pekerjaan</option>
                                        @foreach ($pekerjaanOptions as $option)
                                            <option value="{{ $option }}"
                                                {{ old('pekerjaan', $warga->pekerjaan) == $option ? 'selected' : '' }}>
                                                {{ $option }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('pekerjaan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group subtitle_head">
                                    <label for="" class="text-right px-3 py-2 d-block text-white"
                                        style="background-color: black;">DATA KEWARGANEGARAAN :</label>
                                </div>
                            </div>
                            <div class="row mb-3 mt-3">
                                <div class="col-md-4">
                                    <label for="kewarganegaraan" class="form-label">Kewarganegaraan</label>
                                    <select name="kewarganegaraan" id="kewarganegaraan"
                                        class="form-control @error('kewarganegaraan') is-invalid @enderror">
                                        <option value="">Pilih Warga Negara</option>
                                        <option value="WNI"
                                            {{ old('kewarganegaraan', $warga->kewarganegaraan) == 'WNI' ? 'selected' : '' }}>
                                            WNI
                                        </option>
                                        <option value="WNA"
                                            {{ old('kewarganegaraan', $warga->kewarganegaraan) == 'WNA' ? 'selected' : '' }}>
                                            WNA
                                        </option>
                                        <option value="DUA KEWARGANEGARAAN"
                                            {{ old('kewarganegaraan', $warga->kewarganegaraan) == 'DUA KEWARGANEGARAAN' ? 'selected' : '' }}>
                                            DUA KEWARGANEGARAAN
                                        </option>
                                        <option value="BELUM MENGISI"
                                            {{ old('kewarganegaraan', $warga->kewarganegaraan) == 'BELUM MENGISI' ? 'selected' : '' }}>
                                            BELUM MENGISI
                                        </option>
                                    </select>
                                    @error('kewarganegaraan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-8">
                                    <label for="no_paspor" class="form-label">Nomor Paspor</label>
                                    <input type="text" name="no_paspor" id="no_paspor"
                                        class="form-control @error('no_paspor') is-invalid @enderror"
                                        placeholder="Nomor Paspor" value="{{ old('no_paspor', $warga->no_paspor) }}">
                                    @error('no_paspor')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="tanggal_paspor" class="form-label">Tanggal Berakhir Paspor</label>
                                    <input type="date" name="tanggal_paspor" id="tanggal_paspor"
                                        class="form-control @error('tanggal_paspor') is-invalid @enderror"
                                        value="{{ old('tanggal_paspor', $warga->tanggal_paspor) }}">
                                    @error('tanggal_paspor')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-8">
                                    <label for="no_kitap_kitas" class="form-label">Nomor KITAS/KITAP</label>
                                    <input type="text" name="no_kitap_kitas" id="no_kitap_kitas"
                                        class="form-control @error('no_kitap_kitas') is-invalid @enderror"
                                        placeholder="Nomor KITAS/KITAP"
                                        value="{{ old('no_kitap_kitas', $warga->no_kitap_kitas) }}">
                                    @error('no_kitap_kitas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group subtitle_head">
                                    <label for="" class="text-right px-3 py-2 d-block text-white"
                                        style="background-color: black;">DATA ORANG TUA :</label>
                                </div>
                            </div>
                            <div class="row mb-3 mt-3">
                                <div class="col-md-4">
                                    <label for="nik_ayah" class="form-label">NIK Ayah</label>
                                    <input type="text" name="nik_ayah" id="nik_ayah"
                                        class="form-control @error('nik_ayah') is-invalid @enderror"
                                        placeholder="Nomor NIK Ayah" value="{{ old('nik_ayah', $warga->nik_ayah) }}">
                                    @error('nik_ayah')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-8">
                                    <label for="nama_ayah_kandung" class="form-label">Nama Ayah Kandung</label>
                                    <input type="text" name="nama_ayah_kandung" id="nama_ayah_kandung"
                                        class="form-control @error('nama_ayah_kandung') is-invalid @enderror"
                                        placeholder="Masukkan Nama Ayah Kandung"
                                        value="{{ old('nama_ayah_kandung', $warga->nama_ayah_kandung) }}">
                                    @error('nama_ayah_kandung')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="nik_ibu" class="form-label">NIK Ibu</label>
                                    <input type="text" name="nik_ibu" id="nik_ibu"
                                        class="form-control @error('nik_ibu') is-invalid @enderror"
                                        placeholder="Nomor NIK Ibu" value="{{ old('nik_ibu', $warga->nik_ibu) }}">
                                    @error('nik_ibu')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-8">
                                    <label for="nama_ibu_kandung" class="form-label">Nama Ibu Kandung</label>
                                    <input type="text" name="nama_ibu_kandung" id="nama_ibu_kandung"
                                        class="form-control @error('nama_ibu_kandung') is-invalid @enderror"
                                        placeholder="Masukkan Nama Ibu Kandung"
                                        value="{{ old('nama_ibu_kandung', $warga->nama_ibu_kandung) }}">
                                    @error('nama_ibu_kandung')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group subtitle_head">
                                    <label for="" class="text-right px-3 py-2 d-block text-white"
                                        style="background-color: black;">ALAMAT :</label>
                                </div>
                            </div>
                            <div class="row mb-3 mt-3">
                                <div class="col-md-12">
                                    <label for="no_telepon" class="form-label">Nomor Telepon</label>
                                    <input type="text" name="no_telepon" id="no_telepon"
                                        class="form-control @error('no_telepon') is-invalid @enderror"
                                        placeholder="Nomor Telepon" value="{{ old('no_telepon', $warga->no_telepon) }}">
                                    @error('no_telepon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-12">
                                    <label for="alamat_sebelumnya" class="form-label">Alamat Sebelumnya</label>
                                    <input type="text" name="alamat_sebelumnya" id="alamat_sebelumnya"
                                        class="form-control @error('alamat_sebelumnya') is-invalid @enderror"
                                        placeholder="Alamat Sebelumnya"
                                        value="{{ old('alamat_sebelumnya', $warga->alamat_sebelumnya) }}">
                                    @error('alamat_sebelumnya')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-12">
                                    <label for="alamat_sekarang" class="form-label">Alamat Sekarang</label>
                                    <input type="text" name="alamat_sekarang" id="alamat_sekarang"
                                        class="form-control @error('alamat_sekarang') is-invalid @enderror"
                                        placeholder="Alamat Sekarang"
                                        value="{{ old('alamat_sekarang', $warga->alamat_sekarang) }}">
                                    @error('alamat_sekarang')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group subtitle_head">
                                    <label for="" class="text-right px-3 py-2 d-block text-white"
                                        style="background-color: black;">STATUS PERKAWINAN :</label>
                                </div>
                            </div>
                            <div class="row mb-3 mt-3">
                                <div class="col-md-4">
                                    <label for="status" class="form-label">Status Perkawinan</label>
                                    <select name="status" id="status"
                                        class="form-control @error('status') is-invalid @enderror">
                                        <option value="">Pilih Status Perkawinan</option>
                                        <option value="BELUM KAWIN"
                                            {{ old('status', $warga->status) == 'BELUM KAWIN' ? 'selected' : '' }}>
                                            Belum Kawin
                                        </option>
                                        <option value="KAWIN"
                                            {{ old('status', $warga->status) == 'KAWIN' ? 'selected' : '' }}>
                                            Kawin
                                        </option>
                                        <option value="CERAI HIDUP"
                                            {{ old('status', $warga->status) == 'CERAI HIDUP' ? 'selected' : '' }}>
                                            Cerai Hidup
                                        </option>
                                        <option value="CERAI MATI"
                                            {{ old('status', $warga->status) == 'CERAI MATI' ? 'selected' : '' }}>
                                            Cerai Mati
                                        </option>
                                        <option value="BELUM MENGISI"
                                            {{ old('status', $warga->status) == 'BELUM MENGISI' ? 'selected' : '' }}>
                                            Belum Mengisi
                                        </option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="no_akta_perkawinan" class="form-label">No. Akta Nikah (Buku
                                        Nikah)/Perkawinan</label>
                                    <input type="text" name="no_akta_perkawinan" id="no_akta_perkawinan"
                                        class="form-control @error('no_akta_perkawinan') is-invalid @enderror"
                                        placeholder="Nomor Akta Perkawinan"
                                        value="{{ old('no_akta_perkawinan', $warga->no_akta_perkawinan) }}">
                                    @error('no_akta_perkawinan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="tanggal_perkawinan" class="form-label">Tanggal Perkawinan (Wajib diisi
                                        apabila status KAWIN)</label>
                                    <input type="date" name="tanggal_perkawinan" id="tanggal_perkawinan"
                                        class="form-control @error('tanggal_perkawinan') is-invalid @enderror"
                                        value="{{ old('tanggal_perkawinan', $warga->tanggal_perkawinan) }}">
                                    @error('tanggal_perkawinan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-8">
                                    <label for="akta_perceraian" class="form-label">Akta Perceraian</label>
                                    <input type="text" name="akta_perceraian" id="akta_perceraian"
                                        class="form-control @error('akta_perceraian') is-invalid @enderror"
                                        placeholder="Akta Perceraian"
                                        value="{{ old('akta_perceraian', $warga->akta_perceraian) }}">
                                    @error('akta_perceraian')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="tanggal_perceraian" class="form-label">Tanggal Perceraian (Wajib diisi
                                        apabila status CERAI)</label>
                                    <input type="date" name="tanggal_perceraian" id="tanggal_perceraian"
                                        class="form-control @error('tanggal_perceraian') is-invalid @enderror"
                                        value="{{ old('tanggal_perceraian', $warga->tanggal_perceraian) }}">
                                    @error('tanggal_perceraian')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group subtitle_head">
                                    <label for="" class="text-right px-3 py-2 d-block text-white"
                                        style="background-color: black;">DATA KESEHATAN :</label>
                                </div>
                            </div>
                            <div class="row mb-3 mt-3">
                                <div class="col-md-4">
                                    <label for="gol_darah" class="form-label">Golongan Darah</label>
                                    <select name="gol_darah" id="gol_darah"
                                        class="form-control @error('gol_darah') is-invalid @enderror">
                                        <option value="">Pilih Golongan Darah</option>
                                        <option value="A"
                                            {{ old('gol_darah', $warga->gol_darah) == 'A' ? 'selected' : '' }}>A</option>
                                        <option value="B"
                                            {{ old('gol_darah', $warga->gol_darah) == 'B' ? 'selected' : '' }}>B</option>
                                        <option value="AB"
                                            {{ old('gol_darah', $warga->gol_darah) == 'AB' ? 'selected' : '' }}>AB
                                        </option>
                                        <option value="O"
                                            {{ old('gol_darah', $warga->gol_darah) == 'O' ? 'selected' : '' }}>O</option>
                                        <option value="A+"
                                            {{ old('gol_darah', $warga->gol_darah) == 'A+' ? 'selected' : '' }}>A+
                                        </option>
                                        <option value="A-"
                                            {{ old('gol_darah', $warga->gol_darah) == 'A-' ? 'selected' : '' }}>A-
                                        </option>
                                        <option value="B+"
                                            {{ old('gol_darah', $warga->gol_darah) == 'B+' ? 'selected' : '' }}>B+
                                        </option>
                                        <option value="B-"
                                            {{ old('gol_darah', $warga->gol_darah) == 'B-' ? 'selected' : '' }}>B-
                                        </option>
                                        <option value="AB+"
                                            {{ old('gol_darah', $warga->gol_darah) == 'AB+' ? 'selected' : '' }}>AB+
                                        </option>
                                        <option value="AB-"
                                            {{ old('gol_darah', $warga->gol_darah) == 'AB-' ? 'selected' : '' }}>AB-
                                        </option>
                                        <option value="O+"
                                            {{ old('gol_darah', $warga->gol_darah) == 'O+' ? 'selected' : '' }}>O+
                                        </option>
                                        <option value="O-"
                                            {{ old('gol_darah', $warga->gol_darah) == 'O-' ? 'selected' : '' }}>O-
                                        </option>
                                        <option value="TIDAK TAHU"
                                            {{ old('gol_darah', $warga->gol_darah) == 'TIDAK TAHU' ? 'selected' : '' }}>
                                            TIDAK TAHU</option>
                                        <option value="BELUM MENGISI"
                                            {{ old('gol_darah', $warga->gol_darah) == 'BELUM MENGISI' ? 'selected' : '' }}>
                                            BELUM MENGISI</option>
                                    </select>
                                    @error('gol_darah')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="riwayat_cacat" class="form-label">Cacat</label>
                                    <select name="riwayat_cacat" id="riwayat_cacat"
                                        class="form-control @error('riwayat_cacat') is-invalid @enderror">
                                        <option value="">Pilih Jenis Cacat</option>
                                        <option value="CACAT FISIK"
                                            {{ old('riwayat_cacat', $warga->riwayat_cacat) == 'CACAT FISIK' ? 'selected' : '' }}>
                                            CACAT FISIK
                                        </option>
                                        <option value="CACAT NETRA/BUTA"
                                            {{ old('riwayat_cacat', $warga->riwayat_cacat) == 'CACAT NETRA/BUTA' ? 'selected' : '' }}>
                                            CACAT NETRA/BUTA
                                        </option>
                                        <option value="CACAT RUNGU/WICARA"
                                            {{ old('riwayat_cacat', $warga->riwayat_cacat) == 'CACAT RUNGU/WICARA' ? 'selected' : '' }}>
                                            CACAT RUNGU/WICARA
                                        </option>
                                        <option value="CACAT MENTAL/JIWA"
                                            {{ old('riwayat_cacat', $warga->riwayat_cacat) == 'CACAT MENTAL/JIWA' ? 'selected' : '' }}>
                                            CACAT MENTAL/JIWA
                                        </option>
                                        <option value="CACAT FISIK DAN MENTAL"
                                            {{ old('riwayat_cacat', $warga->riwayat_cacat) == 'CACAT FISIK DAN MENTAL' ? 'selected' : '' }}>
                                            CACAT FISIK DAN MENTAL
                                        </option>
                                        <option value="CACAT LAINNYA"
                                            {{ old('riwayat_cacat', $warga->riwayat_cacat) == 'CACAT LAINNYA' ? 'selected' : '' }}>
                                            CACAT LAINNYA
                                        </option>
                                        <option value="TIDAK CACAT"
                                            {{ old('riwayat_cacat', $warga->riwayat_cacat) == 'TIDAK CACAT' ? 'selected' : '' }}>
                                            TIDAK CACAT
                                        </option>
                                        <option value="BELUM MENGISI"
                                            {{ old('riwayat_cacat', $warga->riwayat_cacat) == 'BELUM MENGISI' ? 'selected' : '' }}>
                                            BELUM MENGISI
                                        </option>
                                    </select>
                                    @error('riwayat_cacat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="riwayat_penyakit" class="form-label">Sakit Menahun</label>
                                    <select name="riwayat_penyakit" id="riwayat_penyakit"
                                        class="form-control @error('riwayat_penyakit') is-invalid @enderror">
                                        <option value="">Pilih Sakit Menahun</option>
                                        <option value="JANTUNG"
                                            {{ old('riwayat_penyakit', $warga->riwayat_penyakit) == 'JANTUNG' ? 'selected' : '' }}>
                                            JANTUNG
                                        </option>
                                        <option value="LEVER"
                                            {{ old('riwayat_penyakit', $warga->riwayat_penyakit) == 'LEVER' ? 'selected' : '' }}>
                                            LEVER
                                        </option>
                                        <option value="PARU-PARU"
                                            {{ old('riwayat_penyakit', $warga->riwayat_penyakit) == 'PARU-PARU' ? 'selected' : '' }}>
                                            PARU-PARU
                                        </option>
                                        <option value="KANKER"
                                            {{ old('riwayat_penyakit', $warga->riwayat_penyakit) == 'KANKER' ? 'selected' : '' }}>
                                            KANKER
                                        </option>
                                        <option value="STROKE"
                                            {{ old('riwayat_penyakit', $warga->riwayat_penyakit) == 'STROKE' ? 'selected' : '' }}>
                                            STROKE
                                        </option>
                                        <option value="DIABETES MELITUS"
                                            {{ old('riwayat_penyakit', $warga->riwayat_penyakit) == 'DIABETES MELITUS' ? 'selected' : '' }}>
                                            DIABETES MELITUS
                                        </option>
                                        <option value="GINJAL"
                                            {{ old('riwayat_penyakit', $warga->riwayat_penyakit) == 'GINJAL' ? 'selected' : '' }}>
                                            GINJAL
                                        </option>
                                        <option value="MALARIA"
                                            {{ old('riwayat_penyakit', $warga->riwayat_penyakit) == 'MALARIA' ? 'selected' : '' }}>
                                            MALARIA
                                        </option>
                                        <option value="LEPRA/KUSTA"
                                            {{ old('riwayat_penyakit', $warga->riwayat_penyakit) == 'LEPRA/KUSTA' ? 'selected' : '' }}>
                                            LEPRA/KUSTA
                                        </option>
                                        <option value="HIV/AIDS"
                                            {{ old('riwayat_penyakit', $warga->riwayat_penyakit) == 'HIV/AIDS' ? 'selected' : '' }}>
                                            HIV/AIDS
                                        </option>
                                        <option value="GILA/STRESS"
                                            {{ old('riwayat_penyakit', $warga->riwayat_penyakit) == 'GILA/STRESS' ? 'selected' : '' }}>
                                            GILA/STRESS
                                        </option>
                                        <option value="TBC"
                                            {{ old('riwayat_penyakit', $warga->riwayat_penyakit) == 'TBC' ? 'selected' : '' }}>
                                            TBC
                                        </option>
                                        <option value="ASTHMA"
                                            {{ old('riwayat_penyakit', $warga->riwayat_penyakit) == 'ASTHMA' ? 'selected' : '' }}>
                                            ASTHMA
                                        </option>
                                        <option value="TIDAK ADA/TIDAK SAKIT"
                                            {{ old('riwayat_penyakit', $warga->riwayat_penyakit) == 'TIDAK ADA/TIDAK SAKIT' ? 'selected' : '' }}>
                                            TIDAK ADA/TIDAK SAKIT
                                        </option>
                                        <option value="BELUM MENGISI"
                                            {{ old('riwayat_penyakit', $warga->riwayat_penyakit) == 'BELUM MENGISI' ? 'selected' : '' }}>
                                            BELUM MENGISI
                                        </option>
                                    </select>
                                    @error('riwayat_penyakit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="akseptor_kb" class="form-label">Akseptor KB</label>
                                    <select name="akseptor_kb" id="akseptor_kb"
                                        class="form-control @error('akseptor_kb') is-invalid @enderror">
                                        <option value="">Pilih Status</option>
                                        <option value="1"
                                            {{ old('akseptor_kb', $warga->akseptor_kb) == '1' ? 'selected' : '' }}>PIL
                                        </option>
                                        <option value="2"
                                            {{ old('akseptor_kb', $warga->akseptor_kb) == '2' ? 'selected' : '' }}>IUD
                                        </option>
                                        <option value="3"
                                            {{ old('akseptor_kb', $warga->akseptor_kb) == '3' ? 'selected' : '' }}>SUNTIK
                                        </option>
                                        <option value="4"
                                            {{ old('akseptor_kb', $warga->akseptor_kb) == '4' ? 'selected' : '' }}>KONDOM
                                        </option>
                                        <option value="5"
                                            {{ old('akseptor_kb', $warga->akseptor_kb) == '5' ? 'selected' : '' }}>SUSUK
                                            KB</option>
                                        <option value="6"
                                            {{ old('akseptor_kb', $warga->akseptor_kb) == '6' ? 'selected' : '' }}>
                                            STERILISASI WANITA</option>
                                        <option value="7"
                                            {{ old('akseptor_kb', $warga->akseptor_kb) == '7' ? 'selected' : '' }}>
                                            STERILISASI PRIA</option>
                                        <option value="8"
                                            {{ old('akseptor_kb', $warga->akseptor_kb) == '8' ? 'selected' : '' }}>LAINNYA
                                        </option>
                                        <option value="9"
                                            {{ old('akseptor_kb', $warga->akseptor_kb) == '9' ? 'selected' : '' }}>BELUM
                                            MENGISI
                                        </option>
                                    </select>
                                    @error('akseptor_kb')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <div class="form-group subtitle_head">
                                    <label for="" class="text-right px-3 py-2 d-block text-white"
                                        style="background-color: black;">DATA BANSOS :</label>
                                </div>
                            </div>
                            <div class="row mb-3 mt-3">
                                <div class="col-md-12">
                                    <label for="jenis_bansos" class="form-label">Jenis Bansos</label>
                                    <input type="text" name="jenis_bansos" id="jenis_bansos"
                                        class="form-control @error('jenis_bansos') is-invalid @enderror"
                                        placeholder="Masukkan Jenis Bansos"
                                        value="{{ old('jenis_bansos', $warga->jenis_bansos) }}">
                                    @error('jenis_bansos')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('backend.warga.index') }}" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary">Perbarui</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            function loadRW(dusunID, selectedRW) {
                if (dusunID) {
                    $.ajax({
                        url: '/backend/get-rw/' + dusunID,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#identitas_rw_id').html('<option value="">Pilih RW</option>');
                            $.each(data, function(key, value) {
                                $('#identitas_rw_id').append('<option value="' + value.id +
                                    '" ' +
                                    (value.id == selectedRW ? 'selected' : '') + '>' + value
                                    .nomor_rw + '</option>');
                            });
                            if (selectedRW) {
                                loadRT(selectedRW, $('#identitas_rt_id').data('selected'));
                            }
                        },
                        error: function(xhr) {
                            console.log(xhr);
                            alert("Terjadi kesalahan: " + xhr.responseJSON.message);
                        }
                    });
                }
            }

            function loadRT(rwID, selectedRT) {
                if (rwID) {
                    $.ajax({
                        url: '/backend/get-rt/' + rwID,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#identitas_rt_id').html('<option value="">Pilih RT</option>');
                            $.each(data, function(key, value) {
                                $('#identitas_rt_id').append('<option value="' + value.id +
                                    '" ' +
                                    (value.id == selectedRT ? 'selected' : '') + '>' + value
                                    .nomor_rt + '</option>');
                            });
                        },
                        error: function(xhr) {
                            console.log(xhr);
                            alert("Terjadi kesalahan: " + xhr.responseJSON.message);
                        }
                    });
                }
            }

            let dusunID = $('#dusun_id').val();
            let rwID = $('#identitas_rw_id').data('selected');
            let rtID = $('#identitas_rt_id').data('selected');

            if (dusunID) {
                loadRW(dusunID, rwID);
            }

            $('#dusun_id').change(function() {
                let dusunID = $(this).val();
                $('#identitas_rw_id').html('<option value="">Pilih RW</option>');
                $('#identitas_rt_id').html('<option value="">Pilih RT</option>');
                loadRW(dusunID, null);
            });

            $('#identitas_rw_id').change(function() {
                let rwID = $(this).val();
                $('#identitas_rt_id').html('<option value="">Pilih RT</option>');
                loadRT(rwID, null);
            });
        });
        document.addEventListener("DOMContentLoaded", function() {
            const kependudukanSelect = document.getElementById("kependudukan");
            const statusDasarSelect = document.getElementById("status_dasar");

            function updateKependudukan() {
                if (statusDasarSelect.value === "MATI" || statusDasarSelect.value === "HILANG" || statusDasarSelect
                    .value === "PINDAH") {
                    kependudukanSelect.value = "TIDAK AKTIF";
                }
            }

            function updateStatusDasar() {
                if (kependudukanSelect.value === "TETAP") {
                    statusDasarSelect.value = "HIDUP";
                }
            }

            kependudukanSelect.addEventListener("change", updateStatusDasar);
            statusDasarSelect.addEventListener("change", updateKependudukan);
        });
        document.getElementById("status_ktp_elektronik").addEventListener("change", function() {
            let wajibKTP = document.getElementById("wajibKTP");
            if (this.value == "2") {
                wajibKTP.textContent = "WAJIB";
            } else if (this.value == "1") {
                wajibKTP.textContent = "BELUM";
            } else {
                wajibKTP.textContent = "";
            }
        });
        // Fungsi untuk mengecek kondisi dan menampilkan/menyembunyikan field
        function toggleFields() {
            const kependudukan = document.getElementById('kependudukan').value;
            const statusDasar = document.getElementById('status_dasar').value;
            const tanggalContainer = document.getElementById('tanggalPeristiwaContainer');
            const catatanContainer = document.getElementById('catatanContainer');

            // Hanya tampilkan field jika kependudukan adalah "TIDAK AKTIF"
            // dan status dasar salah satu dari "MATI", "PINDAH", atau "HILANG"
            if (kependudukan === "TIDAK AKTIF" &&
                (statusDasar === "MATI" || statusDasar === "PINDAH" || statusDasar === "HILANG")) {
                tanggalContainer.style.display = "block";
                catatanContainer.style.display = "block";
            } else {
                tanggalContainer.style.display = "none";
                catatanContainer.style.display = "none";
            }
        }

        // Event listener untuk perubahan pada select
        document.getElementById('kependudukan').addEventListener('change', toggleFields);
        document.getElementById('status_dasar').addEventListener('change', toggleFields);

        // Panggil fungsi pada load awal untuk memastikan kondisi sesuai dengan nilai default
        window.addEventListener('load', toggleFields);
    </script>
@endsection
