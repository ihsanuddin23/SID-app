@extends('backend.master')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card shadow-sm">
                        <div class="card-header">
                            <h5 class="mb-0">Edit Dusun</h5>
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

                            <form action="{{ route('backend.dusun.update', $dusun->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <!-- Nomor Dusun -->
                                <div class="mb-3">
                                    <label for="no_dusun" class="form-label">Nomor Dusun</label>
                                    <select class="form-control @error('no_dusun') is-invalid @enderror" id="no_dusun"
                                        name="no_dusun">
                                        <option value="">-- Pilih Dusun --</option>
                                        <option value="1" {{ $dusun->no_dusun == '1' ? 'selected' : '' }}>Dusun 1
                                        </option>
                                        <option value="2" {{ $dusun->no_dusun == '2' ? 'selected' : '' }}>Dusun 2
                                        </option>
                                        <option value="3" {{ $dusun->no_dusun == '3' ? 'selected' : '' }}>Dusun 3
                                        </option>
                                    </select>
                                </div>

                                <!-- Nama Kawil -->
                                <div class="mb-3">
                                    <label for="nama_kawil" class="form-label">Nama Kawil</label>
                                    <input type="text" class="form-control @error('nama_kawil') is-invalid @enderror"
                                        id="nama_kawil" name="nama_kawil"
                                        value="{{ old('nama_kawil', $dusun->nama_kawil) }}">
                                    @error('nama_kawil')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Tombol aksi -->
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('backend.dusun.index') }}" class="btn btn-secondary">Batal</a>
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
