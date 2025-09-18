<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Map;
use App\Models\Dusun;
use App\Models\IdentitasRw;
use App\Models\IdentitasRt;

class MapController extends Controller
{
    public function index()
    {
        $map = Map::with(['dusun', 'identitasRw', 'identitasRt'])->paginate(10);
        return view('backend.map.index', compact('map'));
    }
    public function create()
    {
        $dusun = Dusun::all();
        $identitasrw = IdentitasRw::all();
        $identitasrt = IdentitasRt::all();
        return view('backend.map.create', compact('dusun', 'identitasrw', 'identitasrt'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'lat_long' => 'nullable',
            'dusun_id' => 'required|exists:dusun,id',
            'identitas_rt_id' => 'required|exists:identitas_rt,id',
            'identitas_rw_id' => 'required|exists:identitas_rw,id',
        ], [
            'lat_long.nullable' => 'Lokasi boleh kosong.',
        ]);
        // Simpan data ke database
        Map::create($request->all());

        // Redirect setelah sukses
        return redirect()->route('backend.peta.index')
        ->with('success', 'Map berhasil ditambahkan.');
    }

}