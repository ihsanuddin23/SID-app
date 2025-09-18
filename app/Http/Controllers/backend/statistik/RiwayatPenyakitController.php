<?php

namespace App\Http\Controllers\backend\statistik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RiwayatPenyakitController extends Controller
{
    public function index()
    {
        // Status kependudukan yang akan dihitung
        $statusValid = ['TETAP', 'PENDATANG', 'BELUM MENGISI'];

        // Menghitung jumlah total warga dengan status kependudukan yang valid
        $totalWarga = DB::table('warga')
            ->whereIn('kependudukan', $statusValid)
            ->count();

        // Daftar riwayat penyakit yang harus ditampilkan
        $riwayatPenyakitList = [
            'JANTUNG',
            'LEVER',
            'PARU-PARU',
            'KANKER',
            'STROKE',
            'DIABETES MELITUS',
            'GINJAL',
            'MALARIA',
            'LEPRA/KUSTA',
            'HIV/AIDS',
            'GILA/STRESS',
            'TBC',
            'ASTHMA',
            'TIDAK ADA/TIDAK SAKIT',
            'BELUM MENGISI'
        ];

        // Mengambil data riwayat penyakit dari database
        $riwayatPenyakitCounts = DB::table('warga')
            ->select(
                'riwayat_penyakit',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN jenis_kelamin = "LAKI-LAKI" THEN 1 ELSE 0 END) as laki'),
                DB::raw('SUM(CASE WHEN jenis_kelamin = "PEREMPUAN" THEN 1 ELSE 0 END) as perempuan')
            )
            ->whereIn('kependudukan', $statusValid)
            ->whereIn('riwayat_penyakit', $riwayatPenyakitList)
            ->groupBy('riwayat_penyakit')
            ->get()
            ->keyBy('riwayat_penyakit');

        // Menambahkan semua riwayat penyakit agar tidak ada yang terlewat
        $penyakitFinal = collect($riwayatPenyakitList)->map(function ($penyakit) use ($riwayatPenyakitCounts, $totalWarga) {
            $data = $riwayatPenyakitCounts->get($penyakit, (object)[
                'riwayat_penyakit' => $penyakit,
                'total' => 0,
                'laki' => 0,
                'perempuan' => 0,
            ]);

            return (object) [
                'riwayat_penyakit' => $penyakit,
                'total' => $data->total,
                'laki' => $data->laki,
                'perempuan' => $data->perempuan,
                'persen_total' => $totalWarga > 0 ? round(($data->total / $totalWarga) * 100, 2) : 0,
                'persen_laki' => $data->total > 0 ? round(($data->laki / $data->total) * 100, 2) : 0,
                'persen_perempuan' => $data->total > 0 ? round(($data->perempuan / $data->total) * 100, 2) : 0,
            ];
        });

        return view('backend.statistik.riwayatpenyakit.index', compact('penyakitFinal', 'totalWarga'));
    }

}
