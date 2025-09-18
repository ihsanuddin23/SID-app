<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SaranaPrasarana;
use App\Models\SaranaTempatTinggal;
use App\Models\FasilitasUmum;
use App\Models\Kemasyarakatan;
use App\Models\Usaha;
use App\Models\SaranaPendidikan;
use App\Models\SaranaUsaha;


class DemografiController extends Controller
{
    public function index(){
    $saranaPrasarana = SaranaPrasarana::all();
    $tempatTinggal = SaranaTempatTinggal::all();
    $fasilitasumum = FasilitasUmum::all();
    $kemasyarakatan = Kemasyarakatan::all();
    $usaha = Usaha::all();
    $pendidikan = SaranaPendidikan::all();
    $saranausaha = SaranaUsaha::all();

    return view('frontend.demografi.index', compact('saranaPrasarana','tempatTinggal','fasilitasumum','kemasyarakatan','usaha','pendidikan','saranausaha'));
    }
}