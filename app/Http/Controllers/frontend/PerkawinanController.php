<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerkawinanController extends Controller
{
    public function index()
    {
        // Daftar status perkawinan yang harus ditampilkan
        $statusList = ['BELUM KAWIN', 'KAWIN', 'CERAI HIDUP', 'CERAI MATI', 'BELUM MENGISI'];

        // Ambil jumlah warga berdasarkan status perkawinan dan jenis kelamin
        $dataWarga = DB::table('warga')
            ->select(
                DB::raw("CASE
                    WHEN status IN ('BELUM KAWIN', 'KAWIN', 'CERAI HIDUP', 'CERAI MATI') THEN status
                    ELSE 'BELUM MENGISI'
                END as status_clean"),
                'jenis_kelamin',
                DB::raw('COUNT(*) as jumlah')
            )
            ->whereIn('kependudukan', ['TETAP', 'PENDATANG', 'BELUM MENGISI'])
            ->groupBy('status_clean', 'jenis_kelamin')
            ->get();

        // Inisialisasi data default dengan jumlah 0
        $statusCounts = collect($statusList)->map(function ($status) use ($dataWarga) {
            return (object)[
                'status' => $status,
                'laki_laki' => $dataWarga->where('status_clean', $status)->where('jenis_kelamin', 'LAKI-LAKI')->sum('jumlah'),
                'perempuan' => $dataWarga->where('status_clean', $status)->where('jenis_kelamin', 'PEREMPUAN')->sum('jumlah')
            ];
        });

        // Hitung total laki-laki dan perempuan
        $totalLaki = $statusCounts->sum(fn($item) => $item->laki_laki);
        $totalPerempuan = $statusCounts->sum(fn($item) => $item->perempuan);
        $totalWarga = $totalLaki + $totalPerempuan;

        // Hitung persentase per status perkawinan
        $statusCounts = $statusCounts->map(function ($item) use ($totalWarga) {
            $totalStatus = $item->laki_laki + $item->perempuan;
            $item->persentase = $totalWarga > 0 ? round(($totalStatus / $totalWarga) * 100, 2) : 0;
            return $item;
        });

        return view('frontend.perkawinan.index', compact('statusCounts', 'totalLaki', 'totalPerempuan', 'totalWarga'));
    }



}
