@extends('backend.master')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card shadow-sm">
                        <div class="card-header text-center">
                            <h5 class="mb-0">Edit Identitas RT</h5>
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

                            <form action="{{ route('backend.identitasrt.update', $identitasrt->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label for="dusun_id" class="form-label">Dusun</label>
                                        <select class="form-control @error('dusun_id') is-invalid @enderror" id="dusun_id"
                                            name="dusun_id">
                                            <option value="">-- Pilih Dusun --</option>
                                            @foreach ($dusun as $d)
                                                <option value="{{ $d->id }}"
                                                    {{ $identitasrt->dusun_id == $d->id ? 'selected' : '' }}>
                                                    {{ $d->no_dusun }}</option>
                                            @endforeach
                                        </select>
                                        @error('dusun_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="identitas_rw_id" class="form-label">Nomor RW</label>
                                        <select class="form-control @error('identitas_rw_id') is-invalid @enderror"
                                            name="identitas_rw_id" id="identitas_rw_id">
                                            <option value="">-- Pilih RW --</option>
                                            @foreach ($identitasrw as $rw)
                                                <option value="{{ $rw->id }}"
                                                    {{ $identitasrt->identitas_rw_id == $rw->id ? 'selected' : '' }}>
                                                    {{ $rw->nomor_rw }}</option>
                                            @endforeach
                                        </select>
                                        @error('identitas_rw_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="nomor_rt" class="form-label">Nomor RT</label>
                                        <input type="text" class="form-control @error('nomor_rt') is-invalid @enderror"
                                            id="nomor_rt" name="nomor_rt" value="{{ $identitasrt->nomor_rt }}">
                                        @error('nomor_rt')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="nama_ketua_rt" class="form-label">Nama Ketua RT</label>
                                    <input type="text" class="form-control @error('nama_ketua_rt') is-invalid @enderror"
                                        id="nama_ketua_rt" name="nama_ketua_rt" value="{{ $identitasrt->nama_ketua_rt }}">
                                    @error('nama_ketua_rt')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="tanggal_lahir_ketua_rt" class="form-label">Tanggal Lahir</label>
                                        <input type="date"
                                            class="form-control @error('tanggal_lahir_ketua_rt') is-invalid @enderror"
                                            id="tanggal_lahir_ketua_rt" name="tanggal_lahir_ketua_rt"
                                            value="{{ $identitasrt->tanggal_lahir_ketua_rt }}">
                                        @error('tanggal_lahir_ketua_rt')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="pendidikan_ketua_rt" class="form-label">Pendidikan</label>
                                        <input type="text"
                                            class="form-control @error('pendidikan_ketua_rt') is-invalid @enderror"
                                            id="pendidikan_ketua_rt" name="pendidikan_ketua_rt"
                                            value="{{ $identitasrt->pendidikan_ketua_rt }}">
                                        @error('pendidikan_ketua_rt')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="pekerjaan_ketua_rt" class="form-label">Pekerjaan</label>
                                        <input type="text"
                                            class="form-control @error('pekerjaan_ketua_rt') is-invalid @enderror"
                                            id="pekerjaan_ketua_rt" name="pekerjaan_ketua_rt"
                                            value="{{ $identitasrt->pekerjaan_ketua_rt }}">
                                        @error('pekerjaan_ketua_rt')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="nomor_telepon_ketua_rt" class="form-label">Nomor Telepon</label>
                                        <input type="text"
                                            class="form-control @error('nomor_telepon_ketua_rt') is-invalid @enderror"
                                            id="nomor_telepon_ketua_rt" name="nomor_telepon_ketua_rt"
                                            value="{{ $identitasrt->nomor_telepon_ketua_rt }}">
                                        @error('nomor_telepon_ketua_rt')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('backend.identitasrt.index') }}" class="btn btn-secondary">Batal</a>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
