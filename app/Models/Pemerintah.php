<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemerintah extends Model
{
    use HasFactory;
    protected $table = 'pemerintah'; // Nama tabel

    protected $fillable = [
        'thumbnail',
        'nama',
        'jabatan',
        'niap',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'pendidikan_terakhir',
        'nomor_sk',
        'tanggal_sk',
        'masa_jabatan',
        'status',
        'tupoksi_jabatan',
    ];
    public function surats()
    {
        return $this->hasMany(Surat::class, 'nama_pemerintah');
    }
}
