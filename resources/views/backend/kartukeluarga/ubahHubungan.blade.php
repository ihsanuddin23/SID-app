@extends('backend.master')

@section('content')
    <!-- Modal Ubah Hubungan Keluarga -->
    <div class="modal fade" id="ubahHubunganModal" tabindex="-1" aria-labelledby="ubahHubunganModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ubahHubunganModalLabel">Ubah Hubungan Keluarga</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>NIK:</strong> {{ $warga->nik }}</p>
                    <p><strong>Nama Penduduk:</strong> {{ $warga->nama }}</p>
                    <form action="{{ route('backend.kartukeluarga.updateHubungan', $warga->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="hubungan_keluarga" class="form-label">Hubungan</label>
                            <select name="hubungan_keluarga" id="hubungan_keluarga" class="form-control">
                                <option value="1" {{ $warga->hubungan_keluarga == 1 ? 'selected' : '' }}>Kepala
                                    Keluarga</option>
                                <option value="2" {{ $warga->hubungan_keluarga == 2 ? 'selected' : '' }}>Suami</option>
                                <option value="3" {{ $warga->hubungan_keluarga == 3 ? 'selected' : '' }}>Istri</option>
                                <option value="4" {{ $warga->hubungan_keluarga == 4 ? 'selected' : '' }}>Anak</option>
                                <option value="5" {{ $warga->hubungan_keluarga == 5 ? 'selected' : '' }}>Menantu
                                </option>
                                <option value="6" {{ $warga->hubungan_keluarga == 6 ? 'selected' : '' }}>Cucu</option>
                                <option value="7" {{ $warga->hubungan_keluarga == 7 ? 'selected' : '' }}>Orang Tua
                                </option>
                                <option value="8" {{ $warga->hubungan_keluarga == 8 ? 'selected' : '' }}>Mertua
                                </option>
                                <option value="9" {{ $warga->hubungan_keluarga == 9 ? 'selected' : '' }}>Famili
                                </option>
                                <option value="10" {{ $warga->hubungan_keluarga == 10 ? 'selected' : '' }}>Pembantu
                                </option>
                                <option value="11" {{ $warga->hubungan_keluarga == 11 ? 'selected' : '' }}>Lainnya
                                </option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script untuk otomatis menampilkan modal saat halaman dimuat -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var modalElement = document.getElementById('ubahHubunganModal');
            var modal = new bootstrap.Modal(modalElement);
            modal.show();
        });
    </script>
@endsection
