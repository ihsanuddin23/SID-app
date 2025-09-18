<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Map;
use Illuminate\Support\Facades\DB;
use App\Models\Warga;

class MapController extends Controller
{
    public function index()
    {
        // Eager load relasi: RT, RW, dan Dusun
        $maps = Map::with(['identitasRt', 'identitasRw', 'dusun'])->get();

        // Query untuk total KK (nomor_kk unik) per RT dari tabel wargas
        $totalKKPerRt = DB::table('warga')
            ->select('identitas_rt_id', DB::raw('COUNT(DISTINCT nomor_kk) as total'))
            ->groupBy('identitas_rt_id')
            ->pluck('total', 'identitas_rt_id');

        // Query untuk total warga per RT dari tabel wargas
        $totalWargaPerRt = DB::table('warga')
            ->select('identitas_rt_id', DB::raw('COUNT(*) as total'))
            ->groupBy('identitas_rt_id')
            ->pluck('total', 'identitas_rt_id');

        $allLatLong = [];
        foreach ($maps as $map) {
            $decoded = json_decode($map->lat_long);
            if ($decoded) {
                // Ambil id RT dari relasi identitasRt (pastikan field id ada)
                $rtId = $map->identitasRt ? $map->identitasRt->id : null;
                $totalKK = ($rtId && isset($totalKKPerRt[$rtId])) ? $totalKKPerRt[$rtId] : 0;
                $totalWarga = ($rtId && isset($totalWargaPerRt[$rtId])) ? $totalWargaPerRt[$rtId] : 0;

                $allLatLong[] = [
                    'coordinates'   => $decoded,
                    // Ambil data RT, RW, dan Dusun
                    'nomor_rt'      => $map->identitasRt ? $map->identitasRt->nomor_rt : '',
                    'nama_ketua_rt' => $map->identitasRt ? $map->identitasRt->nama_ketua_rt : '',
                    'nomor_rw'      => $map->identitasRw ? $map->identitasRw->nomor_rw : '',
                    'no_dusun'      => $map->dusun ? $map->dusun->no_dusun : '',
                    // Tambahkan total KK dan total warga per RT
                    'total'         => $totalKK,
                    'total_warga'   => $totalWarga,
                ];
            }
        }

        return view('frontend.map.index', compact('allLatLong'));
    }
}