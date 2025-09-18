@extends('backend.master')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header ">
                        <h5 class="mb-0">Dusun</h5>
                    </div>
                    <div class="card-body">
                        @if (Session::has('success'))
                            <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                                {{ Session::get('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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

                        <form action="{{ route('backend.dusun.store') }}" method="POST">
                            @csrf

                            <!-- Nomor RW -->
                            <div class="mb-3">
                                <label for="no_dusun" class="form-label">Nomor Dusun</label>
                                <select class="form-control @error('no_dusun') is-invalid @enderror" id="no_dusun"
                                    name="no_dusun">
                                    <option value="">-- Pilih Dusun --</option>
                                    <option value="1" {{ old('no_dusun') == '01' ? 'selected' : '' }}>1
                                    </option>
                                    <option value="2" {{ old('no_dusun') == '02' ? 'selected' : '' }}>2
                                    </option>
                                    <option value="3" {{ old('no_dusun') == '03' ? 'selected' : '' }}>3
                                    </option>
                                </select>
                            </div>

                            <!-- Nama Kawil -->
                            <div class="mb-3">
                                <label for="nama_kawil" class="form-label">Nama Kawil</label>
                                <input type="text" class="form-control @error('nama_kawil') is-invalid @enderror"
                                    id="nama_kawil" name="nama_kawil" value="{{ old('nama_kawil') }}">
                                @error('nama_kawil')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tombol aksi -->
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
@endsection
