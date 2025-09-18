<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KBController extends Controller
{
    public function index()
    {
        // Pemetaan angka ke nama Akses KB
        $aksesKbMap = [
            1 => 'PIL',
            2 => 'IUD',
            3 => 'SUNTIK',
            4 => 'KONDOM',
            5 => 'SUSUK KB',
            6 => 'STERILISASI WANITA',
            7 => 'STERILISASI PRIA',
            8 => 'LAINNYA',
            9 => 'BELUM MENGISI',
        ];

        // Status kependudukan yang akan dihitung
        $statusValid = ['TETAP', 'PENDATANG', 'BELUM MENGISI'];

        // Menghitung jumlah total warga dengan status kependudukan yang valid
        $totalWarga = DB::table('warga')
            ->whereIn('kependudukan', $statusValid)
            ->count();

        // Mengambil data berdasarkan akses KB dari database
        $aksesKbCounts = DB::table('warga')
            ->select(
                'akseptor_kb',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN jenis_kelamin = "LAKI-LAKI" THEN 1 ELSE 0 END) as laki'),
                DB::raw('SUM(CASE WHEN jenis_kelamin = "PEREMPUAN" THEN 1 ELSE 0 END) as perempuan')
            )
            ->whereIn('kependudukan', $statusValid)
            ->whereIn('akseptor_kb', array_keys($aksesKbMap)) // Menggunakan angka 1-9 yang sesuai
            ->groupBy('akseptor_kb')
            ->get()
            ->keyBy('akseptor_kb');

        // Menambahkan semua akses KB agar tidak ada yang terlewat
        $aksesKbCounts = collect($aksesKbMap)->map(function ($aksesKb, $key) use ($aksesKbCounts, $totalWarga) {
            // Ambil data dari hasil query atau set default jika tidak ada
            $data = $aksesKbCounts->get($key, (object)[
                'akseptor_kb' => $aksesKb,
                'total' => 0,
                'laki' => 0,
                'perempuan' => 0,
            ]);

            return (object) [
                'akseptor_kb'          => $aksesKb,
                'total'                => $data->total,
                'laki'                 => $data->laki,
                'perempuan'           => $data->perempuan,
                'persentase'           => $totalWarga > 0 ? round(($data->total / $totalWarga) * 100, 2) : 0,
                'persen_laki'          => $data->total > 0 ? round(($data->laki / $data->total) * 100, 2) : 0,
                'persen_perempuan'     => $data->total > 0 ? round(($data->perempuan / $data->total) * 100, 2) : 0,
            ];
        });

        // Kirimkan data ke view
        return view('frontend.kb.index', compact('aksesKbCounts', 'totalWarga'));
    }
}