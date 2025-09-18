<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IdentitasRt extends Model
{
    use HasFactory;
    protected $table = 'identitas_rt';

    // Menentukan kolom yang dapat diisi melalui mass assignment
    protected $fillable = [
        'dusun_id','identitas_rw_id',  'nomor_rt', 'nama_ketua_rt',
        'tanggal_lahir_ketua_rt', 'pendidikan_ketua_rt', 'pekerjaan_ketua_rt', 'nomor_telepon_ketua_rt'
    ];
    public function identitasRw()
    {
        return $this->belongsTo(IdentitasRw::class, 'identitas_rw_id');
    }

    public function dusun()
    {
        return $this->belongsTo(Dusun::class, 'dusun_id');
    }
    public function warga()
    {
        return $this->hasMany(Warga::class, 'identitas_rt_id', 'id');
    }
    public function surats()
    {
        return $this->hasMany(Surat::class, 'identitas_rt_id');
    }
    public function SuratPindahPenduduk()
    {
        return $this->hasMany(Surat::class, 'identitas_rt_id');
    }
    public function wargaAktif()
    {
        return $this->hasMany(Warga::class, 'identitas_rt_id')
            ->whereIn('kependudukan', ['TETAP', 'PENDATANG', 'BELUM MENGISI']);
    }
}