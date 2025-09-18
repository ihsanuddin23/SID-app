<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Warga;
use App\Models\Dusun;
use App\Models\IdentitasRw;
use App\Models\IdentitasRt;
use Illuminate\Validation\Rule;
use App\Exports\WargaExport;
use App\Exports\WargaExportWithoutChart;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Crypt;



class WargaController extends Controller
{
    public function inactive(Request $request)
    {
        // Ambil data warga dengan status 'TIDAK AKTIF' yang memiliki tanggal_peristiwa dan catatatan yang tidak kosong
        $wargas = Warga::with(['dusun', 'identitasRt', 'identitasRw'])
            ->where('kependudukan', 'TIDAK AKTIF')
            ->whereNotNull('tanggal_peristiwa')  // Pastikan tanggal_peristiwa tidak NULL
            ->where('tanggal_peristiwa', '!=', '')  // Pastikan tanggal_peristiwa tidak kosong
            ->whereNotNull('catatan')  // Pastikan catatatan tidak NULL
            ->where('catatan', '!=', '')  // Pastikan catatatan tidak kosong
            ->orderBy('dusun_id', 'asc')
            ->orderBy('identitas_rw_id', 'asc')
            ->orderBy('identitas_rt_id', 'asc')
            ->paginate(100);

        // Jika ada filter tambahan, tambahkan disini seperti pada method index

        return view('backend.warga.inactive', compact('wargas'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Warga::with(['dusun', 'identitasRt', 'identitasRw'])
            ->join('dusun', 'warga.dusun_id', '=', 'dusun.id')
            ->join('identitas_rw', 'warga.identitas_rw_id', '=', 'identitas_rw.id')
            ->join('identitas_rt', 'warga.identitas_rt_id', '=', 'identitas_rt.id')
            ->where('warga.kependudukan', '!=', 'TIDAK AKTIF');

        // Pencarian berdasarkan teks
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('warga.nama', 'like', '%' . $search . '%')
                ->orWhere('warga.nik', 'like', '%' . $search . '%')
                ->orWhere('warga.alamat_sekarang', 'like', '%' . $search . '%')
                ->orWhere('warga.nomor_kk', 'like', '%' . $search . '%')
                ->orWhere('warga.status_ktp_elektronik', 'like', '%' . $search . '%')
                ->orWhere('warga.status_rekam', 'like', '%' . $search . '%')
                ->orWhere('warga.hubungan_keluarga', 'like', '%' . $search . '%')
                ->orWhere('warga.jenis_kelamin', 'like', '%' . $search . '%')
                ->orWhere('warga.agama', 'like', '%' . $search . '%')
                ->orWhere('warga.kependudukan', 'like', '%' . $search . '%')
                ->orWhere('warga.status_dasar', 'like', '%' . $search . '%')
                ->orWhere('warga.no_akta', 'like', '%' . $search . '%')
                ->orWhere('warga.tempat_lahir', 'like', '%' . $search . '%')
                ->orWhere('warga.tanggal_lahir', 'like', '%' . $search . '%')
                ->orWhere('warga.waktu_lahir', 'like', '%' . $search . '%')
                ->orWhere('warga.tempat_dilahirkan', 'like', '%' . $search . '%')
                ->orWhere('warga.jenis_kelahiran', 'like', '%' . $search . '%')
                ->orWhere('warga.anak_ke', 'like', '%' . $search . '%')
                ->orWhere('warga.penolong_kelahiran', 'like', '%' . $search . '%')
                ->orWhere('warga.berat_lahir', 'like', '%' . $search . '%')
                ->orWhere('warga.panjang_lahir', 'like', '%' . $search . '%')
                ->orWhere('warga.pendidikan', 'like', '%' . $search . '%')
                ->orWhere('warga.pendidikan_ditempuh', 'like', '%' . $search . '%')
                ->orWhere('warga.pekerjaan', 'like', '%' . $search . '%')
                ->orWhere('warga.kewarganegaraan', 'like', '%' . $search . '%')
                ->orWhere('warga.no_paspor', 'like', '%' . $search . '%')
                ->orWhere('warga.tanggal_paspor', 'like', '%' . $search . '%')
                ->orWhere('warga.no_kitap_kitas', 'like', '%' . $search . '%')
                ->orWhere('warga.nik_ayah', 'like', '%' . $search . '%')
                ->orWhere('warga.nama_ayah_kandung', 'like', '%' . $search . '%')
                ->orWhere('warga.nik_ibu', 'like', '%' . $search . '%')
                ->orWhere('warga.nama_ibu_kandung', 'like', '%' . $search . '%')
                ->orWhere('warga.no_telepon', 'like', '%' . $search . '%')
                ->orWhere('warga.alamat_sebelumnya', 'like', '%' . $search . '%')
                ->orWhere('warga.status', 'like', '%' . $search . '%')
                ->orWhere('warga.no_akta_perkawinan', 'like', '%' . $search . '%')
                ->orWhere('warga.tanggal_perkawinan', 'like', '%' . $search . '%')
                ->orWhere('warga.akta_perceraian', 'like', '%' . $search . '%')
                ->orWhere('warga.tanggal_perceraian', 'like', '%' . $search . '%')
                ->orWhere('warga.gol_darah', 'like', '%' . $search . '%')
                ->orWhere('warga.riwayat_cacat', 'like', '%' . $search . '%')
                ->orWhere('warga.riwayat_penyakit', 'like', '%' . $search . '%')
                ->orWhere('warga.akseptor_kb', 'like', '%' . $search . '%')
                ->orWhere('warga.jenis_bansos', 'like', '%' . $search . '%')
                ->orWhere('warga.dusun_id', 'like', '%' . $search . '%')
                ->orWhere('warga.identitas_rw_id', 'like', '%' . $search . '%')
                ->orWhere('warga.identitas_rt_id', 'like', '%' . $search . '%')
                ->orWhere('warga.original_hubungan', 'like', '%' . $search . '%')
                ->orWhere('warga.catatan', 'like', '%' . $search . '%')
                ->orWhere('warga.tanggal_peristiwa', 'like', '%' . $search . '%');
            });
        }



        // Filter berdasarkan nomor_kk yang 0, null, atau kosong
        if ($request->filled('nomor_kk_status')) {
            $nomorKkStatus = $request->input('nomor_kk_status');
            if ($nomorKkStatus == '0') {
                $query->where('warga.nomor_kk', '=', '0');
            } elseif ($nomorKkStatus == 'null') {
                $query->whereNull('warga.nomor_kk');
            } elseif ($nomorKkStatus == 'empty') {
                $query->where('warga.nomor_kk', '');
            }
        }


        // Filter tambahan: RT, RW, Jenis Kelamin, Dusun
        if ($request->filled('rt')) {
            $query->where('warga.identitas_rt_id', $request->input('rt'));
        }
        if ($request->filled('rw')) {
            $query->where('warga.identitas_rw_id', $request->input('rw'));
        }
        if ($request->filled('jenis_kelamin')) {
            $query->where('warga.jenis_kelamin', $request->input('jenis_kelamin'));
        }
        if ($request->filled('dusun')) {
            $query->where('warga.dusun_id', $request->input('dusun'));
        }

        // Hitung ulang statistik sebelum paginasi
        $totalWarga = (clone $query)
            ->whereIn('warga.kependudukan', ['TETAP', 'PENDATANG'])
            ->whereNotNull('warga.kependudukan')
            ->where('warga.kependudukan', '!=', 'BELUM MENGISI')
            ->where('warga.status_dasar', 'HIDUP')
            ->count();
            $totalWargaNull = Warga::where(function($q) {
                $q->whereNull('dusun_id')
                  ->orWhereNull('identitas_rw_id')
                  ->orWhereNull('identitas_rt_id');
            })
            ->count();


        // Hitung ulang statistik sebelum paginasi
        $tidakTetap = (clone $query)
            ->whereIn('warga.kependudukan', ['TIDAK TETAP'])
            ->whereNotNull('warga.kependudukan')
            ->where('warga.kependudukan', '!=', 'BELUM MENGISI')
            ->where('warga.status_dasar', 'HIDUP')
            ->count();

        $totalLaki = (clone $query)
            ->whereIn('warga.kependudukan', ['TETAP','TIDAK TETAP', 'PENDATANG'])
            ->whereNotNull('warga.kependudukan')
            ->where('warga.kependudukan', '!=', 'BELUM MENGISI')
            ->where('warga.status_dasar', 'HIDUP')
            ->where('warga.jenis_kelamin', 'Laki-laki')
            ->count();

        $totalPerempuan = (clone $query)
            ->whereIn('warga.kependudukan', ['TETAP','TIDAK TETAP', 'PENDATANG'])
            ->whereNotNull('warga.kependudukan')
            ->where('warga.kependudukan', '!=', 'BELUM MENGISI')
            ->where('warga.status_dasar', 'HIDUP')
            ->where('warga.jenis_kelamin', 'Perempuan')
            ->count();

    // Ambil data warga dengan paginasi dan urutkan berdasarkan dusun_id (1-3), rw_id (1-10), rt_id (1-20), lalu nama
    $wargas = $query->select('warga.*')
        ->orderByRaw("FIELD(warga.dusun_id, 1, 2, 3)") // Prioritaskan dusun 1-3
        ->orderByRaw("FIELD(warga.identitas_rw_id, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10)") // Prioritaskan RW 1-10
        ->orderByRaw("FIELD(warga.identitas_rt_id, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20)") // Prioritaskan RT 1-20
        ->orderBy('warga.nama', 'asc') // Urutkan berdasarkan nama
        ->paginate(100);
    $wargas->appends($request->all());


        // Modifikasi status perkawinan
        foreach ($wargas as $warga) {
            if ($warga->status === 'KAWIN') {
                if (is_null($warga->no_akta_perkawinan)) {
                    $warga->status = 'KAWIN TIDAK TERCATAT';
                } else {
                    $warga->status = 'KAWIN TERCATAT';
                }
            }
        }

        // Untuk filter dropdown
        $rts    = IdentitasRt::all();
        $rws    = IdentitasRw::all();
        $dusuns = Dusun::all();

        return view('backend.warga.index', compact(
            'wargas', 'rts', 'rws', 'dusuns',
            'totalWarga', 'totalLaki', 'totalPerempuan','tidakTetap','totalWargaNull'
        ));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
                // Daftar opsi pekerjaan (sesuaikan dengan data Anda)
        $pekerjaanOptions = [
            "BELUM/TIDAK BEKERJA",
            "MENGURUS RUMAH TANGGA",
            "PELAJAR/MAHASISWA",
            "PENSIUNAN",
            "PEGAWAI NEGERI SIPIL (PNS)",
            "TENTARA NASIONAL INDONESIA (TNI)",
            "KEPOLISIAN RI (POLRI)",
            "PERDAGANGAN",
            "PETANI/PEKEBUN",
            "PETERNAK",
            "NELAYAN/PERIKANAN",
            "INDUSTRI",
            "KONSTRUKSI",
            "TRANSPORTASI",
            "KARYAWAN SWASTA",
            "KARYAWAN BUMN",
            "KARYAWAN BUMD",
            "KARYAWAN HONORER",
            "BURUH HARIAN LEPAS",
            "BURUH TANI/PERKEBUNAN",
            "BURUH NELAYAN/PERIKANAN",
            "BURUH PETERNAKAN",
            "PEMBANTU RUMAH TANGGA",
            "TUKANG CUKUR",
            "TUKANG LISTRIK",
            "TUKANG BATU",
            "TUKANG KAYU",
            "TUKANG SOL SEPATU",
            "TUKANG LAS/PANDAI BESI",
            "TUKANG JAHIT",
            "TUKANG GIGI",
            "PENATA RIAS",
            "PENATA BUSANA",
            "PENATA RAMBUT",
            "MEKANIK",
            "SENIMAN",
            "TABIB",
            "PARAJI",
            "PERANCANG BUSANA",
            "PENTERJEMAH",
            "IMAM MASJID",
            "PENDETA",
            "PASTOR",
            "WARTAWAN",
            "USTADZ/MUBALIGH",
            "JURU MASAK",
            "PROMOTOR ACARA",
            "ANGGOTA DPR-RI",
            "ANGGOTA DPD",
            "ANGGOTA BPK",
            "PRESIDEN",
            "WAKIL PRESIDEN",
            "ANGGOTA MAHKAMAH KONSTITUSI",
            "ANGGOTA KABINET KEMENTERIAN",
            "DUTA BESAR",
            "GUBERNUR",
            "WAKIL GUBERNUR",
            "BUPATI",
            "WAKIL BUPATI",
            "WALIKOTA",
            "WAKIL WALIKOTA",
            "ANGGOTA DPRD PROVINSI",
            "ANGGOTA DPRD KABUPATEN/KOTA",
            "DOSEN",
            "GURU",
            "PILOT",
            "PENGACARA",
            "NOTARIS",
            "ARSITEK",
            "AKUNTAN",
            "KONSULTAN",
            "DOKTER",
            "BIDAN",
            "PERAWAT",
            "APOTEKER",
            "PSIKIATER/PSIKOLOG",
            "PENYIAR TELEVISI",
            "PENYIAR RADIO",
            "PELAUT",
            "PENELITI",
            "SOPIR",
            "PIALANG",
            "PARANORMAL",
            "PEDAGANG",
            "PERANGKAT DESA",
            "KEPALA DESA",
            "BIARAWATI",
            "WIRASWASTA",
            "LAINNYA",
            "BELUM MENGISI"
        ];
        $dusun = Dusun::all();
        $identitasrw = IdentitasRw::all();
        $identitasrt = IdentitasRt::all();
        return view('backend.warga.create',compact('dusun','identitasrw', 'identitasrt','pekerjaanOptions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    // Validasi input dengan pesan error
    $validatedData = $request->validate([
        'dusun_id' => 'required|exists:dusun,id',
        'identitas_rt_id' => 'required|exists:identitas_rt,id',
        'identitas_rw_id' => 'required|exists:identitas_rw,id',
        'nama' => 'required|string|max:255|regex:/^[A-Za-z\s\'.]+$/',
        'nik' => [
            'required',
            'string',
            function ($attribute, $value, $fail) {
                if ($value !== '0' && !preg_match('/^\d{16}$/', $value)) {
                    $fail('NIK harus terdiri dari 16 angka atau hanya "0".');
                }
            },
            Rule::unique('warga', 'nik')->ignore('0', 'nik'),
        ],
        'status_ktp_elektronik' => 'required|string',
        'status_rekam' => 'required|string',
        'nomor_kk' => [
            'string',
            function ($attribute, $value, $fail) {
                if ($value !== '0' && !preg_match('/^\d{16}$/', $value)) {
                    $fail('Nomor KK harus terdiri dari 16 angka atau hanya "0".');
                }
            }
        ],
        'hubungan_keluarga' => 'required|string',
        'jenis_kelamin' => 'required|string|in:LAKI-LAKI,PEREMPUAN',
        'agama' => 'required|in:ISLAM,KRISTEN,KATHOLIK,HINDU,BUDDHA,KONGHUCU,Kepercayaan Terhadap Tuhan YME / Lainnya,BELUM MENGISI',
        'kependudukan' => 'required|in:TETAP,TIDAK TETAP,TIDAK AKTIF,PENDATANG,BELUM MENGISI',
        //data kelahiran
        'no_akta' => 'nullable|string',
        'tempat_lahir' => 'required|string',
        'tanggal_lahir' => 'required|date',
        'waktu_lahir' => 'nullable',
        'tempat_dilahirkan' => 'nullable|string',
        'jenis_kelahiran' => 'nullable|string',
        'anak_ke' => 'nullable|string',
        'penolong_kelahiran' => 'nullable|string',
        'berat_lahir' => 'nullable|integer',
        'panjang_lahir' => 'nullable|integer',
        //PENDIDIKAN DAN PEKERJAAN
        'pendidikan' => 'required|in:TIDAK / BELUM SEKOLAH,BELUM TAMAT SD/SEDERAJAT,TAMAT SD / SEDERAJAT,SLTP/SEDERAJAT,SLTA / SEDERAJAT,DIPLOMA I / II,AKADEMI/ DIPLOMA III/S. MUDA,DIPLOMA IV/ STRATA I,STRATA II,STRATA III,BELUM MENGISI',
        'pekerjaan' => 'nullable|string',
        'pendidikan_ditempuh' => 'nullable|string',
        //DATA KEWARGANEGARAAN
        'kewarganegaraan' => 'required|in:WNI,WNA,DUA KEWARGANEGARAAN,BELUM MENGISI',
        'no_paspor' => 'nullable|string',
        'tanggal_paspor' => 'nullable|date',
        'no_kitap_kitas' => 'nullable|string',
        //DATA ORANG TUA
        'nik_ayah' => 'nullable|string',
        'nama_ayah_kandung' => 'nullable|string',
        'nik_ibu' => 'nullable|string',
        'nama_ibu_kandung' => 'nullable|string',
        //ALAMAT
        'no_telepon' => 'nullable|string|max:15',
        'alamat_sebelumnya' => 'nullable|string',
        'alamat_sekarang' => 'nullable|string',
        //STATUS PERKAWINAN :
        'status' => 'required|in:BELUM KAWIN,KAWIN,CERAI HIDUP,CERAI MATI,BELUM MENGISI',
        'no_akta_perkawinan' => 'nullable|string',
        'tanggal_perkawinan' => 'nullable|date',
        'akta_perceraian' => 'nullable|string',
        'tanggal_perceraian' => 'nullable|date',
        //DATA KESEHATAN
        'gol_darah' => 'required|in:A,B,AB,O,A+,A-,B+,B-,AB+,AB-,O+,O-,TIDAK TAHU,BELUM MENGISI',
        'riwayat_cacat' => 'required|in:CACAT FISIK,CACAT NETRA/BUTA,CACAT RUNGU/WICARA,CACAT MENTAL/JIWA,CACAT FISIK DAN MENTAL,CACAT LAINNYA,TIDAK CACAT,BELUM MENGISI',
        'riwayat_penyakit'=> 'required|in:JANTUNG,LEVER,PARU-PARU,KANKER,STROKE,DIABETES MELITUS,GINJAL,MALARIA,LEPRA/KUSTA,HIV/AIDS,GILA/STRESS,TBC,ASTHMA,TIDAK ADA/TIDAK SAKIT,BELUM MENGISI',
        'akseptor_kb' => 'nullable|string',
        //DATA BANSOSS
        'jenis_bansos' => 'nullable',

    ], [
        'dusun_id.required' => 'Dusun harus dipilih.',
        'dusun_id.exists' => 'Dusun yang dipilih tidak valid.',
        'identitas_rt_id.required' => 'RT harus dipilih.',
        'identitas_rt_id.exists' => 'RT yang dipilih tidak valid.',
        'identitas_rw_id.required' => 'RW harus dipilih.',
        'identitas_rw_id.exists' => 'RW yang dipilih tidak valid.',
        'nama.required' => 'Nama tidak boleh kosong.',
        'nik.required' => 'NIK tidak boleh kosong.',
        'nik.unique' => 'NIK sudah terdaftar dalam sistem.',
        'status_rekam.required' => 'Status rekam harus diisi.',
        'status_ktp_elektronik.required' => 'Status KTP Elektronik harus diisi.',
        'nomor_kk.required' => 'Nomor KK tidak boleh kosong.',
        'hubungan_keluarga.required' => 'Status dalam keluarga harus diisi.',
        'jenis_kelamin.required' => 'Jenis kelamin harus dipilih.',
        'jenis_kelamin.in' => 'Jenis kelamin hanya boleh Laki-laki atau Perempuan.',
        'agama.required' => 'Agama harus dipilih.',
        'agama.in' => 'Agama yang dipilih tidak valid.',
        'kependudukan.required' => 'Status kependudukan harus dipilih.',
        'kependudukan.in' => 'Pilihan status kependudukan tidak valid.',
        //data kelahiran
        'tempat_lahir.required' => 'Tempat lahir harus diisi.',
        'tanggal_lahir.required' => 'Tanggal lahir harus diisi.',
        'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
        'tempat_dilahirkan.required' => 'Tempat dilahirkan harus diisi.',
        'jenis_kelahiran.required' => 'Jenis kelahiran harus diisi.',
        'anak_ke.required' => 'Anak ke harus diisi.',
        'penolong_kelahiran.required' => 'Penolong kelahiran harus diisi.',
        //PENDIDIKAN DAN PEKERJAAN
        'pendidikan.required' => 'Pendidikan harus dipilih.',
        'pendidikan.in' => 'Pilihan pendidikan tidak valid.',
        //DATA KEWARGANEGARAAN
        'kewarganegaraan.required' => 'Kewarganegaraan harus dipilih.',
        'kewarganegaraan.in' => 'Pilihan kewarganegaraan tidak valid.',
        //DATA ORANG TUA
        // 'nama_ibu_kandung.required' => 'Nama ibu kandung tidak boleh kosong.',
        // 'nama_ayah_kandung.required' => 'Nama ayah kandung tidak boleh kosong.',
        'status.required' => 'Status tidak boleh kosong.',
        //ALAMAT
        'no_telepon.max' => 'Nomor telepon tidak boleh lebih dari 15 digit.',
        //STATUS PERKAWINAN
        'status.required' => 'Status tidak boleh kosong.',
        //DATA KESEHATAN
        'gol_darah.required' => 'Golongan darah harus dipilih.',
        'gol_darah.in' => 'Pilihan golongan darah tidak valid.',
        'riwayat_cacat.required' => 'Riwayat cacat harus dipilih.',
        'riwayat_cacat.in' => 'Pilihan riwayat Cacat tidak valid.',
        'riwayat_penyakit.required' => 'Riwayat penyakit harus dipilih.',
        'riwayat_penyakit.in' => 'Pilihan riwayat penyakit tidak valid.',
        //DATA BANSOS
    ]);
        // Set status_dasar ke "HIDUP"
        $validatedData['status_dasar'] = 'HIDUP';
         // Jika kependudukan = "TIDAK AKTIF", maka status_dasar jadi NULL
        if ($validatedData['kependudukan'] === 'TIDAK AKTIF') {
            $validatedData['status_dasar'] = null;
        }


        // Ubah menjadi huruf besar
        $validatedData['tempat_lahir'] = strtoupper($validatedData['tempat_lahir']);
        $validatedData['nama'] = strtoupper($validatedData['nama']);
        // Pastikan properti $fillable pada model Warga telah mencakup field-field di atas
        Warga::create($validatedData);

        // Redirect ke halaman index atau sesuai kebutuhan, disertai pesan sukses
        return redirect()->route('backend.warga.index')->with('success', 'Data warga berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Ambil data warga beserta relasi identitas_rt dan identitas_rw
        $warga = Warga::with(['identitasRt', 'identitasRw'])->findOrFail($id);

        // Kembalikan view detail, misalnya backend.warga.show, dengan data warga
        return view('backend.warga.show', compact('warga'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $warga = Warga::findOrFail($id);
         // Daftar opsi pekerjaan (sesuaikan dengan data yang Anda inginkan)
         $pekerjaanOptions = [
            "BELUM/TIDAK BEKERJA",
            "MENGURUS RUMAH TANGGA",
            "PELAJAR/MAHASISWA",
            "PENSIUNAN",
            "PEGAWAI NEGERI SIPIL (PNS)",
            "TENTARA NASIONAL INDONESIA (TNI)",
            "KEPOLISIAN RI (POLRI)",
            "PERDAGANGAN",
            "PETANI/PEKEBUN",
            "PETERNAK",
            "NELAYAN/PERIKANAN",
            "INDUSTRI",
            "KONSTRUKSI",
            "TRANSPORTASI",
            "KARYAWAN SWASTA",
            "KARYAWAN BUMN",
            "KARYAWAN BUMD",
            "KARYAWAN HONORER",
            "BURUH HARIAN LEPAS",
            "BURUH TANI/PERKEBUNAN",
            "BURUH NELAYAN/PERIKANAN",
            "BURUH PETERNAKAN",
            "PEMBANTU RUMAH TANGGA",
            "TUKANG CUKUR",
            "TUKANG LISTRIK",
            "TUKANG BATU",
            "TUKANG KAYU",
            "TUKANG SOL SEPATU",
            "TUKANG LAS/PANDAI BESI",
            "TUKANG JAHIT",
            "TUKANG GIGI",
            "PENATA RIAS",
            "PENATA BUSANA",
            "PENATA RAMBUT",
            "MEKANIK",
            "SENIMAN",
            "TABIB",
            "PARAJI",
            "PERANCANG BUSANA",
            "PENTERJEMAH",
            "IMAM MASJID",
            "PENDETA",
            "PASTOR",
            "WARTAWAN",
            "USTADZ/MUBALIGH",
            "JURU MASAK",
            "PROMOTOR ACARA",
            "ANGGOTA DPR-RI",
            "ANGGOTA DPD",
            "ANGGOTA BPK",
            "PRESIDEN",
            "WAKIL PRESIDEN",
            "ANGGOTA MAHKAMAH KONSTITUSI",
            "ANGGOTA KABINET KEMENTERIAN",
            "DUTA BESAR",
            "GUBERNUR",
            "WAKIL GUBERNUR",
            "BUPATI",
            "WAKIL BUPATI",
            "WALIKOTA",
            "WAKIL WALIKOTA",
            "ANGGOTA DPRD PROVINSI",
            "ANGGOTA DPRD KABUPATEN/KOTA",
            "DOSEN",
            "GURU",
            "PILOT",
            "PENGACARA",
            "NOTARIS",
            "ARSITEK",
            "AKUNTAN",
            "KONSULTAN",
            "DOKTER",
            "BIDAN",
            "PERAWAT",
            "APOTEKER",
            "PSIKIATER/PSIKOLOG",
            "PENYIAR TELEVISI",
            "PENYIAR RADIO",
            "PELAUT",
            "PENELITI",
            "SOPIR",
            "PIALANG",
            "PARANORMAL",
            "PEDAGANG",
            "PERANGKAT DESA",
            "KEPALA DESA",
            "BIARAWATI",
            "WIRASWASTA",
            "LAINNYA",
            "BELUM MENGISI"
        ];

        $dusun = Dusun::all();
        $identitasrw = IdentitasRW::all();
        $identitasrt = IdentitasRT::all();

        return view('backend.warga.edit', compact('warga', 'dusun', 'identitasrw', 'identitasrt', 'pekerjaanOptions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Cari data warga berdasarkan ID, jika tidak ditemukan akan melemparkan ModelNotFoundException
        $warga = Warga::findOrFail($id);

        // Validasi input dengan pengecualian validasi unique untuk NIK saat update
    // Validasi input dengan pesan error
        $validatedData = $request->validate([
            'dusun_id' => 'required|exists:dusun,id',
            'identitas_rt_id' => 'required|exists:identitas_rt,id',
            'identitas_rw_id' => 'required|exists:identitas_rw,id',
            'nama' => 'required|string|max:255|regex:/^[A-Za-z\s\'.]+$/',
            'nik' => [
                'required',
                'string',
                'size:16',
                Rule::unique('warga', 'nik')->ignore($id),
            ],
            'status_ktp_elektronik' => 'required|string',
            'status_rekam' => 'required|string',
            'nomor_kk' => [

                'string',
                function ($attribute, $value, $fail) {
                    if ($value !== '0' && !preg_match('/^\d{16}$/', $value)) {
                        $fail('Nomor KK harus terdiri dari 16 angka atau hanya "0".');
                    }
                }
            ],
            'hubungan_keluarga' => 'required|string|between:1,11',
            'jenis_kelamin' => 'required|string|in:LAKI-LAKI,PEREMPUAN',
            'agama' => 'required|in:ISLAM,KRISTEN,KATHOLIK,HINDU,BUDDHA,KONGHUCU,Kepercayaan Terhadap Tuhan YME / Lainnya,BELUM MENGISI',
            'kependudukan' => 'required|in:TETAP,TIDAK TETAP,TIDAK AKTIF,PENDATANG,BELUM MENGISI',
            'status_dasar' => 'required|in:HIDUP,MATI,HILANG,PINDAH',
            'tanggal_peristiwa' => 'nullable|date',
            'catatan' => 'nullable|string',
            //data kelahiran
            'no_akta' => 'nullable|string',
            'tempat_lahir' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'waktu_lahir' => 'nullable',
            'tempat_dilahirkan' => 'nullable|string',
            'jenis_kelahiran' => 'nullable|string',
            'anak_ke' => 'nullable|string',
            'penolong_kelahiran' => 'nullable|string',
            'berat_lahir' => 'nullable|integer',
            'panjang_lahir' => 'nullable|integer',
            //PENDIDIKAN DAN PEKERJAAN
            'pendidikan' => 'required|in:TIDAK / BELUM SEKOLAH,BELUM TAMAT SD/SEDERAJAT,TAMAT SD / SEDERAJAT,SLTP/SEDERAJAT,SLTA / SEDERAJAT,DIPLOMA I / II,AKADEMI/ DIPLOMA III/S. MUDA,DIPLOMA IV/ STRATA I,STRATA II,STRATA III,BELUM MENGISI',
            'pekerjaan' => 'nullable|string',
            'pendidikan_ditempuh' => 'nullable|string',
            //DATA KEWARGANEGARAAN
            'kewarganegaraan' => 'required|in:WNI,WNA,DUA KEWARGANEGARAAN,BELUM MENGISI',
            'no_paspor' => 'nullable|string',
            'tanggal_paspor' => 'nullable|date',
            'no_kitap_kitas' => 'nullable|string',
            //DATA ORANG TUA
            'nik_ayah' => 'nullable|string',
            'nama_ayah_kandung' => 'nullable|string',
            'nik_ibu' => 'nullable|string',
            'nama_ibu_kandung' => 'nullable|string',
            //ALAMAT
            'no_telepon' => 'nullable|string|max:15',
            'alamat_sebelumnya' => 'nullable|string',
            'alamat_sekarang' => 'nullable|string',
            //STATUS PERKAWINAN :
            'status' => 'required|in:BELUM KAWIN,KAWIN,CERAI HIDUP,CERAI MATI,BELUM MENGISI',
            'no_akta_perkawinan' => 'nullable|string',
            'tanggal_perkawinan' => 'nullable|date',
            'akta_perceraian' => 'nullable|string',
            'tanggal_perceraian' => 'nullable|date',
            //DATA KESEHATAN
            'gol_darah' => 'required|in:A,B,AB,O,A+,A-,B+,B-,AB+,AB-,O+,O-,TIDAK TAHU,BELUM MENGISI',
            'riwayat_cacat' => 'required|in:CACAT FISIK,CACAT NETRA/BUTA,CACAT RUNGU/WICARA,CACAT MENTAL/JIWA,CACAT FISIK DAN MENTAL,CACAT LAINNYA,TIDAK CACAT,BELUM MENGISI',
            'riwayat_penyakit'=> 'required|in:JANTUNG,LEVER,PARU-PARU,KANKER,STROKE,DIABETES MELITUS,GINJAL,MALARIA,LEPRA/KUSTA,HIV/AIDS,GILA/STRESS,TBC,ASTHMA,TIDAK ADA/TIDAK SAKIT,BELUM MENGISI',
            'akseptor_kb' => 'required|string',
            //DATA BANSOSS
            'jenis_bansos' => 'nullable',

        ], [
            'dusun_id.required' => 'Dusun harus dipilih.',
            'dusun_id.exists' => 'Dusun yang dipilih tidak valid.',
            'identitas_rt_id.required' => 'RT harus dipilih.',
            'identitas_rt_id.exists' => 'RT yang dipilih tidak valid.',
            'identitas_rw_id.required' => 'RW harus dipilih.',
            'identitas_rw_id.exists' => 'RW yang dipilih tidak valid.',
            'nama.required' => 'Nama tidak boleh kosong.',
            'nik.required' => 'NIK tidak boleh kosong.',
            'nik.unique' => 'NIK sudah terdaftar dalam sistem.',
            'status_rekam.required' => 'Status rekam harus diisi.',
            'status_ktp_elektronik.required' => 'Status KTP Elektronik harus diisi.',
            'nomor_kk.required' => 'Nomor KK tidak boleh kosong.',
            'hubungan_keluarga.required' => 'Status dalam keluarga harus diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin harus dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin hanya boleh Laki-laki atau Perempuan.',
            'agama.required' => 'Agama harus dipilih.',
            'agama.in' => 'Agama yang dipilih tidak valid.',
            'kependudukan.required' => 'Status kependudukan harus dipilih.',
            'kependudukan.in' => 'Pilihan status kependudukan tidak valid.',
            'status_dasar.required' => 'Status dasar harus dipilih.',
            'status_dasar.in' => 'Pilihan status dasar tidak valid.',
            //data kelahiran
            'tempat_lahir.required' => 'Tempat lahir harus diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'tempat_dilahirkan.required' => 'Tempat dilahirkan harus diisi.',
            'jenis_kelahiran.required' => 'Jenis kelahiran harus diisi.',
            'anak_ke.required' => 'Anak ke harus diisi.',
            'penolong_kelahiran.required' => 'Penolong kelahiran harus diisi.',
            //PENDIDIKAN DAN PEKERJAAN
            'pendidikan.required' => 'Pendidikan harus dipilih.',
            'pendidikan.in' => 'Pilihan pendidikan tidak valid.',
            //DATA KEWARGANEGARAAN
            'kewarganegaraan.required' => 'Kewarganegaraan harus dipilih.',
            'kewarganegaraan.in' => 'Pilihan kewarganegaraan tidak valid.',
            //DATA ORANG TUA
            // 'nama_ibu_kandung.required' => 'Nama ibu kandung tidak boleh kosong.',
            // 'nama_ayah_kandung.required' => 'Nama ayah kandung tidak boleh kosong.',
            'status.required' => 'Status tidak boleh kosong.',
            //ALAMAT
            'no_telepon.max' => 'Nomor telepon tidak boleh lebih dari 15 digit.',
            //STATUS PERKAWINAN
            'status.required' => 'Status tidak boleh kosong.',
            //DATA KESEHATAN
            'gol_darah.required' => 'Golongan darah harus dipilih.',
            'gol_darah.in' => 'Pilihan golongan darah tidak valid.',
            'riwayat_cacat.required' => 'Riwayat cacat harus dipilih.',
            'riwayat_cacat.in' => 'Pilihan riwayat Cacat tidak valid.',
            'riwayat_penyakit.required' => 'Riwayat penyakit harus dipilih.',
            'riwayat_penyakit.in' => 'Pilihan riwayat penyakit tidak valid.',
            'akseptor_kb.required' => 'Akseptor KB harus diisi.',
            //DATA BANSOS
        ]);
        // Jika status_dasar adalah MATI, HILANG, atau PINDAH, ubah kependudukan jadi TIDAK AKTIF
        if (in_array($validatedData['status_dasar'], ['MATI', 'HILANG', 'PINDAH'])) {
            $validatedData['kependudukan'] = 'TIDAK AKTIF';
        }
         // Ubah menjadi huruf besar
        $validatedData['tempat_lahir'] = strtoupper($validatedData['tempat_lahir']);
        $validatedData['nama'] = strtoupper($validatedData['nama']);

         // Jika kepala keluarga (1) menjadi tidak aktif (MATI, HILANG, PINDAH)
        if ($warga->hubungan_keluarga == 1 && in_array($validatedData['status_dasar'], ['MATI', 'HILANG', 'PINDAH'])) {
            // Ambil semua anggota keluarga selain kepala dengan nomor_kk yang sama
            $anggotaKeluarga = Warga::where('nomor_kk', $warga->nomor_kk)
                                    ->where('id', '!=', $warga->id)
                                    ->orderBy('hubungan_keluarga', 'asc')
                                    ->get();

            // Cari pengganti kepala keluarga (misalnya anggota dengan hubungan 2, kemudian 3, dst)
            foreach ($anggotaKeluarga as $anggota) {
                if (!in_array($anggota->status_dasar, ['MATI', 'HILANG', 'PINDAH']) && $anggota->kependudukan !== 'TIDAK AKTIF') {
                    // Simpan nilai asli jika belum disimpan
                    if (is_null($anggota->original_hubungan)) {
                        $anggota->original_hubungan = $anggota->hubungan_keluarga;
                    }
                    // Ubah menjadi kepala keluarga
                    $anggota->update(['hubungan_keluarga' => 1]);
                    break;
                }
            }
        }

        // Jika kepala keluarga kembali aktif: status_dasar HIDUP dan kependudukan TETAP/PENDATANG
        if ($warga->hubungan_keluarga == 1 &&
            $validatedData['status_dasar'] == 'HIDUP' &&
            in_array($validatedData['kependudukan'], ['TETAP', 'PENDATANG'])) {

            // Dapatkan anggota keluarga yang pernah diganti (yang punya nilai di original_hubungan)
            $anggotaKeluarga = Warga::where('nomor_kk', $warga->nomor_kk)
                                    ->where('id', '!=', $warga->id)
                                    ->whereNotNull('original_hubungan')
                                    ->get();

            foreach ($anggotaKeluarga as $anggota) {
                // Kembalikan ke nilai asli
                $anggota->update([
                    'hubungan_keluarga' => $anggota->original_hubungan,
                    'original_hubungan' => null
                ]);
            }
        }

        // Update data warga dengan mass assignment
        $warga->update($validatedData);
            // Jika warga yang diupdate adalah kepala keluarga (hubungan_keluarga = 1)
        // maka update juga data alamat pada semua warga dengan nomor_kk yang sama
        if ($warga->hubungan_keluarga == 1) {
            Warga::where('nomor_kk', $warga->nomor_kk)
                ->where('id', '!=', $warga->id)
                ->update([
                    'alamat_sekarang' => $validatedData['alamat_sekarang'],
                    'dusun_id' => $validatedData['dusun_id'],
                    'identitas_rt_id' => $validatedData['identitas_rt_id'],
                    'identitas_rw_id' => $validatedData['identitas_rw_id'],
                ]);
        }

         // Jika kependudukan berubah menjadi "TIDAK AKTIF" dan status_dasar adalah MATI, HILANG, atau PINDAH, maka redirect ke view inactive
         if (
            $validatedData['kependudukan'] === 'TIDAK AKTIF' &&
            in_array($validatedData['status_dasar'], ['MATI', 'HILANG', 'PINDAH'])
        ) {
            return redirect()->route('backend.warga.inactive');
        }



        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('backend.warga.index')
                         ->with('success', 'Data warga berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Cari data warga berdasarkan ID, jika tidak ditemukan akan melemparkan ModelNotFoundException
        $warga = Warga::findOrFail($id);

        // Hapus data dari database
        $warga->delete();

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('backend.warga.index')
                         ->with('success', 'Data warga berhasil dihapus.');
    }
    public function getRwByDusun($dusun_id)
    {
        $rw = IdentitasRw::where('dusun_id', $dusun_id)->get();
        return response()->json($rw);
    }

    public function getRtByRw($rw_id)
    {
        $rt = IdentitasRt::where('identitas_rw_id', $rw_id)->get();
        return response()->json($rt);
    }
    public function getFilterRtByRw(Request $request)
    {
        $rts = IdentitasRt::where('identitas_rw_id', $request->rw_id)->get(['id', 'nomor_rt']); // Ambil ID dan Nomor RT saja
        return response()->json($rts);
    }
    public function exportFilteredExcel(Request $request)
    {
        $query = Warga::query();
        // Filter data sesuai request (filter tambahan tetap dipertahankan)
        if ($request->filled('dusun')) {
            $query->where('dusun_id', $request->input('rt'));
        }
        // Filter data sesuai request (filter tambahan tetap dipertahankan)
        if ($request->filled('rt')) {
            $query->where('identitas_rt_id', $request->input('rt'));
        }
        if ($request->filled('rw')) {
            $query->where('identitas_rw_id', $request->input('rw'));
        }
        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->input('jenis_kelamin'));
        }
        if ($request->filled('dusun')) {
            $query->where('dusun_id', $request->input('dusun'));
        }

        // Tambahkan filter khusus: hanya export data dengan status_dasar HIDUP
        // dan kependudukan bernilai TETAP, PENDATANG, atau BELUM MENGISI.
        $query->where('status_dasar', 'HIDUP')
              ->whereIn('kependudukan', ['TETAP','TIDAK TETAP', 'PENDATANG', 'BELUM MENGISI']);

        $filteredData = $query->get();

        // Hitung total LAKI-LAKI dan PEREMPUAN
        $jumlahLaki = $filteredData->where('jenis_kelamin', 'LAKI-LAKI')->count();
        $jumlahPerempuan = $filteredData->where('jenis_kelamin', 'PEREMPUAN')->count();

        // Hitung jumlah KK unik
        $jumlahKK = $filteredData->pluck('nomor_kk')->unique()->count();

        $formattedData = $filteredData->map(function ($item, $index) {
            // Helper: kembalikan "-" jika nilai kosong
            $default = function($value) {
                return (isset($value) && $value !== '') ? $value : '-';
            };

            // Ambil data dari table Dusun menggunakan id dari $item->dusun_id
            $dusunRecord = Dusun::find($item->dusun_id);
            $dusunNo = $dusunRecord ? $dusunRecord->no_dusun : '';

            // Ambil data dari table IdentitasRw
            $rwRecord = IdentitasRw::find($item->identitas_rw_id);
            $rwNo = $rwRecord ? $rwRecord->nomor_rw : '';

            // Ambil data dari table IdentitasRt
            $rtRecord = IdentitasRt::find($item->identitas_rt_id);
            $rtNo = $rtRecord ? $rtRecord->nomor_rt : '';

            // Mapping status_ktp_elektronik
            $statusKtpElekt = $item->status_ktp_elektronik == "1"
                ? "BELUM"
                : ($item->status_ktp_elektronik == "2" ? "KTP-EL" : strtoupper($item->status_ktp_elektronik));

            // Mapping status_rekam sesuai dengan nilainya
            $rekamMapping = [
                "1" => "BELUM WAJIB",
                "2" => "BELUM REKAM",
                "3" => "SUDAH REKAM",
                "4" => "CARD PRINTED",
                "5" => "PRINT READY",
                "6" => "CARD SHIPPED",
                "7" => "SENT FOR CARD PRINTID",
                "8" => "CARD ISSUED"
            ];
            $statusRekam = isset($rekamMapping[$item->status_rekam])
                ? $rekamMapping[$item->status_rekam]
                : strtoupper($item->status_rekam);

            // Mapping hubungan keluarga
            $hubunganMapping = [
                "1"  => "KEPALA KELUARGA",
                "2"  => "SUAMI",
                "3"  => "ISTRI",
                "4"  => "ANAK",
                "5"  => "MENANTU",
                "6"  => "CUCU",
                "7"  => "ORANG TUA",
                "8"  => "MERTUA",
                "9"  => "FAMILI",
                "10" => "PEMBANTU",
                "11" => "LAINNYA"
            ];
            $hubunganKeluarga = isset($hubunganMapping[$item->hubungan_keluarga])
                ? $hubunganMapping[$item->hubungan_keluarga]
                : strtoupper($item->hubungan_keluarga);

            // Mapping untuk field TEMPAT DILAHIRKAN
            $tempatMapping = [
                "1" => "RS/RB",
                "2" => "PUSKESMAS",
                "3" => "POLINDES",
                "4" => "RUMAH",
                "5" => "LAINNYA"
            ];
            $tempatDilahirkan = isset($tempatMapping[$item->tempat_dilahirkan])
                ? $tempatMapping[$item->tempat_dilahirkan]
                : strtoupper($item->tempat_dilahirkan);

            // Mapping untuk field JENIS KELAHIRAN
            $jenisKelahiranMapping = [
                "1" => "TUNGGAL",
                "2" => "KEMBAR 2",
                "3" => "KEMBAR 3",
                "4" => "KEMBAR 4"
            ];
            $jenisKelahiran = isset($jenisKelahiranMapping[$item->jenis_kelahiran])
                ? $jenisKelahiranMapping[$item->jenis_kelahiran]
                : strtoupper($item->jenis_kelahiran);

            // Mapping untuk field PENOLONG KELAHIRAN
            $penolongMapping = [
                "1" => "DOKTER",
                "2" => "BIDAN PERAWAT",
                "3" => "DUKUN",
                "4" => "LAINNYA"
            ];
            $penolongKelahiran = isset($penolongMapping[$item->penolong_kelahiran])
                ? $penolongMapping[$item->penolong_kelahiran]
                : strtoupper($item->penolong_kelahiran);

            // Mapping untuk field PENDIDIKAN DITEMPUH
            $pendidikanDitempuhMapping = [
                "1"  => "BELUM MASUK TK/KELOMPOK BERMAIN",
                "2"  => "SEDANG TK/KELOMPOK BERMAIN",
                "3"  => "TIDAK PERNAH SEKOLAH",
                "4"  => "SEDANG SD/SEDERAJAT",
                "5"  => "TIDAK TAMAT SD/SEDERAJAT",
                "6"  => "SEDANG SLTP/SEDERAJAT",
                "7"  => "SEDANG SLTA/SEDERAJAT",
                "8"  => "SEDANG D-1/SEDERAJAT",
                "9"  => "SEDANG D-2/SEDERAJAT",
                "10" => "SEDANG D-3/SEDERAJAT",
                "11" => "SEDANG S-1/SEDERAJAT",
                "12" => "SEDANG S-2/SEDERAJAT",
                "13" => "SEDANG S-3/SEDERAJAT",
                "14" => "SEDANG SLB A/SEDERAJAT",
                "15" => "SEDANG SLB B/SEDERAJAT",
                "16" => "SEDANG SLB C/SEDERAJAT",
                "17" => "TIDAK DAPAT MEMBACA DAN MENULIS HURUF LATIN/ARAB",
                "18" => "TIDAK SEDANG SEKOLAH"
            ];
            $pendidikanDitempuh = isset($pendidikanDitempuhMapping[$item->pendidikan_ditempuh])
                ? $pendidikanDitempuhMapping[$item->pendidikan_ditempuh]
                : strtoupper($item->pendidikan_ditempuh);

            // Mapping untuk field AKSEPTOR KB
            $akseptorMapping = [
                "1" => "PIL",
                "2" => "IUD",
                "3" => "SUNTIK",
                "4" => "KONDOM",
                "5" => "SUSUK KB",
                "6" => "STERILISASI WANITA",
                "7" => "STERILISASI PRIA",
                "8" => "LAINNYA",
                "9" => "BELUM MENGISI"
            ];
            $akseptorKB = isset($akseptorMapping[$item->akseptor_kb])
                ? $akseptorMapping[$item->akseptor_kb]
                : strtoupper($item->akseptor_kb);

            // Transformasi nilai kependudukan:
            // Jika status_dasar bukan HIDUP, set kependudukan jadi TIDAK AKTIF.
            // Jika status_dasar HIDUP, biarkan nilai aslinya.
            $kependudukan = (strtoupper($item->status_dasar) !== 'HIDUP')
                ? 'TIDAK AKTIF'
                : strtoupper($item->kependudukan);

            return [
                'NO'                     => $default($index + 1),
                'DUSUN ID'               => $default(strtoupper($dusunNo)),
                'IDENTITAS RW ID'        => $default(strtoupper($rwNo)),
                'IDENTITAS RT ID'        => $default(strtoupper($rtNo)),
                'NAMA'                   => $default(strtoupper($item->nama)),
                'NIK'                    => $default('="' .$item->nik . '"'),
                'STATUS KTP ELEKTRONIK'  => $default(strtoupper($statusKtpElekt)),
                'STATUS REKAM'           => $default(strtoupper($statusRekam)),
                'NOMOR KK'               => $default('="' .$item->nomor_kk . '"'),
                'HUBUNGAN KELUARGA'      => $default($hubunganKeluarga),
                'JENIS KELAMIN'          => $default(strtoupper($item->jenis_kelamin)),
                'AGAMA'                  => $default(strtoupper($item->agama)),
                'KEPENDUDUKAN'           => $default($kependudukan),
                'STATUS DASAR'           => $default(strtoupper($item->status_dasar)),
                'NO AKTA'                => $default(strtoupper($item->no_akta)),
                'TEMPAT LAHIR'           => $default(strtoupper($item->tempat_lahir)),
                'TANGGAL LAHIR'          => $default(strtoupper($item->tanggal_lahir)),
                'WAKTU LAHIR'            => $default(strtoupper($item->waktu_lahir)),
                'TEMPAT DILAHIRKAN'      => $default($tempatDilahirkan),
                'JENIS KELAHIRAN'        => $default($jenisKelahiran),
                'ANAK KE'                => $default(strtoupper($item->anak_ke)),
                'PENOLONG KELAHIRAN'     => $default($penolongKelahiran),
                'BERAT LAHIR'            => $default(strtoupper($item->berat_lahir)),
                'PANJANG LAHIR'          => $default(strtoupper($item->panjang_lahir)),
                'PENDIDIKAN'             => $default(strtoupper($item->pendidikan)),
                'PENDIDIKAN DITEMPUH'    => $default($pendidikanDitempuh),
                'PEKERJAAN'              => $default(strtoupper($item->pekerjaan)),
                'KEWARGANEGARAAN'        => $default(strtoupper($item->kewarganegaraan)),
                'NO PASPOR'              => $default(strtoupper($item->no_paspor)),
                'TANGGAL PASPOR'         => $default(strtoupper($item->tanggal_paspor)),
                'NO KITAP KITAS'         => $default(strtoupper($item->no_kitap_kitas)),
                'NIK AYAH' => ($item->nik_ayah != '') ? '="' . $item->nik_ayah . '"' : '0',
                'NAMA AYAH KANDUNG'      => $default(strtoupper($item->nama_ayah_kandung)),
                'NIK IBU'  => ($item->nik_ibu != '')  ? '="' . $item->nik_ibu . '"'  : '0',
                'NAMA IBU KANDUNG'       => $default(strtoupper($item->nama_ibu_kandung)),
                'NO TELEPON'             => $default(strtoupper($item->no_telepon)),
                'ALAMAT SEBELUMNYA'      => $default(strtoupper($item->alamat_sebelumnya)),
                'ALAMAT SEKARANG'        => $default(strtoupper($item->alamat_sekarang)),
                'STATUS'                 => $default(strtoupper($item->status)),
                'NO AKTA PERKAWINAN'     => $default(strtoupper($item->no_akta_perkawinan)),
                'TANGGAL PERKAWINAN'     => $default(strtoupper($item->tanggal_perkawinan)),
                'AKTA PERCERAIAN'        => $default(strtoupper($item->akta_perceraian)),
                'TANGGAL PERCERAIAN'     => $default(strtoupper($item->tanggal_perceraian)),
                'GOL DARAH'              => $default(strtoupper($item->gol_darah)),
                'RIWAYAT CACAT'          => $default(strtoupper($item->riwayat_cacat)),
                'RIWAYAT PENYAKIT'       => $default(strtoupper($item->riwayat_penyakit)),
                'AKSEPTOR KB'            => $default(strtoupper($akseptorKB)),
                'JENIS BANSOS'           => $default(strtoupper($item->jenis_bansos)),
            ];
        });


        // Ambil data untuk header tambahan (hanya jika ada filter RT dan RW)
        $rtData = IdentitasRt::where('id', $request->input('rt'))->first();
        $nomor_rt = $rtData ? "RT {$rtData->nomor_rt}" : 'SEMUA_RT';
        $rwData = IdentitasRw::where('id', $request->input('rw'))->first();
        $nomor_rw = $rwData ? "RW {$rwData->nomor_rw}" : 'SEMUA_RW';
        $nama_ketua_rt = $rtData ? strtoupper($rtData->nama_ketua_rt) : 'SEMUA_WARGA';

        // Tentukan nama file
        if (!$request->filled('rt') && !$request->filled('rw')) {
            // Jika tidak ada filter RT & RW (seluruh data)
            $filename = "DATA WARGA DESA CIKEDOKAN.xlsx";
        } else {
            // Jika difilter per RT (atau RW)
            $filename = strtoupper("{$nomor_rw} - {$nomor_rt} ({$nama_ketua_rt}).xlsx");
        }

        return Excel::download(
            new \App\Exports\WargaExportWithoutChart(
                $formattedData,
                $jumlahLaki,
                $jumlahPerempuan,
                $jumlahKK,
                $nomor_rw,
                $nomor_rt,
                $nama_ketua_rt
            ),
            $filename,
            \Maatwebsite\Excel\Excel::XLSX
        );
    }
    public function cetakPDF($id)
    {
        // Ambil data warga berdasarkan ID yang dipilih, bukan dari session
        $warga = \App\Models\Warga::find($id);

        if (!$warga) {
            return redirect()->back()->with('error', 'Data warga tidak ditemukan.');
        }

        // Update data NIK ayah dan ibu menggunakan model Warga
        $ayah = \App\Models\Warga::where('nama', $warga->nama_ayah_kandung)->first();
        $ibu  = \App\Models\Warga::where('nama', $warga->nama_ibu_kandung)->first();

        $warga->nik_ayah = $ayah ? $ayah->nik : null;
        $warga->nik_ibu  = $ibu ? $ibu->nik : null;

        // Siapkan logo untuk PDF
        $path = public_path('frontend/assets/logo/logo.png');
        if (file_exists($path)) {
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($data);
        } else {
            $base64Logo = null;
        }

        // Generate PDF dengan view yang diinginkan
        $pdf = Pdf::loadView('backend.warga.pdf', compact('warga', 'base64Logo'))
            ->setPaper('A4', 'portrait');

        return $pdf->stream('Biodata_' . $warga->nama . '.pdf');
    }


}
