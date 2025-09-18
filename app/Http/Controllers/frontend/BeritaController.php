<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Kategori;
class BeritaController extends Controller
{
    public function index()
    {
        $allPosts = Post::latest()->paginate(3); // Menampilkan 10 berita per halaman
        $categories = Kategori::all();
        $populer = Post::orderBy('views', 'desc')->take(5)->get();

        return view('frontend.berita.index', compact('allPosts', 'categories', 'populer'));
    }
    public function kategori($slug)
    {
        $kategori = Kategori::where('slug', $slug)->firstOrFail();
        $posts = Post::where('kategori_id', $kategori->id)->latest()->paginate(5);

        return view('frontend.berita.kategori', compact('kategori', 'posts'));
    }



}