<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KependudukanController extends Controller
{
    public function index()
{
    // Daftar kategori kependudukan yang harus ditampilkan
    $kependudukanList = ['TETAP', 'TIDAK AKTIF', 'PENDATANG', 'BELUM MENGISI'];

    // Ambil data jumlah warga berdasarkan kependudukan dan jenis kelamin
    $dataWarga = DB::table('warga')
        ->select('kependudukan', 'jenis_kelamin', DB::raw('COUNT(*) as jumlah'))
        ->whereIn('kependudukan', $kependudukanList)
        ->groupBy('kependudukan', 'jenis_kelamin')
        ->get();

    // Inisialisasi data default dengan jumlah 0
    $kependudukanCounts = collect($kependudukanList)->map(function ($kategori) use ($dataWarga) {
        $lakiLaki = $dataWarga->where('kependudukan', $kategori)->where('jenis_kelamin', 'LAKI-LAKI')->sum('jumlah');
        $perempuan = $dataWarga->where('kependudukan', $kategori)->where('jenis_kelamin', 'PEREMPUAN')->sum('jumlah');
        $total = $lakiLaki + $perempuan;

        return (object)[
            'kependudukan' => $kategori,
            'laki_laki' => $lakiLaki,
            'perempuan' => $perempuan,
            'total' => $total,
            'persentase' => 0, // Akan dihitung setelah total warga diketahui
            'persentase_laki' => 0,
            'persentase_perempuan' => 0
        ];
    });

    // Hitung total warga
    $totalWarga = $kependudukanCounts->sum('total');

    // Hitung persentase berdasarkan total warga
    $kependudukanCounts = $kependudukanCounts->map(function ($item) use ($totalWarga) {
        if ($totalWarga > 0) {
            $item->persentase = round(($item->total / $totalWarga) * 100, 2);
            $item->persentase_laki = round(($item->laki_laki / $totalWarga) * 100, 2);
            $item->persentase_perempuan = round(($item->perempuan / $totalWarga) * 100, 2);
        }
        return $item;
    });

    return view('frontend.kependudukan.index', compact('kependudukanCounts', 'totalWarga'));
}

}
