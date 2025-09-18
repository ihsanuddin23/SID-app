<?php

namespace App\Http\Controllers\backend\statistik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GolDarahController extends Controller
{
    public function index()
    {
        // Status kependudukan yang akan dihitung
        $statusValid = ['TETAP', 'PENDATANG', 'BELUM MENGISI'];

        // Menghitung jumlah total warga dengan status kependudukan yang valid
        $totalWarga = DB::table('warga')
            ->whereIn('kependudukan', $statusValid)
            ->count();

        // Daftar golongan darah yang harus ditampilkan
        $golDarahList = [
            'A', 'B', 'AB', 'O', 'A+', 'A-', 'B+', 'B-',
            'AB+', 'AB-', 'O+', 'O-', 'TIDAK TAHU', 'BELUM MENGISI'
        ];

        // Mengambil data golongan darah dari database
        $golDarahCounts = DB::table('warga')
            ->select(
                'gol_darah',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN jenis_kelamin = "LAKI-LAKI" THEN 1 ELSE 0 END) as laki'),
                DB::raw('SUM(CASE WHEN jenis_kelamin = "PEREMPUAN" THEN 1 ELSE 0 END) as perempuan')
            )
            ->whereIn('kependudukan', $statusValid)
            ->whereIn('gol_darah', $golDarahList)
            ->groupBy('gol_darah')
            ->get()
            ->keyBy('gol_darah');

        // Menambahkan semua golongan darah agar tidak ada yang terlewat
        $golDarahFinal = collect($golDarahList)->map(function ($golDarah) use ($golDarahCounts, $totalWarga) {
            $data = $golDarahCounts->get($golDarah, (object)[
                'gol_darah' => $golDarah,
                'total' => 0,
                'laki' => 0,
                'perempuan' => 0,
            ]);

            return (object) [
                'gol_darah' => $golDarah,
                'total' => $data->total,
                'laki' => $data->laki,
                'perempuan' => $data->perempuan,
                'persen_total' => $totalWarga > 0 ? round(($data->total / $totalWarga) * 100, 2) : 0,
                'persen_laki' => $data->total > 0 ? round(($data->laki / $data->total) * 100, 2) : 0,
                'persen_perempuan' => $data->total > 0 ? round(($data->perempuan / $data->total) * 100, 2) : 0,
            ];
        });

        return view('backend.statistik.gol_darah.index', compact('golDarahFinal', 'totalWarga'));
    }


}