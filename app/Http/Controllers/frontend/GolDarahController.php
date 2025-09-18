<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GolDarahController extends Controller
{
        public function index()
    {
        // Daftar golongan darah yang harus ditampilkan
        $golDarahList = [
            'A', 'B', 'AB', 'O', 'A+', 'A-', 'B+', 'B-',
            'AB+', 'AB-', 'O+', 'O-', 'TIDAK TAHU', 'BELUM MENGISI'
        ];

        // Ambil data jumlah warga berdasarkan golongan darah dan jenis kelamin
        $dataWarga = DB::table('warga')
            ->select('gol_darah', 'jenis_kelamin', DB::raw('COUNT(*) as jumlah'))
            ->whereIn('gol_darah', $golDarahList)
            ->groupBy('gol_darah', 'jenis_kelamin')
            ->whereIn('kependudukan', ['TETAP', 'PENDATANG', 'BELUM MENGISI'])
            ->get();

        // Inisialisasi data default dengan jumlah 0
        $golDarahCounts = collect($golDarahList)->map(function ($gol) use ($dataWarga) {
            $lakiLaki = $dataWarga->where('gol_darah', $gol)->where('jenis_kelamin', 'LAKI-LAKI')->sum('jumlah');
            $perempuan = $dataWarga->where('gol_darah', $gol)->where('jenis_kelamin', 'PEREMPUAN')->sum('jumlah');
            $total = $lakiLaki + $perempuan;

            return (object)[
                'gol_darah' => $gol,
                'laki_laki' => $lakiLaki,
                'perempuan' => $perempuan,
                'total' => $total,
                'persentase' => 0, // Akan dihitung setelah total warga diketahui
                'persentase_laki' => 0,
                'persentase_perempuan' => 0
            ];
        });

        // Hitung total warga
        $totalWarga = $golDarahCounts->sum('total');

        // Hitung persentase berdasarkan total warga
        $golDarahCounts = $golDarahCounts->map(function ($item) use ($totalWarga) {
            if ($totalWarga > 0) {
                $item->persentase = round(($item->total / $totalWarga) * 100, 2);
                $item->persentase_laki = round(($item->laki_laki / $totalWarga) * 100, 2);
                $item->persentase_perempuan = round(($item->perempuan / $totalWarga) * 100, 2);
            }
            return $item;
        });

        return view('frontend.gol_darah.index', compact('golDarahCounts', 'totalWarga'));
    }

}
