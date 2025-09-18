<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AgamaController extends Controller
{
    public function index()
    {
        // Daftar agama yang harus ditampilkan
        $agamaList = ['ISLAM', 'KRISTEN', 'KATHOLIK', 'HINDU', 'BUDDHA', 'KONGHUCU','Kepercayaan Terhadap Tuhan YME / Lainnya','BELUM MENGISI'];

        // Ambil data jumlah warga berdasarkan agama dan jenis kelamin
        $dataWarga = DB::table('warga')
            ->select('agama', 'jenis_kelamin', DB::raw('COUNT(*) as jumlah'))
            ->whereIn('agama', $agamaList)
            ->whereIn('kependudukan', ['TETAP', 'PENDATANG', 'BELUM MENGISI'])
            ->groupBy('agama', 'jenis_kelamin')
            ->get();

        // Inisialisasi data default dengan jumlah 0
        $agamaCounts = collect($agamaList)->map(function ($agama) use ($dataWarga) {
            $lakiLaki = $dataWarga->where('agama', $agama)->where('jenis_kelamin', 'LAKI-LAKI')->sum('jumlah');
            $perempuan = $dataWarga->where('agama', $agama)->where('jenis_kelamin', 'PEREMPUAN')->sum('jumlah');
            $total = $lakiLaki + $perempuan;

            return (object)[
                'agama' => $agama,
                'laki_laki' => $lakiLaki,
                'perempuan' => $perempuan,
                'total' => $total,
                'persentase' => 0, // Akan dihitung setelah total warga diketahui
                'persentase_laki' => 0,
                'persentase_perempuan' => 0
            ];
        });

        // Hitung total warga
        $totalWarga = $agamaCounts->sum('total');

        // Hitung persentase berdasarkan total warga
        $agamaCounts = $agamaCounts->map(function ($item) use ($totalWarga) {
            if ($totalWarga > 0) {
                $item->persentase = round(($item->total / $totalWarga) * 100, 2);
                $item->persentase_laki = round(($item->laki_laki / $totalWarga) * 100, 2);
                $item->persentase_perempuan = round(($item->perempuan / $totalWarga) * 100, 2);
            }
            return $item;
        });

        return view('frontend.agama.index', compact('agamaCounts', 'totalWarga'));
    }
}
