<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\IdentitasRt;

class IdentitasRtController extends Controller
{

    public function index(){
        $identitasrt = IdentitasRt::with(['identitasRw','warga', 'dusun'])
        ->withCount(['wargaAktif as jumlah_warga'])
        ->paginate(5);

        // return view("frontend.identitasrt.index", compact("recentposts", "featuredposts", "categories", "identitasrt"));
        return view("frontend.identitasrt.index", compact("identitasrt"));
    }
}
