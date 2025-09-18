<?php

namespace App\Http\Controllers\backend\statistik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KependudukanController extends Controller
{
    public function index()
    {
        // Menghitung jumlah total warga dengan status kependudukan yang valid
        $totalWarga = DB::table('warga')->count();

        // Daftar kategori kependudukan yang harus ditampilkan
        $kependudukanList = ['TETAP', 'TIDAK AKTIF', 'PENDATANG', 'BELUM MENGISI'];

        // Mengambil data kependudukan dari database
        $kependudukanCounts = DB::table('warga')
            ->select(
                'kependudukan',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN jenis_kelamin = "LAKI-LAKI" THEN 1 ELSE 0 END) as laki'),
                DB::raw('SUM(CASE WHEN jenis_kelamin = "PEREMPUAN" THEN 1 ELSE 0 END) as perempuan')
            )
            ->whereIn('kependudukan', $kependudukanList)
            ->groupBy('kependudukan')
            ->get()
            ->keyBy('kependudukan');

        // Menambahkan semua kategori kependudukan agar tidak ada yang terlewat
        $kependudukanFinal = collect($kependudukanList)->map(function ($kategori) use ($kependudukanCounts, $totalWarga) {
            $data = $kependudukanCounts->get($kategori, (object)[
                'kependudukan' => $kategori,
                'total' => 0,
                'laki' => 0,
                'perempuan' => 0,
            ]);

            return (object) [
                'kependudukan' => $kategori,
                'total' => $data->total,
                'laki' => $data->laki,
                'perempuan' => $data->perempuan,
                'persen_total' => $totalWarga > 0 ? round(($data->total / $totalWarga) * 100, 2) : 0,
                'persen_laki' => $data->total > 0 ? round(($data->laki / $data->total) * 100, 2) : 0,
                'persen_perempuan' => $data->total > 0 ? round(($data->perempuan / $data->total) * 100, 2) : 0,
            ];
        });

        return view('backend.statistik.kependudukan.index', compact('kependudukanFinal', 'totalWarga'));
    }

}
