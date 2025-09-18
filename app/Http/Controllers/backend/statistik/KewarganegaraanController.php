<?php

namespace App\Http\Controllers\backend\statistik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KewarganegaraanController extends Controller
{
    public function index()
    {
        // Status kependudukan yang akan dihitung
        $statusValid = ['TETAP', 'PENDATANG', 'BELUM MENGISI'];

        // Menghitung jumlah total warga dengan status kependudukan yang valid
        $totalWarga = DB::table('warga')
            ->whereIn('kependudukan', $statusValid)
            ->count();

        // Daftar kewarganegaraan yang akan ditampilkan
        $citizenshipList = ['WNI', 'WNA', 'DUA KEWARGANEGARAAN', 'BELUM MENGISI'];

        // Mengambil data kewarganegaraan dari database
        $citizenshipCounts = DB::table('warga')
            ->select(
                'kewarganegaraan',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN jenis_kelamin = "LAKI-LAKI" THEN 1 ELSE 0 END) as laki'),
                DB::raw('SUM(CASE WHEN jenis_kelamin = "PEREMPUAN" THEN 1 ELSE 0 END) as perempuan')
            )
            ->whereIn('kependudukan', $statusValid)
            ->whereIn('kewarganegaraan', $citizenshipList)
            ->groupBy('kewarganegaraan')
            ->get()
            ->keyBy('kewarganegaraan');

        // Menambahkan semua kewarganegaraan agar tidak ada yang terlewat
        $citizenshipFinal = collect($citizenshipList)->map(function ($citizen) use ($citizenshipCounts, $totalWarga) {
            $data = $citizenshipCounts->get($citizen, (object)[
                'kewarganegaraan' => $citizen,
                'total' => 0,
                'laki' => 0,
                'perempuan' => 0,
            ]);

            return (object) [
                'kewarganegaraan' => $citizen,
                'total' => $data->total,
                'laki' => $data->laki,
                'perempuan' => $data->perempuan,
                'persen_total' => $totalWarga > 0 ? round(($data->total / $totalWarga) * 100, 2) : 0,
                'persen_laki' => $data->total > 0 ? round(($data->laki / $data->total) * 100, 2) : 0,
                'persen_perempuan' => $data->total > 0 ? round(($data->perempuan / $data->total) * 100, 2) : 0,
            ];
        });

        return view('backend.statistik.kewarganegaraan.index', compact('citizenshipFinal','totalWarga'));
    }

}
