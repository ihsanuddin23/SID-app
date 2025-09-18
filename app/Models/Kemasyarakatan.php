<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kemasyarakatan extends Model
{
    use HasFactory;
    protected $table = 'kemasyarakatan';

    protected $fillable = [
        'kemasyarakatan',
        'jumlah',
        'keterangan',
    ];
}