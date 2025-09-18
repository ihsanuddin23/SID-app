<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PendidikanController extends Controller
{
    public function index()
{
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

    // Ambil data jumlah warga berdasarkan pendidikan dan jenis kelamin
    $dataWarga = DB::table('warga')
        ->select('pendidikan', 'jenis_kelamin', DB::raw('COUNT(*) as jumlah'))
        ->whereIn('pendidikan', $pendidikanList)
        ->groupBy('pendidikan', 'jenis_kelamin')
        ->whereIn('kependudukan', ['TETAP', 'PENDATANG', 'BELUM MENGISI'])
        ->get();

    // Inisialisasi data default dengan jumlah 0
    $pendidikanCounts = collect($pendidikanList)->map(function ($pendidikan) use ($dataWarga) {
        $lakiLaki = $dataWarga->where('pendidikan', $pendidikan)
            ->where('jenis_kelamin', 'LAKI-LAKI')->sum('jumlah');
        $perempuan = $dataWarga->where('pendidikan', $pendidikan)
            ->where('jenis_kelamin', 'PEREMPUAN')->sum('jumlah');
        $total = $lakiLaki + $perempuan;

        return (object)[
            'pendidikan' => $pendidikan,
            'laki_laki' => $lakiLaki,
            'perempuan' => $perempuan,
            'total' => $total,
            'persentase' => 0, // Akan dihitung setelah total warga diketahui
            'persentase_laki' => 0,
            'persentase_perempuan' => 0
        ];
    });

    // Hitung total warga
    $totalWarga = $pendidikanCounts->sum('total');

    // Hitung persentase berdasarkan total warga
    $pendidikanCounts = $pendidikanCounts->map(function ($item) use ($totalWarga) {
        if ($totalWarga > 0) {
            $item->persentase = round(($item->total / $totalWarga) * 100, 2);
            $item->persentase_laki = round(($item->laki_laki / $totalWarga) * 100, 2);
            $item->persentase_perempuan = round(($item->perempuan / $totalWarga) * 100, 2);
        }
        return $item;
    });

    return view('frontend.pendidikan.index', compact('pendidikanCounts', 'totalWarga'));
}

}
