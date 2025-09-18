<?php

namespace App\Http\Controllers\backend\statistik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RiwayatCacatController extends Controller
{
    public function index()
    {
        // Status kependudukan yang akan dihitung
        $statusValid = ['TETAP', 'PENDATANG', 'BELUM MENGISI'];

        // Menghitung jumlah total warga dengan status kependudukan yang valid
        $totalWarga = DB::table('warga')
            ->whereIn('kependudukan', $statusValid)
            ->count();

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

        // Mengambil data riwayat cacat dari database dengan filter status kependudukan
        $cacatCounts = DB::table('warga')
            ->select(
                'riwayat_cacat',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN jenis_kelamin = "LAKI-LAKI" THEN 1 ELSE 0 END) as laki'),
                DB::raw('SUM(CASE WHEN jenis_kelamin = "PEREMPUAN" THEN 1 ELSE 0 END) as perempuan')
            )
            ->whereIn('kependudukan', $statusValid)
            ->whereIn('riwayat_cacat', $riwayatCacatList)
            ->groupBy('riwayat_cacat')
            ->get()
            ->keyBy('riwayat_cacat');

        // Menambahkan semua riwayat cacat agar tidak ada yang terlewat
        $cacatFinal = collect($riwayatCacatList)->map(function ($riwayat) use ($cacatCounts, $totalWarga) {
            $data = $cacatCounts->get($riwayat, (object)[
                'riwayat_cacat' => $riwayat,
                'total' => 0,
                'laki' => 0,
                'perempuan' => 0,
            ]);

            return (object) [
                'riwayat_cacat' => $riwayat,
                'total' => $data->total,
                'laki' => $data->laki,
                'perempuan' => $data->perempuan,
                'persen_total' => $totalWarga > 0 ? round(($data->total / $totalWarga) * 100, 2) : 0,
                'persen_laki' => $data->total > 0 ? round(($data->laki / $data->total) * 100, 2) : 0,
                'persen_perempuan' => $data->total > 0 ? round(($data->perempuan / $data->total) * 100, 2) : 0,
            ];
        });

        return view('backend.statistik.riwayatcacat.index', compact('cacatFinal','totalWarga'));
    }

}