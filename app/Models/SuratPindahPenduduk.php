<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratPindahPenduduk extends Model
{
    use HasFactory;

    // Nama tabel yang digunakan oleh model
    protected $table = 'surat_pindah_penduduk';
    protected $casts = [
        'pengikut' => 'array',
    ];

    // Menentukan kolom-kolom yang dapat diisi secara massal
    protected $fillable = [
        'nama', 'tempat_lahir', 'tanggal_lahir', 'alamat_sekarang', 'pendidikan',
        'kewarganegaraan', 'agama', 'nomor_surat', 'keterangan', 'nama_pemerintah',
        'dusun_id', 'identitas_rt_id', 'identitas_rw_id', 'warga_id', 'jabatan',
        'jenis_surat', 'telepon_pemohon', 'alasan_pindah', 'klasifikasi_pindah',
        'alamat_tujuan', 'rt_tujuan', 'rw_tujuan', 'dusun_tujuan', 'desa_tujuan',
        'kecamatan_tujuan', 'kabupaten_tujuan', 'provinsi_tujuan', 'kode_pos_tujuan',
        'telepon_tujuan', 'jenis_kepindahan', 'status_kk_tidak_pindah', 'status_kk_pindah',
        'pengikut', 'tanggal_pindah'
    ];

    public function dusun()
    {
        return $this->belongsTo(Dusun::class, 'dusun_id');
    }
    public function identitasRt()
    {
        return $this->belongsTo(IdentitasRt::class, 'identitas_rt_id');
    }
    public function identitasRw()
    {
        return $this->belongsTo(IdentitasRw::class, 'identitas_rw_id');
    }
    public function pemerintah()
    {
        return $this->belongsTo(Pemerintah::class, 'nama_pemerintah');
    }
    public function warga()
    {
        return $this->belongsTo(Warga::class, 'warga_id', 'id');
    }
}
