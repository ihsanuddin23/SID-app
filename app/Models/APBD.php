<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class APBD extends Model
{
    use HasFactory;
    protected $table = 'apbd';
    protected $fillable = ['tahun','realisasi_status','gambar'];

}