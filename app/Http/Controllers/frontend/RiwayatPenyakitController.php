<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RiwayatPenyakitController extends Controller
{
    public function index()
    {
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

        // Ambil data jumlah warga berdasarkan riwayat penyakit dan jenis kelamin
        $dataWarga = DB::table('warga')
            ->select('riwayat_penyakit', 'jenis_kelamin', DB::raw('COUNT(*) as jumlah'))
            ->whereIn('riwayat_penyakit', $riwayatPenyakitList)
            ->groupBy('riwayat_penyakit', 'jenis_kelamin')
            ->whereIn('kependudukan', ['TETAP', 'PENDATANG', 'BELUM MENGISI'])
            ->get();

        // Inisialisasi data default dengan jumlah 0 untuk tiap riwayat penyakit
        $riwayatPenyakitCounts = collect($riwayatPenyakitList)->map(function ($penyakit) use ($dataWarga) {
            $lakiLaki = $dataWarga->where('riwayat_penyakit', $penyakit)
                ->where('jenis_kelamin', 'LAKI-LAKI')->sum('jumlah');
            $perempuan = $dataWarga->where('riwayat_penyakit', $penyakit)
                ->where('jenis_kelamin', 'PEREMPUAN')->sum('jumlah');
            $total = $lakiLaki + $perempuan;

            return (object)[
                'riwayat_penyakit'     => $penyakit,
                'laki_laki'            => $lakiLaki,
                'perempuan'            => $perempuan,
                'total'                => $total,
                'persentase'           => 0, // Akan dihitung setelah total warga diketahui
                'persentase_laki'      => 0,
                'persentase_perempuan' => 0
            ];
        });

        // Hitung total warga
        $totalWarga = $riwayatPenyakitCounts->sum('total');

        // Hitung persentase berdasarkan total warga
        $riwayatPenyakitCounts = $riwayatPenyakitCounts->map(function ($item) use ($totalWarga) {
            if ($totalWarga > 0) {
                $item->persentase = round(($item->total / $totalWarga) * 100, 2);
                $item->persentase_laki = round(($item->laki_laki / $totalWarga) * 100, 2);
                $item->persentase_perempuan = round(($item->perempuan / $totalWarga) * 100, 2);
            }
            return $item;
        });

        return view('frontend.riwayatpenyakit.index', compact('riwayatPenyakitCounts', 'totalWarga'));
    }

}
