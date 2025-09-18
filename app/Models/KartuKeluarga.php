<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KartuKeluarga extends Model
{
    use HasFactory;
    protected $table = 'kartu_keluarga';
    protected $fillable = [
        'nama', 'nik', 'status_ktp_elektronik', 'status_rekam', 'nomor_kk',
        'hubungan_keluarga', 'jenis_kelamin', 'agama', 'kependudukan','status_dasar',
        'no_akta', 'tempat_lahir', 'tanggal_lahir', 'waktu_lahir', 'tempat_dilahirkan',
        'jenis_kelahiran', 'anak_ke', 'penolong_kelahiran', 'berat_lahir', 'panjang_lahir',
        'pendidikan', 'pendidikan_ditempuh', 'pekerjaan', 'kewarganegaraan', 'no_paspor',
        'tanggal_paspor', 'no_kitap_kitas', 'nik_ayah', 'nama_ayah_kandung',
        'nik_ibu', 'nama_ibu_kandung', 'no_telepon', 'alamat_sebelumnya', 'alamat_sekarang',
        'status', 'no_akta_perkawinan', 'tanggal_perkawinan', 'akta_perceraian', 'tanggal_perceraian',
        'gol_darah', 'riwayat_cacat', 'riwayat_penyakit', 'akseptor_kb', 'jenis_bansos',
        'dusun_id', 'identitas_rw_id', 'identitas_rt_id'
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
    public function warga()
    {
        return $this->belongsTo(Warga::class, 'nik', 'nik');
    }
}
