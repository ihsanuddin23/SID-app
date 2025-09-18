<?php

namespace App\Http\Controllers\backend\statistik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerkawinanController extends Controller
{
    public function index()
    {
        // Status kependudukan yang akan dihitung
        $statusValid = ['TETAP', 'PENDATANG', 'BELUM MENGISI'];

        // Menghitung jumlah total warga dengan status kependudukan yang valid
        $totalWarga = DB::table('warga')
            ->whereIn('kependudukan', $statusValid)
            ->count();

        // Daftar status perkawinan yang harus ditampilkan
        $statusList = ['BELUM KAWIN', 'KAWIN', 'CERAI HIDUP', 'CERAI MATI', 'BELUM MENGISI'];

        // Mengambil data status perkawinan dari database
        $statusCounts = DB::table('warga')
            ->select(
                'status',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN jenis_kelamin = "LAKI-LAKI" THEN 1 ELSE 0 END) as laki'),
                DB::raw('SUM(CASE WHEN jenis_kelamin = "PEREMPUAN" THEN 1 ELSE 0 END) as perempuan')
            )
            ->whereIn('kependudukan', $statusValid)
            ->whereIn('status', $statusList)
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        // Menambahkan semua status perkawinan agar tidak ada yang terlewat
        $statusFinal = collect($statusList)->map(function ($status) use ($statusCounts, $totalWarga) {
            $data = $statusCounts->get($status, (object)[
                'status' => $status,
                'total' => 0,
                'laki' => 0,
                'perempuan' => 0,
            ]);

            return (object) [
                'status' => $status,
                'total' => $data->total,
                'laki' => $data->laki,
                'perempuan' => $data->perempuan,
                'persen_total' => $totalWarga > 0 ? round(($data->total / $totalWarga) * 100, 2) : 0,
                'persen_laki' => $data->total > 0 ? round(($data->laki / $data->total) * 100, 2) : 0,
                'persen_perempuan' => $data->total > 0 ? round(($data->perempuan / $data->total) * 100, 2) : 0,
            ];
        });
        return view('backend.statistik.perkawinan.index', compact('statusFinal', 'totalWarga'));
    }

}
