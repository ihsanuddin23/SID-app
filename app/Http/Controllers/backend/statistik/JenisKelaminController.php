<?php

namespace App\Http\Controllers\backend\statistik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JenisKelaminController extends Controller
{
    public function index()
    {
        // Status kependudukan yang akan dihitung
        $statusValid = ['TETAP', 'PENDATANG', 'BELUM MENGISI'];

        // Menghitung jumlah total warga dengan status kependudukan yang valid
        $totalWarga = DB::table('warga')
            ->whereIn('kependudukan', $statusValid)
            ->count();

        // Daftar jenis kelamin yang harus ditampilkan
        $jenisKelaminList = ['LAKI-LAKI', 'PEREMPUAN'];

        // Mengambil data jenis kelamin dari database
        $genderCounts = DB::table('warga')
            ->select(
                'jenis_kelamin',
                DB::raw('COUNT(*) as total')
            )
            ->whereIn('kependudukan', $statusValid)
            ->whereIn('jenis_kelamin', $jenisKelaminList)
            ->groupBy('jenis_kelamin')
            ->get()
            ->keyBy('jenis_kelamin');

        // Menyiapkan data final dengan memastikan semua jenis kelamin ada
        $genderFinal = collect($jenisKelaminList)->map(function ($jenisKelamin) use ($genderCounts, $totalWarga) {
            $data = $genderCounts->get($jenisKelamin, (object)[
                'jenis_kelamin' => $jenisKelamin,
                'total' => 0,
            ]);

            return (object) [
                'jenis_kelamin' => $jenisKelamin,
                'total' => $data->total,
                'persen_total' => $totalWarga > 0 ? round(($data->total / $totalWarga) * 100, 2) : 0,
            ];
        });

        // Hitung total laki-laki dan perempuan
        $totalLaki = $genderFinal->where('jenis_kelamin', 'LAKI-LAKI')->sum('total');
        $totalPerempuan = $genderFinal->where('jenis_kelamin', 'PEREMPUAN')->sum('total');

        return view('backend.statistik.jenis_kelamin.index', compact('genderFinal', 'totalWarga', 'totalLaki', 'totalPerempuan'));
    }
}