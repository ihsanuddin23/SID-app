<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;
    protected $table = 'laporan';
    protected $fillable = ['nama', 'nik', 'jenis_laporan', 'judul_laporan', 'isi_laporan', 'foto1', 'foto2', 'foto3'];
}