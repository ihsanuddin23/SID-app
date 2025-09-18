<?php

namespace App\Http\Controllers\backend\statistik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PendidikanController extends Controller
{
    public function index()
    {
        // Status kependudukan yang akan dihitung
        $statusValid = ['TETAP', 'PENDATANG', 'BELUM MENGISI'];

        // Menghitung jumlah total warga dengan status kependudukan yang valid
        $totalWarga = DB::table('warga')
            ->whereIn('kependudukan', $statusValid)
            ->count();

        // Daftar pendidikan yang harus ditampilkan
        $pendidikanList = [
            'TIDAK / BELUM SEKOLAH',
            'BELUM TAMAT SD/SEDERAJAT',
            'TAMAT SD / SEDERAJAT',
            'SLTP/SEDERAJAT',
            'SLTA / SEDERAJAT',
            'DIPLOMA I / II',
            'AKADEMI/ DIPLOMA III/S. MUDA',
            'DIPLOMA IV/ STRATA I',
            'STRATA II',
            'STRATA III',
            'BELUM MENGISI'
        ];

        // Mengambil data pendidikan dari database
        $pendidikanCounts = DB::table('warga')
            ->select(
                'pendidikan',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN jenis_kelamin = "LAKI-LAKI" THEN 1 ELSE 0 END) as laki'),
                DB::raw('SUM(CASE WHEN jenis_kelamin = "PEREMPUAN" THEN 1 ELSE 0 END) as perempuan')
            )
            ->whereIn('kependudukan', $statusValid)
            ->whereIn('pendidikan', $pendidikanList)
            ->groupBy('pendidikan')
            ->get()
            ->keyBy('pendidikan');

        // Menambahkan semua kategori pendidikan agar tidak ada yang terlewat
        $pendidikanFinal = collect($pendidikanList)->map(function ($pendidikan) use ($pendidikanCounts, $totalWarga) {
            $data = $pendidikanCounts->get($pendidikan, (object)[
                'pendidikan' => $pendidikan,
                'total' => 0,
                'laki' => 0,
                'perempuan' => 0,
            ]);

            return (object) [
                'pendidikan' => $pendidikan,
                'total' => $data->total,
                'laki' => $data->laki,
                'perempuan' => $data->perempuan,
                'persen_total' => $totalWarga > 0 ? round(($data->total / $totalWarga) * 100, 2) : 0,
                'persen_laki' => $data->total > 0 ? round(($data->laki / $data->total) * 100, 2) : 0,
                'persen_perempuan' => $data->total > 0 ? round(($data->perempuan / $data->total) * 100, 2) : 0,
            ];
        });

        return view('backend.statistik.pendidikan.index', compact('pendidikanFinal', 'totalWarga'));
    }

}
