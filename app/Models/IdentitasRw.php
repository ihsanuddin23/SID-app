<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IdentitasRw extends Model
{
    use HasFactory;
    protected $table = 'identitas_rw';
    protected $fillable = ['nomor_rw', 'dusun_id', 'nama_ketua_rw', 'nomor_telepon_ketua_rw'];

    public function dusun()
    {
        return $this->belongsTo(Dusun::class, 'dusun_id');
    }
    public function identitasRt()
    {
        return $this->hasMany(IdentitasRt::class, 'identitas_rw_id');
    }
    // Relasi ke Warga (Satu RW memiliki banyak warga)
    public function warga()
    {
        return $this->hasMany(Warga::class, 'identitas_rw_id', 'id');
    }
    public function surats()
    {
        return $this->hasMany(Surat::class, 'identitas_rw_id');
    }
    public function SuratPindahPenduduk()
    {
        return $this->hasMany(Surat::class, 'identitas_rw_id');
    }
}
