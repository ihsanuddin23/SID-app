<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaranaPendidikan extends Model
{
    use HasFactory;
    protected $table = 'sarana_pendidikan';

    protected $fillable = [
        'jenis',
        'nama',
        'jumlah',
    ];
}