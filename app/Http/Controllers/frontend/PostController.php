<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Kategori;
use Illuminate\Support\Str;


class PostController extends Controller
{
    public function index($slug)
    {
        // Ambil detail postingan berdasarkan slug dengan kondisi status harus true, termasuk komentar yang terkait
        $post = Post::with('comments')->where('slug', $slug)->where('status', true)->firstOrFail();

        // Tambahkan views setiap kali postingan dibuka
        $post->increment('views');

        // Ambil 5 postingan populer berdasarkan jumlah views
        $populer = Post::orderBy('views', 'desc')->take(5)->get();

        // Cek apakah kategori_id = 2 atau kategori bernama "pariwisata"
        $showInfoCard = ($post->kategori && strtolower($post->kategori->title) == 'pariwisata');

        // Ambil jumlah komentar berdasarkan post_id
        $jumlahKomentar = Comment::where('post_id', $post->id)->count();
        $categories = Kategori::all();

        // Tampilkan view untuk detail postingan
        return view('frontend.post.index', compact('post', 'populer', 'showInfoCard', 'jumlahKomentar','categories'));
    }
}