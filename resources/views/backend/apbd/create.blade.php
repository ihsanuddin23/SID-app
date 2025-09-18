@extends('backend.master')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y d-flex ">
            <div class="col-md-12">
                <div class="card">
                    <h5 class="card-header ">APBD</h5>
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

                        <form action="{{ route('backend.apbd.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <!-- Row Utama -->
                            <div class="row">
                                <div class="mb-3">
                                    <label for="tahun" class="form-label fw-bold">Tahun</label>
                                    <select name="tahun" id="tahun" class="form-control" required>
                                        <option value="">Pilih Tahun</option>
                                        @for ($i = date('Y'); $i >= 1900; $i--)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                    @error('tahun')
                                        <div class="error-message text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="realisasi_status" class="form-label fw-bold">Realisasi APBD</label>
                                    <select name="realisasi_status" id="realisasi_status" class="form-control" required>
                                        <option value="">Pilih Status Realisasi</option>
                                        <option value="ya">Ya</option>
                                        <option value="tidak">Tidak</option>
                                    </select>
                                    @error('realisasi_status')
                                        <div class="error-message text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="gambar" class="form-label">Unggah Gambar</label>
                                    <input type="file" class="form-control" id="gambar" name="gambar"
                                        accept="image/*">
                                    @error('gambar')
                                        <div class="error-message text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Tombol Submit -->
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
    <script>
        document.getElementById('realisasi_status').addEventListener('change', function() {
            let realisasiInput = document.getElementById('realisasi_input');
            if (this.value === 'ya') {
                realisasiInput.style.display = 'block';
            } else {
                realisasiInput.style.display = 'none';
                document.getElementById('realisasi').value = ''; // Kosongkan input realisasi jika "Tidak" dipilih
            }
        });
    </script>

@endsection
