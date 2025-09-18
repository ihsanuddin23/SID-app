<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dusun;
use Illuminate\Support\Facades\DB;

class WilayahController extends Controller
{
    public function index()
    {
        $wilayah = Dusun::with(['identitasRw', 'identitasRt'])
            ->select('dusun.*', DB::raw("(
                SELECT COUNT(DISTINCT nomor_kk)
                FROM warga
                WHERE dusun_id = dusun.id
                AND kependudukan IN ('TETAP', 'PENDATANG', 'BELUM MENGISI')
            ) as jumlah_kk"))
            ->withCount([
                'wargaAktif as jumlah_jiwa',
                'wargaAktif as jumlah_laki' => function ($query) {
                    $query->where('jenis_kelamin', 'Laki-laki');
                },
                'wargaAktif as jumlah_perempuan' => function ($query) {
                    $query->where('jenis_kelamin', 'Perempuan');
                }
            ])
            ->get();

        return view("frontend.wilayah.index", compact("wilayah"));
    }
}