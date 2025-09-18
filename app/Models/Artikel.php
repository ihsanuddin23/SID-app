<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    use HasFactory;
    protected $table = 'artikel';
    protected $fillable = [
        'judul',
        'kategori_id',
        'konten',
        'gambar',
        'gambar1',
        'gambar2',
        'gambar3',
        'produk_usaha',
        'pengelola_usaha',
        'kontak_pengelola',
    ];
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id'); // Sesuaikan dengan foreign key yang ada
    }
}
