<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KewarganegaraanController extends Controller
{
    public function index()
    {
        // Daftar kewarganegaraan yang akan ditampilkan
        $citizenshipList = ['WNI', 'WNA', 'DUA KEWARGANEGARAAN', 'BELUM MENGISI']; // Sesuaikan dengan data yang ada di database

        // Ambil jumlah warga berdasarkan kewarganegaraan dan jenis kelamin
        $dataWarga = DB::table('warga')
            ->select('kewarganegaraan', 'jenis_kelamin', DB::raw('COUNT(*) as jumlah'))
            ->whereIn('kewarganegaraan', $citizenshipList)
            ->groupBy('kewarganegaraan', 'jenis_kelamin')
            ->whereIn('kependudukan', ['TETAP', 'PENDATANG', 'BELUM MENGISI'])
            ->get();

        // Inisialisasi data default untuk setiap kewarganegaraan
        $citizenshipCounts = collect($citizenshipList)->map(function ($citizenship) use ($dataWarga) {
            return (object)[
                'kewarganegaraan' => $citizenship,
                'laki_laki' => $dataWarga->where('kewarganegaraan', $citizenship)->where('jenis_kelamin', 'LAKI-LAKI')->sum('jumlah'),
                'perempuan' => $dataWarga->where('kewarganegaraan', $citizenship)->where('jenis_kelamin', 'PEREMPUAN')->sum('jumlah')
            ];
        });

        // Hitung total warga berdasarkan kewarganegaraan
        $totalLaki = $citizenshipCounts->sum(fn($item) => $item->laki_laki);
        $totalPerempuan = $citizenshipCounts->sum(fn($item) => $item->perempuan);
        $totalWarga = $totalLaki + $totalPerempuan;

        // Hitung persentase per kewarganegaraan
        $citizenshipCounts = $citizenshipCounts->map(function ($item) use ($totalWarga) {
            $totalCitizenship = $item->laki_laki + $item->perempuan;
            $item->persentase = $totalWarga > 0 ? round(($totalCitizenship / $totalWarga) * 100, 2) : 0;
            return $item;
        });

        return view('frontend.kewarganegaraan.index', compact('citizenshipCounts', 'totalLaki', 'totalPerempuan', 'totalWarga'));
    }
}
