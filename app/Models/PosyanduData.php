<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosyanduData extends Model
{
    use HasFactory;
     // Tentukan nama tabel
    protected $table = 'posyandu_data';

    // Tentukan kolom yang bisa diisi
    protected $fillable = [
        'nomor',
        'bulan',
        'jumlah_bayi_0_12_bulan',
        'jumlah_balita_1_5_tahun',
        'jumlah_wus',
        'jumlah_pus',
        'jumlah_hamil',
        'jumlah_menyusui',
        'jumlah_bayi_lahir',
        'jumlah_bayi_meninggal',
        'jumlah_kematian_ibu_hamil',
        'jumlah_ibu_melahirkan',
        'jumlah_nifas',
        'jumlah_petugas_kader_pkk',
        'jumlah_petugas_plkb',
        'jumlah_petugas_medis_paramedis',
        'keterangan',
    ];
}