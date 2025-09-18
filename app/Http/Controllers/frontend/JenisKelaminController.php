<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JenisKelaminController extends Controller
{
    public function index()
    {
        // Daftar jenis kelamin yang harus ditampilkan
        $jenisKelaminList = ['LAKI-LAKI','PEREMPUAN'];

        // Ambil data jumlah warga berdasarkan jenis kelamin dan jenis kelamin
        $dataWarga = DB::table('warga')
            ->select('jenis_kelamin', 'jenis_kelamin', DB::raw('COUNT(*) as jumlah'))
            ->whereIn('jenis_kelamin', $jenisKelaminList)
            ->groupBy('jenis_kelamin', 'jenis_kelamin')
            ->whereIn('kependudukan', ['TETAP', 'PENDATANG', 'BELUM MENGISI'])
            ->get();

        // Inisialisasi data default dengan jumlah 0
        $genderCounts = collect($jenisKelaminList)->map(function ($gender) use ($dataWarga) {
            $lakiLaki = $dataWarga->where('jenis_kelamin', $gender)->where('jenis_kelamin', 'LAKI-LAKI')->sum('jumlah');
            $perempuan = $dataWarga->where('jenis_kelamin', $gender)->where('jenis_kelamin', 'PEREMPUAN')->sum('jumlah');
            $total = $lakiLaki + $perempuan;

            return (object)[
                'jenis_kelamin' => $gender,
                'laki_laki' => $lakiLaki,
                'perempuan' => $perempuan,
                'total' => $total,
                'persentase' => 0, // Akan dihitung setelah total warga diketahui
                'persentase_laki' => 0,
                'persentase_perempuan' => 0
            ];
        });

        // Hitung total warga
        $totalWarga = $genderCounts->sum('total');

        // Hitung persentase berdasarkan total warga
        $genderCounts = $genderCounts->map(function ($item) use ($totalWarga) {
            if ($totalWarga > 0) {
                $item->persentase = round(($item->total / $totalWarga) * 100, 2);
                $item->persentase_laki = round(($item->laki_laki / $totalWarga) * 100, 2);
                $item->persentase_perempuan = round(($item->perempuan / $totalWarga) * 100, 2);
            }
            return $item;
        });

        return view('frontend.jenis_kelamin.index', compact('genderCounts', 'totalWarga'));
    }
}