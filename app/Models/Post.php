<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
class Post extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'posts';
    protected $fillable = [
        'judul',
        'kategori',
        'gambar',
        'gambar1',
        'gambar2',
        'gambar3',
        'slug',
        'kontak_pengelola',
        'produk_usaha',
        'pengelola_usaha',
        'konten',
        'status',
        'enable_comment',
        'user_id',
        'kategori_id',
    ];
    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

}