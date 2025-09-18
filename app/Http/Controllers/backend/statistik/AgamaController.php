<?php

namespace App\Http\Controllers\backend\statistik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AgamaController extends Controller
{
    public function index()
    {
        // Daftar semua agama yang akan ditampilkan
        $daftarAgama = ['Islam', 'Kristen Protestan', 'Kristen Katolik', 'Hindu', 'Buddha', 'Konghucu'];

        // Status kependudukan yang akan dihitung
        $statusValid = ['TETAP', 'PENDATANG', 'BELUM MENGISI'];

        // Menghitung jumlah total warga dengan status kependudukan yang valid
        $totalWarga = DB::table('warga')
            ->whereIn('kependudukan', $statusValid)
            ->count();

        // Menghitung jumlah berdasarkan agama, laki-laki, dan perempuan
        $agamaCounts = collect($daftarAgama)->map(function ($agama) use ($statusValid, $totalWarga) {
            $data = DB::table('warga')
                ->select(
                    DB::raw("'" . $agama . "' as agama"),
                    DB::raw('COUNT(*) as total'),
                    DB::raw('SUM(CASE WHEN jenis_kelamin = "LAKI-LAKI" THEN 1 ELSE 0 END) as laki'),
                    DB::raw('SUM(CASE WHEN jenis_kelamin = "PEREMPUAN" THEN 1 ELSE 0 END) as perempuan')
                )
                ->whereIn('kependudukan', $statusValid)
                ->where('agama', $agama)
                ->groupBy('agama')
                ->first();

            $total = $data->total ?? 0;
            $laki = $data->laki ?? 0;
            $perempuan = $data->perempuan ?? 0;

            return (object) [
                'agama' => $agama,
                'total' => $total,
                'laki' => $laki,
                'perempuan' => $perempuan,
                'persen_total' => ($totalWarga > 0) ? round(($total / $totalWarga) * 100, 2) : 0,
                'persen_laki' => ($total > 0) ? round(($laki / $total) * 100, 2) : 0,
                'persen_perempuan' => ($total > 0) ? round(($perempuan / $total) * 100, 2) : 0,
            ];
        });

        return view('backend.statistik.agama.index', compact('agamaCounts', 'totalWarga'));
    }

}