<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosyanduHasil extends Model
{
    use HasFactory;

    // Define the table name (optional, if not following convention)
    protected $table = 'posyandu_hasil';

    // Define the fillable attributes
    protected $fillable = [
        'nomor',
        'bulan',
        'jumlah',
        'periksa_diri',
        'dapat_fe',
        'ibu_menyusui',
        'kondom',
        'pil',
        'suntik',
        'semua_balita',
        'punya_kms',
        'yang_ditimbang',
        'yang_naik',
        'yang_bgm',
        'vit_a',
        'kms_keluar',
        'fe_1',
        'fe_2',
        'pmt',
        'bcg',
        'dpt_i',
        'dpt_ii',
        'dpt_iii',
        'polio_i',
        'polio_ii',
        'polio_iii',
        'polio_iv',
        'campak',
        'hepatitis_i',
        'hepatitis_ii',
        'hepatitis_iii',
        'tt_i',
        'tt_ii',
        'jumlah_balita_1',
        'diare_dapat_oralit',
        'jumlah_balita_2',
    ];
}