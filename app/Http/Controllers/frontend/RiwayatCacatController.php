<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RiwayatCacatController extends Controller
{
    public function index()
{
    // Daftar riwayat cacat yang harus ditampilkan
    $riwayatCacatList = [
        'CACAT FISIK',
        'CACAT NETRA/BUTA',
        'CACAT RUNGU/WICARA',
        'CACAT MENTAL/JIWA',
        'CACAT FISIK DAN MENTAL',
        'CACAT LAINNYA',
        'TIDAK CACAT',
        'BELUM MENGISI'
    ];

    // Ambil data jumlah warga berdasarkan riwayat cacat dan jenis kelamin
    $dataWarga = DB::table('warga')
        ->select('riwayat_cacat', 'jenis_kelamin', DB::raw('COUNT(*) as jumlah'))
        ->whereIn('riwayat_cacat', $riwayatCacatList)
        ->groupBy('riwayat_cacat', 'jenis_kelamin')
        ->whereIn('kependudukan', ['TETAP', 'PENDATANG', 'BELUM MENGISI'])
        ->get();

    // Inisialisasi data default dengan jumlah 0
    $cacatCounts = collect($riwayatCacatList)->map(function ($cacat) use ($dataWarga) {
        $lakiLaki = $dataWarga->where('riwayat_cacat', $cacat)
            ->where('jenis_kelamin', 'LAKI-LAKI')->sum('jumlah');
        $perempuan = $dataWarga->where('riwayat_cacat', $cacat)
            ->where('jenis_kelamin', 'PEREMPUAN')->sum('jumlah');
        $total = $lakiLaki + $perempuan;

        return (object)[
            'riwayat_cacat' => $cacat,
            'laki_laki' => $lakiLaki,
            'perempuan' => $perempuan,
            'total' => $total,
            'persentase' => 0, // Akan dihitung setelah total warga diketahui
            'persentase_laki' => 0,
            'persentase_perempuan' => 0
        ];
    });

    // Hitung total warga
    $totalWarga = $cacatCounts->sum('total');

    // Hitung persentase berdasarkan total warga
    $cacatCounts = $cacatCounts->map(function ($item) use ($totalWarga) {
        if ($totalWarga > 0) {
            $item->persentase = round(($item->total / $totalWarga) * 100, 2);
            $item->persentase_laki = round(($item->laki_laki / $totalWarga) * 100, 2);
            $item->persentase_perempuan = round(($item->perempuan / $totalWarga) * 100, 2);
        }
        return $item;
    });

    return view('frontend.riwayatcacat.index', compact('cacatCounts', 'totalWarga'));
}

}
