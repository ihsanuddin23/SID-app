<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    use HasFactory;
     // Tentukan nama tabel jika tidak sesuai dengan nama model
     protected $table = 'surat';

     // Kolom yang boleh diisi (mass assignable)
        protected $fillable = [
            'nama',
            'tempat_lahir',
            'tanggal_lahir',
            'alamat_sekarang',
            'pendidikan',
            'kewarganegaraan',
            'agama',
            'nomor_surat',
            'keperluan',
            'keterangan',
            'tgl_mulai',
            'tgl_berakhir',
            'nama_pemerintah',
            'dusun_id',
            'identitas_rt_id',
            'identitas_rw_id',
            'warga_id',
            'jabatan',
            'jenis_surat',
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
