<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UmurController extends Controller
{
    public function index()
    {
        // Definisikan kelompok usia beserta batas minimal dan maksimalnya
        // Perhatikan: Untuk kelompok "Di bawah 1 Tahun", kita anggap umur < 1 (Carbon akan menghasilkan 0)
        // dan untuk kelompok "Di atas 75 Tahun" artinya umur >= 75.
        // Sesuai instruksi, kelompok umur 1 tahun tidak termasuk ke dalam kelompok manapun.
        $ageGroups = [
            ['label' => 'Di bawah 1 Tahun', 'min' => 0, 'max' => 0],
            ['label' => '2 s/d 4 Tahun', 'min' => 2, 'max' => 4],
            ['label' => '5 s/d 9 Tahun', 'min' => 5, 'max' => 9],
            ['label' => '10 s/d 14 Tahun', 'min' => 10, 'max' => 14],
            ['label' => '15 s/d 19 Tahun', 'min' => 15, 'max' => 19],
            ['label' => '20 s/d 24 Tahun', 'min' => 20, 'max' => 24],
            ['label' => '25 s/d 29 Tahun', 'min' => 25, 'max' => 29],
            ['label' => '30 s/d 34 Tahun', 'min' => 30, 'max' => 34],
            ['label' => '35 s/d 39 Tahun', 'min' => 35, 'max' => 39],
            ['label' => '40 s/d 44 Tahun', 'min' => 40, 'max' => 44],
            ['label' => '45 s/d 49 Tahun', 'min' => 45, 'max' => 49],
            ['label' => '50 s/d 54 Tahun', 'min' => 50, 'max' => 54],
            ['label' => '55 s/d 59 Tahun', 'min' => 55, 'max' => 59],
            ['label' => '60 s/d 64 Tahun', 'min' => 60, 'max' => 64],
            ['label' => '65 s/d 69 Tahun', 'min' => 65, 'max' => 69],
            ['label' => '70 s/d 74 Tahun', 'min' => 70, 'max' => 74],
            ['label' => 'Di atas 75 Tahun', 'min' => 75, 'max' => null],
        ];

        // Ambil data warga dengan tanggal_lahir dan jenis_kelamin (pastikan field tanggal_lahir tidak null)
        $dataWarga = DB::table('warga')
            ->select('tanggal_lahir', 'jenis_kelamin')
            ->whereNotNull('tanggal_lahir')
            ->whereIn('kependudukan', ['TETAP', 'PENDATANG', 'BELUM MENGISI'])
            ->get();

        // Kelompokkan data warga berdasarkan kelompok usia menggunakan Carbon untuk menghitung umur
        $ageGroupCounts = collect($ageGroups)->map(function ($group) use ($dataWarga) {
            $lakiLaki = 0;
            $perempuan = 0;

            foreach ($dataWarga as $warga) {
                // Hitung umur menggunakan Carbon
                $age = \Carbon\Carbon::parse($warga->tanggal_lahir)->age;

                if ($group['label'] === 'Di bawah 1 Tahun') {
                    if ($age < 1) { // Carbon menghasilkan 0 untuk umur < 1
                        if ($warga->jenis_kelamin === 'LAKI-LAKI') {
                            $lakiLaki++;
                        } elseif ($warga->jenis_kelamin === 'PEREMPUAN') {
                            $perempuan++;
                        }
                    }
                } elseif ($group['label'] === 'Di atas 75 Tahun') {
                    if ($age >= 75) {
                        if ($warga->jenis_kelamin === 'LAKI-LAKI') {
                            $lakiLaki++;
                        } elseif ($warga->jenis_kelamin === 'PEREMPUAN') {
                            $perempuan++;
                        }
                    }
                } else {
                    // Kelompok lain: cek jika umur berada di antara batas minimal dan maksimal (inklusif)
                    if ($age >= $group['min'] && $age <= $group['max']) {
                        if ($warga->jenis_kelamin === 'LAKI-LAKI') {
                            $lakiLaki++;
                        } elseif ($warga->jenis_kelamin === 'PEREMPUAN') {
                            $perempuan++;
                        }
                    }
                }
            }

            $total = $lakiLaki + $perempuan;

            return (object)[
                'kelompok' => $group['label'],
                'laki_laki' => $lakiLaki,
                'perempuan' => $perempuan,
                'total' => $total,
                'persentase' => 0, // Akan dihitung setelah total warga diketahui
                'persentase_laki' => 0,
                'persentase_perempuan' => 0,
            ];
        });

        // Hitung total warga dari seluruh kelompok
        $totalWarga = $ageGroupCounts->sum('total');

        // Hitung persentase masing-masing kelompok jika totalWarga > 0
        $ageGroupCounts = $ageGroupCounts->map(function ($item) use ($totalWarga) {
            if ($totalWarga > 0) {
                $item->persentase = round(($item->total / $totalWarga) * 100, 2);
                $item->persentase_laki = round(($item->laki_laki / $totalWarga) * 100, 2);
                $item->persentase_perempuan = round(($item->perempuan / $totalWarga) * 100, 2);
            }
            return $item;
        });

        return view('frontend.tanggal_lahir.index', compact('ageGroupCounts', 'totalWarga'));
    }

}
