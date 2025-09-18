<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemerintah;
use App\Models\Kategori;
use App\Models\Post;

class PemerintahController extends Controller
{

    public function index(){
        $pemerintah = Pemerintah::all();
        $categories = Kategori::all();
        $populer = Post::where('status', true)->orderBy('views', 'desc')->take(5)->get();
        return view('frontend.pemerintah.index', compact('pemerintah', 'categories','populer'));
    }
}