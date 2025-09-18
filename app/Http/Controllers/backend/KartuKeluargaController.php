<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Warga;
use App\Models\Dusun;
use App\Models\IdentitasRw;
use App\Models\IdentitasRt;
use App\Models\KartuKeluarga;
use Illuminate\Validation\Rule;
use Illuminate\Pagination\LengthAwarePaginator;
use Barryvdh\DomPDF\Facade\Pdf;



class KartuKeluargaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function showTidakAktif(Request $request)
    {
        // Ambil data warga dengan status 'TIDAK AKTIF' dan hanya yang memiliki hubungan_keluarga = 1 (Kepala Keluarga)
        $wargaTidakAktif = Warga::with(['dusun', 'identitasRt', 'identitasRw'])
            ->where('kependudukan', 'TIDAK AKTIF')  // Filter warga dengan status 'TIDAK AKTIF'
            ->where('hubungan_keluarga', 1)  // Hanya Kepala Keluarga
            ->orderBy('dusun_id', 'asc')
            ->orderBy('identitas_rw_id', 'asc')
            ->orderBy('identitas_rt_id', 'asc')
            ->paginate(10);  // Bisa disesuaikan dengan jumlah per halaman yang diinginkan

        return view('backend.kartukeluarga.tidak_aktif', compact('wargaTidakAktif'));
    }

    public function detailtidakaktif($id)
    {
        // Asumsikan $id adalah id dari kepala keluarga
        $kk = Warga::findOrFail($id);
        $nomorKK = $kk->nomor_kk;

        // Ambil anggota keluarga yang memiliki nomor KK yang sama,
        // kecuali data dengan kependudukan "TIDAK AKTIF" dan status_dasar "MATI", "HILANG", atau "PINDAH"
        $anggota = Warga::where('nomor_kk', $nomorKK)
                    ->whereNot(function($query) {
                        $query->where('kependudukan', 'TIDAK AKTIF')
                            ->whereIn('status_dasar', ['MATI', 'HILANG', 'PINDAH']);
                    })
                    ->orderByRaw("FIELD(hubungan_keluarga, 1,2,3,4,5,6,7,8,9,10,11)")
                    ->orderBy('id', 'asc')
                    ->get();

        // Ambil data penduduk yang belum memiliki nomor KK (null atau 0)
        $penduduk = Warga::whereNull('nomor_kk')->orWhere('nomor_kk', 0)->get();

        return view('backend.kartuKeluarga.detailtidakaktif', compact('kk', 'anggota', 'penduduk'));
    }
    public function index(Request $request)
    {
        // Ambil semua warga yang nomor KK-nya NULL atau 0
        $wargaTanpaKK = Warga::whereNull('nomor_kk')
                            ->orWhere('nomor_kk', 0)
                            ->get();

        $warga = Warga::with(['dusun', 'identitasRt', 'identitasRw'])
        ->whereNotNull('nomor_kk') // Hindari nomor_kk yang NULL
        ->where('nomor_kk', '!=', 0) // Hindari nomor_kk yang 0
        ->where('kependudukan', '!=', 'TIDAK AKTIF') // Pastikan kependudukan bukan TIDAK AKTIF
        ->when($request->filled('search'), function($query) use ($request) {
            $search = $request->input('search');
            $query->where('hubungan_keluarga', 1) // Hanya kepala keluarga dalam pencarian
                ->where(function ($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%')
                        ->orWhere('nik', 'like', '%' . $search . '%')
                        ->orWhere('nomor_kk', 'like', '%' . $search . '%')
                        ->orWhere('alamat_sekarang', 'like', '%' . $search . '%');
                });
            })
        ->when($request->filled('rt'), function($query) use ($request) {
            $query->where('identitas_rt_id', $request->input('rt'));
        })
        ->when($request->filled('rw'), function($query) use ($request) {
            $query->where('identitas_rw_id', $request->input('rw'));
        })
        ->when($request->filled('dusun'), function($query) use ($request) {
            $query->where('dusun_id', $request->input('dusun'));
        })
        ->get();

        // Group data warga berdasarkan nomor KK
        $groups = $warga->groupBy('nomor_kk');
        $finalHeads = [];

        foreach ($groups as $nomor_kk => $members) {
            // Prioritas 1: Cari kepala keluarga (hubungan 1) yang aktif
            $activeHead = $members->first(function ($member) {
                return $member->hubungan_keluarga == 1 &&
                       $member->kependudukan !== 'TIDAK AKTIF' &&
                       !in_array($member->status_dasar, ['MATI', 'HILANG', 'PINDAH']);
            });

            if ($activeHead) {
                $activeHead->jumlah_anggota = $members->count();
                // Pastikan tampil sebagai kepala keluarga
                $activeHead->hubungan_keluarga = 1;
                $finalHeads[] = $activeHead;
                continue;
            }

            // Prioritas 2: Cari istri (hubungan 3) yang aktif
            $activeWife = $members->first(function ($member) {
                return $member->hubungan_keluarga == 3 &&
                       $member->kependudukan !== 'TIDAK AKTIF' &&
                       !in_array($member->status_dasar, ['MATI', 'HILANG', 'PINDAH']);
            });

            if ($activeWife) {
                $activeWife->jumlah_anggota = $members->count();
                // Ubah status agar tampil sebagai kepala keluarga
                $activeWife->hubungan_keluarga = 1;
                $finalHeads[] = $activeWife;
                continue;
            }

            // Prioritas 3: Cari anak (hubungan 4) yang aktif, urut berdasarkan tanggal lahir
            $activeChild = $members->filter(function ($member) {
                return $member->hubungan_keluarga == 4 &&
                       $member->kependudukan !== 'TIDAK AKTIF' &&
                       !in_array($member->status_dasar, ['MATI', 'HILANG', 'PINDAH']);
            })->sortBy('tanggal_lahir')->first();

            if ($activeChild) {
                $activeChild->jumlah_anggota = $members->count();
                // Ubah status agar tampil sebagai kepala keluarga
                $activeChild->hubungan_keluarga = 1;
                $finalHeads[] = $activeChild;
                continue;
            }

            // Jika tidak ada satupun anggota yang aktif, ambil data pertama (fallback)
            $fallback = $members->first();
            $fallback->jumlah_anggota = $members->count();
            $finalHeads[] = $fallback;
        }

        // Urutkan kepala keluarga berdasarkan dusun, RW, RT, dan nama (A-Z)
        $finalHeads = collect($finalHeads)
        ->sortBy(function ($item) {
            return [
                // Pastikan mengakses data yang benar, misalnya no_dusun, nomor_rw, nomor_rt
                $item->dusun->no_dusun ?? '',
                $item->identitasRw->nomor_rw ?? '',
                $item->identitasRt->nomor_rt ?? '',
                $item->nama
            ];
        })
        ->values() // Mengatur ulang index array setelah sorting
        ->all();


        // Lakukan paginasi secara manual pada array $finalHeads
        $page    = $request->get('page', 1);
        $perPage = 100;
        $offset  = ($page - 1) * $perPage;
        $paginatedHeads = new \Illuminate\Pagination\LengthAwarePaginator(
            array_slice($finalHeads, $offset, $perPage),
            count($finalHeads),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // Data untuk dropdown filter
        $rts    = IdentitasRt::all();
        $rws    = IdentitasRw::all();
        $dusuns = Dusun::all();

        // Total keluarga dihitung dari jumlah grup nomor KK
        $totalKK = count($groups);

        return view('backend.kartuKeluarga.index', [
            'kk'       => $paginatedHeads,
            'rts'      => $rts,
            'rws'      => $rws,
            'dusuns'   => $dusuns,
            'totalKK'  => $totalKK,
            'wargaTanpaKK' => $wargaTanpaKK
        ]);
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
        return view('backend.kartukeluarga.create',compact('dusun','identitasrw', 'identitasrt','pekerjaanOptions'));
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
                if ($value === '0') {
                    $fail('NIK tidak boleh hanya "0".');
                } elseif (strlen($value) !== 16 || !preg_match('/^\d{16}$/', $value)) {
                    $fail('NIK harus terdiri dari tepat 16 angka.');
                }
            },
            Rule::unique('warga', 'nik'),
        ],
        'status_ktp_elektronik' => 'required|string',
        'status_rekam' => 'required|string',
        'nomor_kk' => [
            'required',
            'string',
            function ($attribute, $value, $fail) {
                if ($value === '0') {
                    $fail('Nomor KK tidak boleh hanya "0".');
                } elseif (strlen($value) !== 16 || !preg_match('/^\d{16}$/', $value)) {
                    $fail('Nomor KK harus terdiri dari tepat 16 angka.');
                }
            }
        ],
        'hubungan_keluarga' => 'required|string',
        'jenis_kelamin' => 'required|string|in:LAKI-LAKI,PEREMPUAN',
        'agama' => 'required|in:ISLAM,KRISTEN,KATHOLIK,HINDU,BUDDHA,KONGHUCU,Kepercayaan Terhadap Tuhan YME / Lainnya,BELUM MENGISI',
        'kependudukan' => 'required|in:TETAP,TIDAK AKTIF,PENDATANG,BELUM MENGISI',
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
        'alamat_sekarang' => 'required|string|max:255',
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
        'alamat_sekarang.required' => 'Alamat sekarang tidak boleh kosong.',
        //STATUS PERKAWINAN
        'status.required' => 'Status tidak boleh kosong.',
        //DATA KESEHATAN
        'gol_darah.required' => 'Golongan darah harus dipilih.',
        'gol_darah.in' => 'Pilihan golongan darah tidak valid.',
        'riwayat_cacat.required' => 'Riwayat cacat harus dipilih.',
        'riwayat_cacat.in' => 'Pilihan riwayat Cacat tidak valid.',
        'riwayat_penyakit.required' => 'Riwayat penyakit harus dipilih.',
        'riwayat_penyakit.in' => 'Pilihan riwayat penyakit tidak valid.',
        'akseptor_kb.required' => 'Akseptor KB harus dipilih.',
        'akseptor_kb.in' => 'Pilihan Akseptor KB tidak valid.',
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
        return redirect()->route('backend.kartukeluarga.index')->with('success', 'Data kartu keluarga berhasil disimpan.');
    }
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Asumsikan $id adalah id dari kepala keluarga
        $kk = Warga::findOrFail($id);
        $nomorKK = $kk->nomor_kk;

        // Ambil anggota keluarga yang memiliki nomor KK yang sama,
        // kecuali data dengan kependudukan "TIDAK AKTIF" dan status_dasar "MATI", "HILANG", atau "PINDAH"
        $anggota = Warga::where('nomor_kk', $nomorKK)
                    ->whereNot(function($query) {
                        $query->where('kependudukan', 'TIDAK AKTIF')
                              ->whereIn('status_dasar', ['MATI', 'HILANG', 'PINDAH']);
                    })
                    ->orderByRaw("FIELD(hubungan_keluarga, 1,2,3,4,5,6,7,8,9,10,11)")
                    ->orderBy('id', 'asc')
                    ->get();

        // Ambil data penduduk yang belum memiliki nomor KK (null atau 0)
        $penduduk = Warga::whereNull('nomor_kk')->orWhere('nomor_kk', 0)->get();

        return view('backend.kartuKeluarga.show', compact('kk', 'anggota', 'penduduk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kartu_keluarga = KartuKeluarga::findOrFail($id);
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

       return view('backend.kartukeluarga.edit', compact('kartu_keluarga', 'dusun', 'identitasrw', 'identitasrt', 'pekerjaanOptions'));
   }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Cari Kepala Keluarga yang akan dinonaktifkan
        $kepalaKeluarga = Warga::findOrFail($id);

        // Ambil nomor KK dari Kepala Keluarga
        $nomor_kk = $kepalaKeluarga->nomor_kk;

        // Update semua anggota keluarga yang memiliki nomor KK yang sama
        // Mengubah kolom 'kependudukan' menjadi 'TIDAK AKTIF'
        Warga::where('nomor_kk', $nomor_kk)->update(['kependudukan' => 'TIDAK AKTIF']);

        // Kembalikan respon dengan pesan sukses
        return redirect()->route('backend.kartukeluarga.index')->with('success', 'Keluarga beserta seluruh anggotanya telah dinonaktifkan.');
    }

    // Menampilkan keluarga yang tidak aktif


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
    public function updateHubungan(Request $request, $id)
    {
        $request->validate([
            'hubungan_keluarga' => ['required', Rule::in([1,2,3,4,5,6,7,8,9,10,11])],
        ]);

        $warga = Warga::findOrFail($id);
        $warga->hubungan_keluarga = $request->input('hubungan_keluarga');
        $warga->save();

        return response()->json(['message' => 'Data berhasil di ubah.'], 200);
    }
    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids');

        if (!is_array($ids) || empty($ids)) {
            return response()->json(['message' => 'Tidak ada data yang dipilih.'], 400);
        }

        try {
            // Ambil data pertama dari id yang dipilih untuk mendapatkan nomor KK acuan.
            $first = \App\Models\Warga::whereIn('id', $ids)->first();
            $nomorKK = $first ? $first->nomor_kk : null;

            // Cek apakah kepala keluarga (hubungan_keluarga = 1) termasuk dalam id yang akan dihapus.
            $deletedHeads = \App\Models\Warga::whereIn('id', $ids)
                ->where('hubungan_keluarga', 1)
                ->get();

            // Lakukan update bulk delete: kosongkan field terkait
            \App\Models\Warga::whereIn('id', $ids)->update([
                'nomor_kk'           => null,
                'alamat_sekarang'    => null,
                'nama_ayah_kandung'  => null,
                'nik_ayah'           => null,
                'nama_ibu_kandung'   => null,
                'nik_ibu'            => null,
            ]);

            // Jika kepala keluarga dihapus, cari anggota baru untuk menjadi kepala
            if ($deletedHeads->count() > 0 && $nomorKK) {
                // Ambil semua anggota yang masih terikat dengan nomor KK tersebut
                $remaining = \App\Models\Warga::where('nomor_kk', $nomorKK)->get();

                // Prioritas: cari anggota dengan hubungan 3 (misalnya istri)
                $newHead = $remaining->firstWhere('hubungan_keluarga', 3);

                // Jika tidak ada, cari anggota dengan hubungan 4 (misalnya anak)
                if (!$newHead) {
                    $newHead = $remaining->firstWhere('hubungan_keluarga', 4);
                }

                if ($newHead) {
                    // Update agar anggota baru ini menjadi kepala keluarga
                    $newHead->hubungan_keluarga = 1;
                    $newHead->save();
                    // Redirect ke halaman detail kartu keluarga dengan anggota baru sebagai kepala
                    return response()->json([
                        'message'  => 'Data berhasil dihapus dan kepala keluarga telah diubah.',
                        'redirect' => route('backend.kartukeluarga.show', $newHead->id)
                    ], 200);
                }
            }

            // Jika tidak ada anggota yang tersisa (remainingCount == 0)
            if ($nomorKK) {
                $remainingCount = \App\Models\Warga::where('nomor_kk', $nomorKK)->count();
                if ($remainingCount == 0) {
                    return response()->json([
                        'message'  => 'Semua anggota keluarga telah dihapus.',
                        'redirect' => route('backend.kartukeluarga.index')
                    ], 200);
                }
            }

            // Jika masih ada anggota yang tersisa dan tidak terjadi perubahan kepala,
            // kembalikan response tanpa redirect (client akan melakukan reload)
            return response()->json(['message' => 'Data berhasil dihapus dari anggota keluarga.'], 200);
        } catch (\Exception $e) {
            \Log::error("Bulk delete error: " . $e->getMessage());
            return response()->json(['message' => 'Terjadi kesalahan saat menghapus data.'], 500);
        }
    }

    public function tambahAnggota(Request $request, $id)
    {
        try {
            // Validasi input
            $request->validate([
                'penduduk_id' => 'required|exists:warga,id',
                'hubungan_keluarga' => 'required|in:1,2,3,4,5,6,7,8,9,10,11',
            ]);

            // Ambil data keluarga acuan dari tabel warga (misalnya data kepala keluarga)
            $kk = Warga::findOrFail($id);
            $nomorKK = $kk->nomor_kk; // nilai nomor KK yang akan dipakai

            // Ambil data penduduk yang akan ditambahkan (yang belum memiliki nomor KK)
            $warga = Warga::findOrFail($request->penduduk_id);

            // Pastikan penduduk tersebut belum memiliki nomor KK (null atau 0)
            if ($warga->nomor_kk !== null && $warga->nomor_kk != 0) {
                return response()->json(['message' => 'Penduduk sudah memiliki nomor KK.'], 400);
            }

            // Update data dasar anggota: nomor KK dan hubungan keluarga
            $warga->nomor_kk = $nomorKK;
            $warga->hubungan_keluarga = $request->hubungan_keluarga;

            // Jika anggota yang ditambahkan adalah Anak (hubungan = 4), maka update juga data keluarga lainnya:
            if ($request->hubungan_keluarga == 4) {
                // Update data lokasi dan alamat sesuai keluarga acuan
                $warga->dusun_id = $kk->dusun_id;
                $warga->identitas_rw_id = $kk->identitas_rw_id;
                $warga->identitas_rt_id = $kk->identitas_rt_id;
                $warga->alamat_sekarang = $kk->alamat_sekarang;

                // Ambil data ayah (hubungan 1) dan ibu (hubungan 3) dari keluarga acuan
                $ayah = Warga::where('nomor_kk', $nomorKK)
                            ->where('hubungan_keluarga', 1)
                            ->first();
                $ibu = Warga::where('nomor_kk', $nomorKK)
                            ->where('hubungan_keluarga', 3)
                            ->first();

                $warga->nama_ayah_kandung = $ayah ? $ayah->nama : null;
                $warga->nik_ayah = $ayah ? $ayah->nik : 0;
                $warga->nama_ibu_kandung = $ibu ? $ibu->nama : null;
                $warga->nik_ibu = $ibu ? $ibu->nik : 0;
            }

            $warga->save();

            // Siapkan data response (ubah sesuai kebutuhan)
            $response = [
                'id' => $warga->id,
                'nik' => $warga->nik,
                'nama' => $warga->nama,
                'tanggal_lahir' => $warga->tanggal_lahir ? \Carbon\Carbon::parse($warga->tanggal_lahir)->format('d-m-Y') : '',
                'jenis_kelamin' => $warga->jenis_kelamin,
                'hubungan_keluarga' => $warga->hubungan_keluarga,
                // Hitung urutan anggota berdasarkan jumlah warga dengan nomor KK yang sama
                'urut' => Warga::where('nomor_kk', $nomorKK)->count()
            ];

            return response()->json($response, 200);
        } catch (\Exception $e) {
            \Log::error("Error in tambahAnggota: " . $e->getMessage());
            return response()->json(['message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }
    public function detail($id)
    {
        // Misalnya $id adalah id kepala keluarga, ambil data keluarga acuan
        $kk = Warga::findOrFail($id);
        // Ambil anggota keluarga berdasarkan nomor KK
        $anggota = Warga::where('nomor_kk', $kk->nomor_kk)
                ->orderByRaw("FIELD(hubungan_keluarga, 1,2,3,4,5,6,7,8,9,10,11)")
                ->orderBy('id', 'asc')
                ->get();

        // Jika ada data alamat, dusun, RW, dan RT, pastikan sudah ter-relasi dengan model $kk
        return view('backend.kartuKeluarga.detail', compact('kk', 'anggota'));
    }

    public function cetakKK($id)
    {
        $kk = Warga::findOrFail($id);
        // Mengambil anggota keluarga dan mengurutkan berdasarkan hubungan keluarga (1 = Kepala Keluarga, 2 = Suami, dll.)
        $anggota = Warga::where('nomor_kk', $kk->nomor_kk)
                        ->orderByRaw("FIELD(hubungan_keluarga, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11)") // Mengurutkan sesuai urutan hubungan keluarga
                        ->get();

        $pdf = PDF::loadView('backend.kartuKeluarga.pdf', compact('kk', 'anggota'));
        return $pdf->stream('kartu-keluarga.pdf');
    }

    public function storekkbaru(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'kepala_keluarga_id' => 'required|exists:warga,id', // Validasi bahwa ID kepala keluarga ada di tabel warga
            'nomor_kk' => 'required|numeric', // Validasi nomor KK
        ]);

        // Ambil data kepala keluarga yang dipilih
        $kepalaKeluarga = Warga::find($validatedData['kepala_keluarga_id']);

        // Perbarui nomor KK dan hubungan keluarga
        $kepalaKeluarga->nomor_kk = $validatedData['nomor_kk'];
        $kepalaKeluarga->hubungan_keluarga = 1; // Set hubungan keluarga menjadi Kepala Keluarga
        $kepalaKeluarga->save(); // Simpan perubahan

        // Redirect atau kembali dengan pesan sukses
        return redirect()->route('backend.kartukeluarga.index')
                        ->with('success', 'KK baru berhasil ditambahkan');
    }


}