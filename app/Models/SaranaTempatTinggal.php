<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaranaTempatTinggal extends Model
{
    use HasFactory;
    protected $table = 'sarana_tempat_tinggal';

    protected $fillable = [
        'sarana_tempat_tinggal',
        'kondisi',
        'jumlah',
        'keterangan',
    ];
}
