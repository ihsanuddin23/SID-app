<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warga extends Model
{
    use HasFactory;
    // Tentukan nama tabel jika tidak sesuai dengan konvensi Laravel
    protected $table = 'warga';

    // Tentukan kolom yang dapat diisi massal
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
        'dusun_id', 'identitas_rw_id', 'identitas_rt_id','original_hubungan', 'catatan', 'tanggal_peristiwa'
    ];


    // Jika Anda ingin mendefinisikan relasi dengan model lain, Anda bisa menambahkannya di sini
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
    public function surat()
    {
        return $this->hasMany(Surat::class, 'warga_id', 'id');
    }
    // Relasi ke model SuratPindahPenduduk
    public function SuratPindahPenduduk()
    {
        return $this->hasMany(Surat::class, 'warga_id', 'id')->where('jenis_surat', 'Keterangan Pindah Penduduk');
    }



    // public function kartuKeluarga()
    // {
    //     return $this->hasOne(KartuKeluarga::class, 'nik', 'nik');
    // }
    public function kartuKeluarga()
    {
        return $this->belongsTo(KartuKeluarga::class, 'kartu_keluarga_id', 'id');
    }
    public function anggotaKeluarga()
    {
        return $this->hasMany(Warga::class, 'nomor_kk', 'nomor_kk')
                    ->where('kependudukan', '!=', 'TIDAK AKTIF')
                    ->whereNotIn('status_dasar', ['PINDAH', 'HILANG', 'MATI']);
    }
    // Di model Warga
    public function chatbotSurat()
    {
        return $this->hasMany(ChatbotSurat::class, 'nik', 'nik');
    }


}
