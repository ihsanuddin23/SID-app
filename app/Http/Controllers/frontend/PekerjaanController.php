<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PekerjaanController extends Controller
{
    public function index()
    {
        // Daftar pekerjaan yang harus ditampilkan
        $pekerjaanList = [
            'BELUM/TIDAK BEKERJA', 'MENGURUS RUMAH TANGGA', 'PELAJAR/MAHASISWA', 'PENSIUNAN',
            'PEGAWAI NEGERI SIPIL (PNS)', 'TENTARA NASIONAL INDONESIA (TNI)', 'KEPOLISIAN RI (POLRI)',
            'PERDAGANGAN', 'PETANI/PEKEBUN', 'PETERNAK', 'NELAYAN/PERIKANAN', 'INDUSTRI', 'KONSTRUKSI',
            'TRANSPORTASI', 'KARYAWAN SWASTA', 'KARYAWAN BUMN', 'KARYAWAN BUMD', 'KARYAWAN HONORER',
            'BURUH HARIAN LEPAS', 'BURUH TANI/PERKEBUNAN', 'BURUH NELAYAN/PERIKANAN', 'BURUH PETERNAKAN',
            'PEMBANTU RUMAH TANGGA', 'TUKANG CUKUR', 'TUKANG LISTRIK', 'TUKANG BATU', 'TUKANG KAYU',
            'TUKANG SOL SEPATU', 'TUKANG LAS/PANDAI BESI', 'TUKANG JAHIT', 'TUKANG GIGI', 'PENATA RIAS',
            'PENATA BUSANA', 'PENATA RAMBUT', 'MEKANIK', 'SENIMAN', 'TABIB', 'PARAJI', 'PERANCANG BUSANA',
            'PENTERJEMAH', 'IMAM MASJID', 'PENDETA', 'PASTOR', 'WARTAWAN', 'USTADZ/MUBALIGH', 'JURU MASAK',
            'PROMOTOR ACARA', 'ANGGOTA DPR-RI', 'ANGGOTA DPD', 'ANGGOTA BPK', 'PRESIDEN', 'WAKIL PRESIDEN',
            'ANGGOTA MAHKAMAH KONSTITUSI', 'ANGGOTA KABINET KEMENTERIAN', 'DUTA BESAR', 'GUBERNUR',
            'WAKIL GUBERNUR', 'BUPATI', 'WAKIL BUPATI', 'WALIKOTA', 'WAKIL WALIKOTA', 'ANGGOTA DPRD PROVINSI',
            'ANGGOTA DPRD KABUPATEN/KOTA', 'DOSEN', 'GURU', 'PILOT', 'PENGACARA', 'NOTARIS', 'ARSITEK',
            'AKUNTAN', 'KONSULTAN', 'DOKTER', 'BIDAN', 'PERAWAT', 'APOTEKER', 'PSIKIATER/PSIKOLOG',
            'PENYIAR TELEVISI', 'PENYIAR RADIO', 'PELAUT', 'PENELITI', 'SOPIR', 'PIALANG', 'PARANORMAL',
            'PEDAGANG', 'PERANGKAT DESA', 'KEPALA DESA', 'BIARAWATI', 'WIRASWASTA', 'LAINNYA', 'BELUM MENGISI'
        ];

        // Ambil data jumlah warga berdasarkan pekerjaan dan jenis kelamin
        $dataWarga = DB::table('warga')
            ->selectRaw("
                CASE
                    WHEN pekerjaan NOT IN ('" . implode("','", $pekerjaanList) . "') THEN 'BELUM MENGISI'
                    ELSE pekerjaan
                END as pekerjaan,
                jenis_kelamin,
                COUNT(*) as jumlah
            ")
            ->whereIn('kependudukan', ['TETAP', 'PENDATANG', 'BELUM MENGISI'])
            ->groupBy('pekerjaan', 'jenis_kelamin')
            ->get();

        // Inisialisasi data default dengan jumlah 0 untuk setiap pekerjaan
        $jobCounts = collect($pekerjaanList)->map(function ($job) use ($dataWarga) {
            $lakiLaki = $dataWarga->where('pekerjaan', $job)
                                  ->where('jenis_kelamin', 'LAKI-LAKI')
                                  ->sum('jumlah');
            $perempuan = $dataWarga->where('pekerjaan', $job)
                                   ->where('jenis_kelamin', 'PEREMPUAN')
                                   ->sum('jumlah');
            $total = $lakiLaki + $perempuan;

            return (object)[
                'pekerjaan'            => $job,
                'laki_laki'            => $lakiLaki,
                'perempuan'            => $perempuan,
                'total'                => $total,
                'persentase'           => 0, // akan dihitung setelah total warga diketahui
                'persentase_laki'      => 0,
                'persentase_perempuan' => 0
            ];
        });

        // Hitung total warga
        $totalWarga = $jobCounts->sum('total');

        // Hitung persentase berdasarkan total warga
        $jobCounts = $jobCounts->map(function ($item) use ($totalWarga) {
            if ($totalWarga > 0) {
                $item->persentase           = round(($item->total / $totalWarga) * 100, 2);
                $item->persentase_laki      = round(($item->laki_laki / $totalWarga) * 100, 2);
                $item->persentase_perempuan = round(($item->perempuan / $totalWarga) * 100, 2);
            }
            return $item;
        });

        return view('frontend.pekerjaan.index', compact('jobCounts', 'totalWarga'));
    }

}
