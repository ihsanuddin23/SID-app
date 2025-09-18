<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dusun extends Model
{
    use HasFactory;
    protected $table = 'dusun';
    protected $fillable = [
        'no_dusun','nama_kawil'
    ];
    public function warga()
    {
        return $this->hasMany(Warga::class, 'dusun_id');
    }
    public function identitasRw()
    {
        return $this->hasMany(IdentitasRw::class, 'dusun_id');
    }
    public function identitasRt()
    {
        return $this->hasMany(IdentitasRt::class, 'dusun_id');
    }
    public function surats()
    {
        return $this->hasMany(Surat::class, 'dusun_id');
    }
    public function SuratPindahPenduduk()
    {
        return $this->hasMany(Surat::class, 'dusun_id');
    }
    public function wargaAktif()
    {
        return $this->hasMany(Warga::class, 'dusun_id')
            ->whereIn('kependudukan', ['TETAP', 'PENDATANG', 'BELUM MENGISI']);
    }
    // Relationship untuk menghitung KK secara unik hanya dari warga aktif
    public function wargaAktifDistinctKK()
    {
        return $this->hasMany(Warga::class, 'dusun_id')
                    ->whereIn('kependudukan', ['TETAP', 'PENDATANG', 'BELUM MENGISI'])
                    ->select('dusun_id', \DB::raw('MIN(id) as id'))
                    ->groupBy('dusun_id', 'nomor_kk');
    }

}
