@extends('backend.master')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y d-flex justify-content-center align-items-center">
            <div class="col-md-7">
                <div class="card">
                    <h5 class="card-header">Peta RT</h5>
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
                        <form action="{{ route('backend.peta.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <!-- Input Kemasyarakatan -->
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="lat_long">Lokasi</label>
                                        <input type="text" class="form-control @error('lat_long') is-invalid @enderror"
                                            id="lat_long" name="lat_long" value="{{ old('lat_long', '-') }}">
                                        @error('lat_long')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label for="dusun_id" class="form-label">Dusun</label>
                                        <select name="dusun_id" id="dusun_id"
                                            class="form-control @error('dusun_id') is-invalid @enderror">
                                            <option value="">Pilih Dusun</option>
                                            @foreach ($dusun as $d)
                                                <option value="{{ $d->id }}"
                                                    {{ old('dusun_id') == $d->id ? 'selected' : '' }}>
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
                                            class="form-control @error('identitas_rw_id') is-invalid @enderror">
                                            <option value="">Pilih RW</option>
                                            @foreach ($identitasrw as $rw)
                                                <option value="{{ $rw->id }}"
                                                    {{ old('identitas_rw_id') == $rw->id ? 'selected' : '' }}>
                                                    {{ $rw->nomor_rw }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('identitas_rw_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col">
                                        <label for="identitas_rt_id" class="form-label">RT</label>
                                        <select name="identitas_rt_id" id="identitas_rt_id"
                                            class="form-control @error('identitas_rt_id') is-invalid @enderror">
                                            <option value="">Pilih RT</option>
                                            @foreach ($identitasrt as $rt)
                                                <option value="{{ $rt->id }}"
                                                    {{ old('identitas_rt_id') == $rt->id ? 'selected' : '' }}>
                                                    {{ $rt->nomor_rt }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('identitas_rt_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Aksi -->
                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <button type="reset" class="btn btn-secondary">Reset</button>
                                <button type="submit" class="btn btn-primary">Tambah</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('#dusun_id').change(function() {
                let dusunID = $(this).val();
                $('#identitas_rw_id').html('<option value="">Pilih RW</option>');
                $('#identitas_rt_id').html('<option value="">Pilih RT</option>');

                if (dusunID) {
                    $.ajax({
                        url: '/backend/get-rw/' + dusunID, // Sesuaikan dengan prefix backend
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            if (data.length > 0) {
                                $.each(data, function(key, value) {
                                    $('#identitas_rw_id').append('<option value="' +
                                        value.id + '">' + value.nomor_rw +
                                        '</option>');
                                });
                            } else {
                                alert("RW tidak ditemukan untuk dusun ini!");
                            }
                        },
                        error: function(xhr) {
                            console.log(xhr);
                            alert("Terjadi kesalahan: " + xhr.responseJSON.message);
                        }
                    });
                }
            });

            $('#identitas_rw_id').change(function() {
                let rwID = $(this).val();
                $('#identitas_rt_id').html('<option value="">Pilih RT</option>');

                if (rwID) {
                    $.ajax({
                        url: '/backend/get-rt/' + rwID, // Sesuaikan dengan prefix backend
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            if (data.length > 0) {
                                $.each(data, function(key, value) {
                                    $('#identitas_rt_id').append('<option value="' +
                                        value.id + '">' + value.nomor_rt +
                                        '</option>');
                                });
                            } else {
                                alert("RT tidak ditemukan untuk RW ini!");
                            }
                        },
                        error: function(xhr) {
                            console.log(xhr);
                            alert("Terjadi kesalahan: " + xhr.responseJSON.message);
                        }
                    });
                }
            });
        });
    </script>
@endsection
