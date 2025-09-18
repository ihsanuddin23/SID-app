<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaranaUsaha extends Model
{
    use HasFactory;
    protected $table = 'sarana_usaha';

    protected $fillable = [
        'jenis',
        'nama',
        'jumlah',
    ];
}