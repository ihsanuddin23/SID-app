<?php
namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Surat;
use App\Models\SuratPindahPenduduk;
use App\Models\SuratKurangMampu;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Pemerintah;
use Carbon\Carbon;
use App\Models\Warga;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class SuratController extends Controller
{
    public function index()
    {
        // Ambil data dari kedua model
        $suratCounts = Surat::with('warga', 'pemerintah')->get();
        $suratPindahCounts = SuratPindahPenduduk::with('warga', 'pemerintah')->get();

        // Gabungkan kedua koleksi menjadi satu
        $allSurat = $suratCounts->concat($suratPindahCounts);

        // Urutkan berdasarkan created_at secara menurun (terbaru di atas)
        $allSurat = $allSurat->sortByDesc('created_at');

        // Mengubah koleksi menjadi array agar bisa diberikan nomor urut
        $allSurat = $allSurat->values();

        return view('backend.surat.index', compact('allSurat'));
    }

    public function showSuratDetails($warga_id)
    {
        // Menampilkan semua surat yang dibuat oleh warga tertentu
        $surats = Surat::where('warga_id', $warga_id)->get();

        // Ambil nama pemerintah dan tanggal tandatangan untuk setiap surat
        foreach ($surats as $surat) {
            // Ambil nama pemerintah dari surat (ditandatangani oleh)
            $surat->ditandatangani_oleh = Pemerintah::find($surat->nama_pemerintah)->nama ?? 'Tidak Diketahui';

            // Tentukan tanggal tandatangan (tanggal saat surat dibuat)
            $surat->tanggal_tandatangan = Carbon::parse($surat->created_at)->locale('id')->isoFormat('dddd, D MMMM YYYY HH:mm:ss');
        }

        // Kirim data surat ke view
        return view('backend.surat.details', compact('surats'));
    }

    public function downloadSurat($warga_id, $nomor_surat)
    {
        // Cek apakah surat ini berasal dari model Surat atau SuratPindahPenduduk
        $surat = Surat::where('nomor_surat', $nomor_surat)
                      ->where('warga_id', $warga_id)
                      ->first();

        if (!$surat) {
            // Jika tidak ditemukan di model Surat, coba cari di SuratPindahPenduduk
            $surat = SuratPindahPenduduk::where('nomor_surat', $nomor_surat)
                                        ->where('warga_id', $warga_id)
                                        ->firstOrFail();
        }

        // Ambil data warga terkait surat ini
        $warga = $surat->warga;

        // Ambil jabatan dari pemerintahan terkait
        $jabatan = Pemerintah::find($surat->nama_pemerintah)->jabatan ?? 'Tidak Diketahui';
        $nama_pemerintah = Pemerintah::find($surat->nama_pemerintah)->nama ?? 'Tidak Diketahui';

        // LOGO KE BASE64
        $logoLocations = [
            public_path('frontend/assets/logo/logo.png'),
            public_path('assets/logo/logo.png'),
            public_path('img/logo.png'),
            public_path('images/logo.png'),
            public_path('logo.png')
        ];

        $base64Logo = null;
        foreach ($logoLocations as $path) {
            if (file_exists($path)) {
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data = file_get_contents($path);
                $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($data);
                break;
            }
        }

        // Format alamat lengkap warga
        $alamatLengkap = $warga->alamat_sekarang;

        if ($warga->dusun) {
            $alamatLengkap .= ' DUSUN ' . $warga->dusun->no_dusun;
        }

        if ($warga->identitasRt) {
            $alamatLengkap .= ' RT ' . $warga->identitasRt->nomor_rt;
        }

        if ($warga->identitasRw) {
            $alamatLengkap .= ' / RW ' . $warga->identitasRw->nomor_rw;
        }

        $alamatLengkap .= ', Desa Cikedokan, Kecamatan Cikarang Barat, Kabupaten Bekasi';

        if ($request->rt_tujuan) {
            $alamatTujuan .= 'RT ' . $request->rt_tujuan . ', ';
        }

        if ($request->rw_tujuan) {
            $alamatTujuan .= 'RW ' . $request->rw_tujuan . ', ';
        }

        if ($request->dusun_tujuan) {
            $alamatTujuan .= 'DUSUN ' . $request->dusun_tujuan . ', ';
        }

        if ($request->desa_tujuan) {
            $alamatTujuan .= 'Desa ' . $request->desa_tujuan . ', ';
        }

        if ($request->kecamatan_tujuan) {
            $alamatTujuan .= 'Kecamatan ' . $request->kecamatan_tujuan . ', ';
        }

        if ($request->kabupaten_tujuan) {
            $alamatTujuan .= 'Kabupaten ' . $request->kabupaten_tujuan . ', ';
        }

        if ($request->provinsi_tujuan) {
            $alamatTujuan .= 'Provinsi ' . $request->provinsi_tujuan;
        }

        // Remove the trailing comma and space if present
        $alamatTujuan = rtrim($alamatTujuan, ', ');

        // If there's no address data, leave the address as is (empty), do not add a placeholder
        if (empty($alamatTujuan)) {
            $alamatTujuan = 'Alamat tujuan tidak lengkap'; // Optional, can be omitted if not needed
        }

        // Mendapatkan data pengikut
        $pengikutData = [];
        if (!empty($surat->pengikut)) {
            foreach ($surat->pengikut as $nik) {
                $pengikut = Warga::where('nik', $nik)->first();
                if ($pengikut) {
                    $pengikutData[] = [
                        'nama' => $pengikut->nama,
                        'nik' => $pengikut->nik,
                    ];
                }
            }
        }

        // Jika surat adalah SuratPindahPenduduk
        if ($surat instanceof SuratPindahPenduduk) {
            // Buat PDF untuk SuratPindahPenduduk (Keterangan Pindah Penduduk)
            $pdf = PDF::loadView('frontend.layanan-mandiri.keteranganpindahpenduduk.surat_pdf', [
                'base64Logo' => $base64Logo,
                'newNomor' => $surat->nomor_surat,
                'nama' => $surat->nama,
                'nik' => $surat->warga->nik,
                'tempat_lahir' => $surat->tempat_lahir,
                'tanggal_lahir' => $surat->tanggal_lahir,
                'alamat_sekarang' => $alamatLengkap,
                'pendidikan' => $surat->pendidikan,
                'kewarganegaraan' => $surat->kewarganegaraan,
                'agama' => $surat->agama,
                'keterangan' => $surat->keterangan,
                'jabatan' => $surat->jabatan,
                'nama_pemerintah' => $nama_pemerintah,
                'nomor_kk' => $warga->nomor_kk ?? '-',
                'jenis_kelamin' => $warga->jenis_kelamin ?? 'Perempuan',
                'pekerjaan' => $warga->pekerjaan ?? 'Belum/Tidak Bekerja',
                'alamat_tujuan' => $alamatTujuan,
                'tanggal_pindah' => $surat->tanggal_pindah ?? '-',
                'pengikut' => $pengikutData,
            ]);

            // Membuat nama file untuk SuratPindahPenduduk
            $fileName = 'surat_keterangan_pindah_penduduk_' . str_replace(' ', '_', strtolower($warga->nama)) . '.pdf';
        } else {
            // Buat PDF untuk Surat biasa (Keterangan Pengantar)
            $pdf = Pdf::loadView('frontend.layanan-mandiri.suratpengantar.surat_pdf', [
                'surat' => $surat,
                'nama' => $surat->nama,
                'jabatan' => $jabatan,
                'base64Logo' => $base64Logo,
                'nama_pemerintah' => $nama_pemerintah,
                'newNomor' => $surat->nomor_surat,
                'tempat_lahir' => $surat->tempat_lahir,
                'nik' => $warga->nik,
                'alamat_sekarang' => $alamatLengkap,
                'keperluan' => $surat->keperluan,
                'tanggal_lahir' => $surat->tanggal_lahir,
                'kewarganegaraan' => $surat->kewarganegaraan,
                'agama' => $surat->agama,
                'tgl_mulai' => $surat->tgl_mulai,
                'tgl_berakhir' => $surat->tgl_berakhir,
                'nomor_kk' => $warga->nomor_kk,
            ]);

            // Membuat nama file untuk Surat biasa
            $fileName = 'surat_keterangan_pengantar_' . str_replace(' ', '_', strtolower($warga->nama)) . '.pdf';
        }

        // Mengirimkan PDF ke browser dengan nama file yang sudah disesuaikan
        return $pdf->download($fileName);
    }
    public function cetak_surat()
    {
        return view('backend.surat.cetaksurat');
    }
    public function suratpengantar(Request $request)
    {
        $wargaDetails = Warga::with(['dusun', 'identitasRt', 'identitasRw'])
        ->where('kependudukan', '!=', 'TIDAK AKTIF')
        ->whereNotIn('status_dasar', ['PINDAH', 'HILANG', 'MATI'])
        ->whereNotNull('dusun_id') // Menambahkan filter untuk memastikan dusun_id tidak null
        ->whereNotNull('identitas_rw_id') // Menambahkan filter untuk memastikan identitas_rw_id tidak null
        ->whereNotNull('identitas_rt_id') // Menambahkan filter untuk memastikan identitas_rt_id tidak null
        ->get();

        // Mengambil semua data pemerintah
        $pemerintah = Pemerintah::all();

        // Mengambil nomor surat terakhir yang dibuat oleh semua warga
        $lastSurat = Surat::orderBy('nomor_surat', 'desc')->first();

        // Menentukan nomor surat yang baru
        $newNomor = '001'; // Default jika belum ada surat
        if ($lastSurat) {
            // Mengambil nomor surat terakhir
            $lastNomor = (int) substr($lastSurat->nomor_surat, 0, 3); // Ambil 3 digit pertama
            $newNomor = str_pad($lastNomor + 1, 3, '0', STR_PAD_LEFT); // Menambah 1 pada nomor surat dan padding dengan 0
        }

        return view('backend.surat.suratpengantar.create', compact('pemerintah', 'newNomor', 'lastSurat','wargaDetails'));
    }

    public function storesuratpengantar(Request $request)
    {

        // Validasi inputan dari form
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'alamat_sekarang' => 'required|string',
            'pendidikan' => 'required|string',
            'kewarganegaraan' => 'required|string',
            'agama' => 'required|string',
            'keperluan' => 'required|string|max:150',
            'keterangan' => 'nullable|string',
            'tgl_mulai' => 'required|date',
            'tgl_berakhir' => 'required|date',
            'nama_pemerintah' => 'required|exists:pemerintah,id',
            'jabatan' => 'required|string|max:255',
            'dusun_id' => 'required|exists:dusun,id',
            'identitas_rt_id' => 'required|exists:identitas_rt,id',
            'identitas_rw_id' => 'required|exists:identitas_rw,id',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.string' => 'Nama harus berupa teks.',
            'nama.max' => 'Nama tidak boleh lebih dari 255 karakter.',

            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tempat_lahir.string' => 'Tempat lahir harus berupa teks.',
            'tempat_lahir.max' => 'Tempat lahir tidak boleh lebih dari 255 karakter.',

            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Tanggal lahir harus berupa format tanggal yang valid.',

            'alamat_sekarang.required' => 'Alamat sekarang wajib diisi.',
            'alamat_sekarang.string' => 'Alamat sekarang harus berupa teks.',

            'pendidikan.required' => 'Pendidikan wajib diisi.',
            'pendidikan.string' => 'Pendidikan harus berupa teks.',

            'kewarganegaraan.required' => 'Kewarganegaraan wajib diisi.',
            'kewarganegaraan.string' => 'Kewarganegaraan harus berupa teks.',

            'agama.required' => 'Agama wajib diisi.',
            'agama.string' => 'Agama harus berupa teks.',

            'keperluan.required' => 'Keperluan wajib diisi.',
            'keperluan.string' => 'Keperluan harus berupa teks.',
            'keperluan.max' => 'Keperluan tidak boleh lebih dari 150 karakter.',

            'keterangan.string' => 'Keterangan harus berupa teks.',

            'tgl_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tgl_mulai.date' => 'Tanggal mulai harus berupa format tanggal yang valid.',

            'tgl_berakhir.required' => 'Tanggal berakhir wajib diisi.',
            'tgl_berakhir.date' => 'Tanggal berakhir harus berupa format tanggal yang valid.',

            'nama_pemerintah.required' => 'Nama pemerintah wajib dipilih.',
            'nama_pemerintah.exists' => 'Nama pemerintah yang dipilih tidak valid.',

            'jabatan.required' => 'Jabatan wajib diisi.',
            'jabatan.string' => 'Jabatan harus berupa teks.',
            'jabatan.max' => 'Jabatan tidak boleh lebih dari 255 karakter.',

            'dusun_id.required' => 'Dusun wajib dipilih.',
            'dusun_id.exists' => 'Dusun yang dipilih tidak valid.',

            'identitas_rt_id.required' => 'RT wajib dipilih.',
            'identitas_rt_id.exists' => 'RT yang dipilih tidak valid.',

            'identitas_rw_id.required' => 'RW wajib dipilih.',
            'identitas_rw_id.exists' => 'RW yang dipilih tidak valid.',
        ]);

        // Mengambil data warga berdasarkan ID yang dikirim dari form
        $warga = Warga::find($request->warga_id);

        if (!$warga) {
            return redirect()->back()->with('error', 'Warga tidak ditemukan.');
        }

        // Menyusun alamat lengkap dengan format yang diinginkan
        $alamatLengkap = $warga->alamat_sekarang;

        if ($warga->dusun) {
            $alamatLengkap .= ' DUSUN ' . $warga->dusun->no_dusun;
        }

        if ($warga->identitasRt) {
            $alamatLengkap .= ' RT ' . $warga->identitasRt->nomor_rt;
        }

        if ($warga->identitasRw) {
            $alamatLengkap .= ' / RW ' . $warga->identitasRw->nomor_rw;
        }

        // Menambahkan lokasi Desa, Kecamatan, Kabupaten
        $alamatLengkap .= ', Desa Cikedokan, Kecamatan Cikarang Barat, Kabupaten Bekasi';

        // Cek apakah ada surat sebelumnya yang dibuat, dan ambil nomor surat terakhir dari semua warga
        $lastSurat = Surat::orderBy('nomor_surat', 'desc')->first();

        // Jika tidak ada surat sebelumnya, mulai dari '001'
        $newNomor = '001';

        // Jika ada surat sebelumnya, buat nomor surat berikutnya
        if ($lastSurat) {
            $lastNomor = (int) substr($lastSurat->nomor_surat, 0, 3); // Ambil 3 digit pertama (nomor surat)
            $newNomor = str_pad($lastNomor + 1, 3, '0', STR_PAD_LEFT); // Tambahkan 1, dan pad dengan 0 jika perlu
        }

        // PERBAIKAN LOGO: Coba beberapa lokasi logo
        $logoLocations = [
            public_path('frontend/assets/logo/logo.png'),
            public_path('assets/logo/logo.png'),
            public_path('img/logo.png'),
            public_path('images/logo.png'),
            public_path('logo.png')
        ];

        $base64Logo = null;
        foreach ($logoLocations as $path) {
            if (file_exists($path)) {
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data = file_get_contents($path);
                $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($data);
                break; // Keluar dari loop jika logo ditemukan
            }
        }

        // Jika logo masih null, tambahkan log untuk debugging
        if ($base64Logo === null) {
            \Log::warning('Logo tidak ditemukan di lokasi yang dicari');
        }

        // Simpan data ke database, termasuk warga_id
        $surat = Surat::create([
            'nomor_surat' => $newNomor,
            'nama' => $request->nama,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat_sekarang' => $warga->alamat_sekarang,
            'pendidikan' => $request->pendidikan,
            'kewarganegaraan' => $request->kewarganegaraan,
            'agama' => $request->agama,
            'keperluan' => $request->keperluan,
            'keterangan' => $request->keterangan,
            'tgl_mulai' => $request->tgl_mulai,
            'tgl_berakhir' => $request->tgl_berakhir,
            'nama_pemerintah' => $request->nama_pemerintah,
            'jabatan' => $request->jabatan,
            'dusun_id' => $request->dusun_id,
            'identitas_rt_id' => $request->identitas_rt_id,
            'identitas_rw_id' => $request->identitas_rw_id,
            'warga_id' => $warga->id,
            'jenis_surat' => 'Keterangan Pengantar',
        ]);

        // Kirim semua data yang diperlukan untuk PDF
        $pdf = PDF::loadView('frontend.layanan-mandiri.suratpengantar.surat_pdf', [
            'base64Logo' => $base64Logo,
            'newNomor' => $newNomor,
            'nama' => $request->nama,
            'nik' => $request->nik,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat_sekarang' => $alamatLengkap,
            'pendidikan' => $request->pendidikan,
            'kewarganegaraan' => $request->kewarganegaraan,
            'agama' => $request->agama,
            'keperluan' => $request->keperluan,
            'keterangan' => $request->keterangan,
            'tgl_mulai' => $request->tgl_mulai,
            'tgl_berakhir' => $request->tgl_berakhir,
            'jabatan' => $request->jabatan,
            'nama_pemerintah' => Pemerintah::find($request->nama_pemerintah)->nama ?? '-',

            // DARI TABEL WARGA
            'gol_darah' => $warga->gol_darah ?? 'Tidak Tahu',
            'nomor_kk' => $warga->nomor_kk ?? '-',
            'jenis_kelamin' => $warga->jenis_kelamin ?? 'Perempuan',
            'pekerjaan' => $warga->pekerjaan ?? 'Belum/Tidak Bekerja',
        ]);

        // Menyimpan PDF ke direktori
        $pdf->save(storage_path('app/public/surats/' . $newNomor . '.pdf'));

        // Mengirimkan PDF ke browser
        return $pdf->download('surat_keterangan_pengantar_' . Str::slug($request->nama, '_') . '.pdf');
    }

    public function suratketeranganpindahpenduduk(Request $request)
    {
        $wargaDetails = Warga::with(['dusun', 'identitasRt', 'identitasRw'])
        ->where('kependudukan', '!=', 'TIDAK AKTIF')
        ->whereNotIn('status_dasar', ['PINDAH', 'HILANG', 'MATI'])
        ->whereNotNull('dusun_id') // Menambahkan filter untuk memastikan dusun_id tidak null
        ->whereNotNull('identitas_rw_id') // Menambahkan filter untuk memastikan identitas_rw_id tidak null
        ->whereNotNull('identitas_rt_id') // Menambahkan filter untuk memastikan identitas_rt_id tidak null
        ->get();

        $pengikut = collect();

        if ($request->has('warga_id') && $request->input('warga_id')) {
            // Ambil warga berdasarkan ID yang dipilih
            $selectedWarga = Warga::find($request->input('warga_id'));

            if ($selectedWarga) {
                // Ambil pengikut yang memiliki nomor_kk yang sama dengan warga yang dipilih
                $pengikut = Warga::where('nomor_kk', $selectedWarga->nomor_kk)
                                 ->orderBy('hubungan_keluarga')
                                 ->get();

                // Menghitung umur untuk setiap pengikut
                foreach ($pengikut as $anggota) {
                    $anggota->umur = Carbon::parse($anggota->tanggal_lahir)->age; // Menghitung umur berdasarkan tanggal_lahir
                    $anggota->ktp_berlaku = 'Seumur Hidup'; // Mengatur KTP Berlaku menjadi Seumur Hidup
                }
            } else {
                // Jika warga_id tidak valid atau warga tidak ditemukan
                return response()->json([
                    'error' => 'Warga tidak ditemukan.'
                ], 400); // Mengembalikan error jika warga tidak ditemukan
            }
        }

        // Cek apakah request adalah AJAX dan kembalikan response JSON
        if ($request->ajax()) {
            return response()->json([
                'pengikut' => $pengikut,
                'selected_nama' => $selectedWarga ? $selectedWarga->nama : null // Kirimkan Nama yang dipilih
            ]);
        }

        // Mengambil semua data pemerintah
        $pemerintah = Pemerintah::all();

        // Mengambil nomor surat terakhir yang dibuat oleh semua warga
        $lastSurat = SuratPindahPenduduk::orderBy('nomor_surat', 'desc')->first();

        // Menentukan nomor surat yang baru
        $newNomor = '001'; // Default jika belum ada surat
        if ($lastSurat) {
        // Mengambil nomor surat terakhir dan memprosesnya
        // Pastikan hanya mengambil 3 digit angka dari nomor_surat
        $lastNomor = (int) substr($lastSurat->nomor_surat, 0, 3); // Ambil 3 digit pertama dari nomor surat
        $newNomor = str_pad($lastNomor + 1, 3, '0', STR_PAD_LEFT); // Menambah 1 pada nomor surat dan format 3 digit
        }

        // Menghitung umur untuk setiap pengikut
        foreach ($pengikut as $anggota) {
        $anggota->umur = Carbon::parse($anggota->tanggal_lahir)->age; // Menghitung umur berdasarkan tanggal_lahir
        $anggota->ktp_berlaku = 'Seumur Hidup'; // Mengatur KTP Berlaku menjadi Seumur Hidup
        }
        // Cek apakah request adalah AJAX dan kembalikan response JSON
        if ($request->ajax()) {
            return response()->json([
                'pengikut' => $pengikut,
                'selected_nama' => $wargaDetails->nama // Kirimkan Nama yang dipilih
            ]);
        }
        return view('backend.surat.suratpindahpenduduk.create', compact('wargaDetails', 'pemerintah', 'newNomor', 'lastSurat','pengikut'));
    }
    public function storesuratketeranganpindahpenduduk(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'alamat_sekarang' => 'required|string',
            'pendidikan' => 'required|string',
            'kewarganegaraan' => 'required|string',
            'agama' => 'required|string',
            'keterangan' => 'nullable|string',
            'nama_pemerintah' => 'required|exists:pemerintah,id',
            'jabatan' => 'required|string|max:255',
            'dusun_id' => 'required|exists:dusun,id',
            'identitas_rt_id' => 'required|exists:identitas_rt,id',
            'identitas_rw_id' => 'required|exists:identitas_rw,id',
            'telepon_pemohon' => 'nullable|string|regex:/^[0-9]+$/',
            'alasan_pindah' => 'nullable|string',
            'klasifikasi_pindah' => 'nullable|integer',
            'alamat_tujuan' => 'nullable|string',
            'rt_tujuan' => 'nullable|string',
            'rw_tujuan' => 'nullable|string',
            'dusun_tujuan' => 'nullable|string',
            'desa_tujuan' => 'nullable|string',
            'kecamatan_tujuan' => 'nullable|string',
            'kabupaten_tujuan' => 'nullable|string',
            'provinsi_tujuan' => 'nullable|string',
            'kode_pos_tujuan' => 'nullable|string',
            'telepon_tujuan' => 'nullable|string',
            'jenis_kepindahan' => 'nullable|integer',
            'status_kk_tidak_pindah' => 'nullable|integer',
            'status_kk_pindah' => 'nullable|integer',
            'pengikut' => 'nullable|array',
            'pengikut.*' => 'string|exists:warga,nik',
            'tanggal_pindah' => 'nullable|date',
        ], [
            'nama.required' => 'Nama harus diisi.',
            'nama.string' => 'Nama harus berupa teks.',
            'nama.max' => 'Nama tidak boleh lebih dari 255 karakter.',
            'tempat_lahir.required' => 'Tempat lahir harus diisi.',
            'tempat_lahir.string' => 'Tempat lahir harus berupa teks.',
            'tempat_lahir.max' => 'Tempat lahir tidak boleh lebih dari 255 karakter.',
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi.',
            'tanggal_lahir.date' => 'Tanggal lahir harus berupa tanggal yang valid.',
            'alamat_sekarang.required' => 'Alamat sekarang harus diisi.',
            'alamat_sekarang.string' => 'Alamat sekarang harus berupa teks.',
            'pendidikan.required' => 'Pendidikan harus diisi.',
            'pendidikan.string' => 'Pendidikan harus berupa teks.',
            'kewarganegaraan.required' => 'Kewarganegaraan harus diisi.',
            'kewarganegaraan.string' => 'Kewarganegaraan harus berupa teks.',
            'agama.required' => 'Agama harus diisi.',
            'agama.string' => 'Agama harus berupa teks.',
            'keterangan.string' => 'Keterangan harus berupa teks.',
            'nama_pemerintah.required' => 'Nama pemerintah harus diisi.',
            'nama_pemerintah.exists' => 'Nama pemerintah tidak ditemukan.',
            'jabatan.required' => 'Jabatan harus diisi.',
            'jabatan.string' => 'Jabatan harus berupa teks.',
            'jabatan.max' => 'Jabatan tidak boleh lebih dari 255 karakter.',
            'dusun_id.required' => 'Dusun harus diisi.',
            'dusun_id.exists' => 'Dusun tidak ditemukan.',
            'identitas_rt_id.required' => 'Identitas RT harus diisi.',
            'identitas_rt_id.exists' => 'Identitas RT tidak ditemukan.',
            'identitas_rw_id.required' => 'Identitas RW harus diisi.',
            'identitas_rw_id.exists' => 'Identitas RW tidak ditemukan.',
            'telepon_pemohon.regex' => 'Telepon pemohon harus berupa angka.',
            'alasan_pindah.string' => 'Alasan pindah harus berupa teks.',
            'klasifikasi_pindah.integer' => 'Klasifikasi pindah harus berupa angka.',
            'alamat_tujuan.string' => 'Alamat tujuan harus berupa teks.',
            'rt_tujuan.string' => 'RT tujuan harus berupa teks.',
            'rw_tujuan.string' => 'RW tujuan harus berupa teks.',
            'dusun_tujuan.string' => 'Dusun tujuan harus berupa teks.',
            'desa_tujuan.string' => 'Desa tujuan harus berupa teks.',
            'kecamatan_tujuan.string' => 'Kecamatan tujuan harus berupa teks.',
            'kabupaten_tujuan.string' => 'Kabupaten tujuan harus berupa teks.',
            'provinsi_tujuan.string' => 'Provinsi tujuan harus berupa teks.',
            'kode_pos_tujuan.string' => 'Kode pos tujuan harus berupa teks.',
            'telepon_tujuan.string' => 'Telepon tujuan harus berupa teks.',
            'jenis_kepindahan.integer' => 'Jenis kepindahan harus berupa angka.',
            'status_kk_tidak_pindah.integer' => 'Status KK tidak pindah harus berupa angka.',
            'status_kk_pindah.integer' => 'Status KK pindah harus berupa angka.',
            'pengikut.array' => 'Pengikut harus berupa array.',
            'pengikut.*.string' => 'NIK pengikut harus berupa teks.',
            'pengikut.*.exists' => 'NIK pengikut tidak ditemukan.',
            'tanggal_pindah.date' => 'Tanggal pindah harus berupa tanggal yang valid.',
        ]);

        // Mengambil data warga berdasarkan ID yang dikirim dari form
        $warga = Warga::find($request->warga_id);

        if (!$warga) {
            return redirect()->back()->with('error', 'Warga tidak ditemukan.');
        }

        // Menyusun alamat lengkap dengan format yang diinginkan
        $alamatLengkap = $warga->alamat_sekarang;

        if ($warga->dusun) {
            $alamatLengkap .= ' DUSUN ' . $warga->dusun->no_dusun;
        }

        if ($warga->identitasRt) {
            $alamatLengkap .= ' RT ' . $warga->identitasRt->nomor_rt;
        }

        if ($warga->identitasRw) {
            $alamatLengkap .= ' / RW ' . $warga->identitasRw->nomor_rw;
        }

        // Menambahkan lokasi Desa, Kecamatan, Kabupaten
        $alamatLengkap .= ', Desa Cikedokan, Kecamatan Cikarang Barat, Kabupaten Bekasi';
        // Format the destination address
        $alamatTujuan = '';

        if ($request->rt_tujuan) {
            $alamatTujuan .= 'RT ' . $request->rt_tujuan . ', ';
        }

        if ($request->rw_tujuan) {
            $alamatTujuan .= 'RW ' . $request->rw_tujuan . ', ';
        }

        if ($request->dusun_tujuan) {
            $alamatTujuan .= 'DUSUN ' . $request->dusun_tujuan . ', ';
        }

        if ($request->desa_tujuan) {
            $alamatTujuan .= 'Desa ' . $request->desa_tujuan . ', ';
        }

        if ($request->kecamatan_tujuan) {
            $alamatTujuan .= 'Kecamatan ' . $request->kecamatan_tujuan . ', ';
        }

        if ($request->kabupaten_tujuan) {
            $alamatTujuan .= 'Kabupaten ' . $request->kabupaten_tujuan . ', ';
        }

        if ($request->provinsi_tujuan) {
            $alamatTujuan .= 'Provinsi ' . $request->provinsi_tujuan;
        }

        // Remove the trailing comma and space if present
        $alamatTujuan = rtrim($alamatTujuan, ', ');

        // If there's no address data, leave the address as is (empty), do not add a placeholder
        if (empty($alamatTujuan)) {
            $alamatTujuan = 'Alamat tujuan tidak lengkap'; // Optional, can be omitted if not needed
        }

        // Cek apakah ada surat sebelumnya yang dibuat oleh warga ini, dan ambil nomor surat terakhir
        $lastSurat = SuratPindahPenduduk::orderBy('nomor_surat', 'desc')->first();

        // Jika tidak ada surat sebelumnya, mulai dari '001'
        $newNomor = '001';

        // Jika ada surat sebelumnya, buat nomor surat berikutnya
        if ($lastSurat) {
        $lastNomor = (int) substr($lastSurat->nomor_surat, 0, 3); // Ambil 3 digit pertama (nomor surat)
        $newNomor = str_pad($lastNomor + 1, 3, '0', STR_PAD_LEFT); // Tambahkan 1, dan pad dengan 0 jika perlu
        }

        // Cari logo
        $logoLocations = [
            public_path('frontend/assets/logo/logo.png'),
            public_path('assets/logo/logo.png'),
            public_path('img/logo.png'),
            public_path('images/logo.png'),
            public_path('logo.png')
        ];

        $base64Logo = null;
        foreach ($logoLocations as $path) {
            if (file_exists($path)) {
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data = file_get_contents($path);
                $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($data);
                break;
            }
        }

        if ($base64Logo === null) {
            \Log::warning('Logo tidak ditemukan di lokasi yang dicari');
        }

        // Simpan data surat
        $surat = SuratPindahPenduduk::create([
            'nomor_surat' => $newNomor,
            'nama' => $request->nama,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat_sekarang' => $request->alamat_sekarang,
            'pendidikan' => $request->pendidikan,
            'kewarganegaraan' => $request->kewarganegaraan,
            'agama' => $request->agama,
            'keterangan' => $request->keterangan,
            'nama_pemerintah' => $request->nama_pemerintah,
            'jabatan' => $request->jabatan,
            'dusun_id' => $request->dusun_id,
            'identitas_rt_id' => $request->identitas_rt_id,
            'identitas_rw_id' => $request->identitas_rw_id,
            'telepon_pemohon' => $request->telepon_pemohon,
            'alasan_pindah' => $request->alasan_pindah,
            'klasifikasi_pindah' => $request->klasifikasi_pindah,
            'alamat_tujuan' => $request->alamat_tujuan,
            'rt_tujuan' => $request->rt_tujuan,
            'rw_tujuan' => $request->rw_tujuan,
            'dusun_tujuan' => $request->dusun_tujuan,
            'desa_tujuan' => $request->desa_tujuan,
            'kecamatan_tujuan' => $request->kecamatan_tujuan,
            'kabupaten_tujuan' => $request->kabupaten_tujuan,
            'provinsi_tujuan' => $request->provinsi_tujuan,
            'kode_pos_tujuan' => $request->kode_pos_tujuan,
            'telepon_tujuan' => $request->telepon_tujuan,
            'jenis_kepindahan' => $request->jenis_kepindahan,
            'status_kk_tidak_pindah' => $request->status_kk_tidak_pindah,
            'status_kk_pindah' => $request->status_kk_pindah,
            'pengikut' => $request->pengikut,
            'tanggal_pindah' => $request->tanggal_pindah,
            'warga_id' => $warga->id,
            'jenis_surat' => 'Keterangan Pindah Penduduk',
        ]);


         // Update status pengikut jika ada
        if (!empty($request->pengikut)) {
        foreach ($request->pengikut as $nik) {
            $pengikut = Warga::where('nik', $nik)->first();
            if ($pengikut) {
                $pengikut->update([
                    'kependudukan' => 'TIDAK AKTIF',
                    'status_dasar' => 'PINDAH',
                    'tanggal_peristiwa' => $request->tanggal_pindah,
                    'catatan' => $request->keterangan,
                ]);
            }
        }
        }
        // Mendapatkan nama dan NIK pengikut
        $pengikutData = [];
        if (!empty($request->pengikut)) {
            foreach ($request->pengikut as $nik) {
                $pengikut = Warga::where('nik', $nik)->first();
                if ($pengikut) {
                    $pengikutData[] = [
                        'nama' => $pengikut->nama,
                        'nik' => $pengikut->nik,
                    ];
                }
            }
        }
        // Update keluarga yang tidak ikut pindah berdasarkan status_kk_tidak_pindah
        if ($request->status_kk_tidak_pindah == 2) {
            // Ambil anggota keluarga yang tidak ikut pindah berdasarkan nomor_kk warga
            $wargaDetails->where('nomor_kk', $wargaDetails->nomor_kk)
                ->where('nik', '!=', $wargaDetails->nik) // Jangan ubah data warga yang pindah
                ->update(['nomor_kk' => null]); // Set nomor_kk menjadi null untuk yang tidak pindah
        }

        // Buat PDF
        $pdf = PDF::loadView('frontend.layanan-mandiri.keteranganpindahpenduduk.surat_pdf', [
            'base64Logo' => $base64Logo,
            'newNomor' => $newNomor,
            'nama' => $request->nama,
            'nik' => $request->nik,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat_sekarang' => $alamatLengkap,
            'pendidikan' => $request->pendidikan,
            'kewarganegaraan' => $request->kewarganegaraan,
            'agama' => $request->agama,
            'keterangan' => $request->keterangan,
            'jabatan' => $request->jabatan,
            'nama_pemerintah' => Pemerintah::find($request->nama_pemerintah)->nama ?? '-',
            'nomor_kk' => $wargaDetails->nomor_kk ?? '-',
            'jenis_kelamin' => $wargaDetails->jenis_kelamin ?? 'Perempuan',
            'pekerjaan' => $wargaDetails->pekerjaan ?? 'Belum/Tidak Bekerja',
            'alamat_tujuan' => $alamatTujuan, // Use the formatted destination address
            'tanggal_pindah' => $request->tanggal_pindah ?? '-',
            'pengikut' => $pengikutData,
        ]);

        $pdf->save(storage_path('app/public/surats/' . $newNomor . '.pdf'));
        return $pdf->download('surat_keterangan_pindah_penduduk_' . $request->nama . '.pdf');
    }
    public function getWargaSelect2(Request $request)
    {
        $search = $request->q;
        $page = $request->get('page', 1);
        $limit = 50; // Ambil maksimal 50 data per halaman

        $query = Warga::query();

        // Filter warga berdasarkan status dan kependudukan
        $query->whereIn('kependudukan', ['TETAP', 'TIDAK TETAP', 'PENDATANG', 'BELUM MENGISI'])
            ->where('status_dasar', 'HIDUP');

        // Jika ada pencarian, filter berdasarkan nama atau NIK
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                ->orWhere('nik', 'like', '%' . $search . '%');
            });
        }

        // Paginasi untuk hasil pencarian
        $results = $query->paginate($limit, ['*'], 'page', $page);

        // Muat relasi tambahan (optional) jika diperlukan untuk Select2
        $results->getCollection()->transform(function ($item) {
            $item->load(['identitasRt', 'identitasRw', 'dusun']);
            return $item;
        });

        // Kembalikan data dalam bentuk JSON untuk Select2
        return response()->json([
            'results' => $results->items(),
            'pagination' => [
                'more' => $results->hasMorePages(), // Menandakan jika ada halaman berikutnya
            ],
        ]);
    }
        public function suratketerangankurangmampu(Request $request)
    {
        $wargaDetails = Warga::with(['dusun', 'identitasRt', 'identitasRw'])
        ->where('kependudukan', '!=', 'TIDAK AKTIF')
        ->whereNotIn('status_dasar', ['PINDAH', 'HILANG', 'MATI'])
        ->whereNotNull('dusun_id') // Menambahkan filter untuk memastikan dusun_id tidak null
        ->whereNotNull('identitas_rw_id') // Menambahkan filter untuk memastikan identitas_rw_id tidak null
        ->whereNotNull('identitas_rt_id') // Menambahkan filter untuk memastikan identitas_rt_id tidak null
        ->get();

        // Mengambil semua data pemerintah
        $pemerintah = Pemerintah::all();

        // Mengambil nomor surat terakhir yang dibuat oleh semua warga
        $lastSurat = SuratKurangMampu::orderBy('nomor_surat', 'desc')->first();

        // Menentukan nomor surat yang baru
        $newNomor = '001'; // Default jika belum ada surat
        if ($lastSurat) {
            // Mengambil nomor surat terakhir
            $lastNomor = (int) substr($lastSurat->nomor_surat, 0, 3); // Ambil 3 digit pertama
            $newNomor = str_pad($lastNomor + 1, 3, '0', STR_PAD_LEFT); // Menambah 1 pada nomor surat dan padding dengan 0
        }

        return view('backend.surat.suratkurangmampu.create', compact('pemerintah', 'newNomor', 'lastSurat','wargaDetails'));
    }
        public function storesuratketerangankurangmampu(Request $request)
    {

        // Validasi inputan dari form
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'alamat_sekarang' => 'required|string',
            'pendidikan' => 'required|string',
            'kewarganegaraan' => 'required|string',
            'agama' => 'required|string',
            'keperluan' => 'required|string|max:150',
            'tgl_mulai' => 'required|date',
            'tgl_berakhir' => 'required|date',
            'nama_pemerintah' => 'required|exists:pemerintah,id',
            'jabatan' => 'required|string|max:255',
            'dusun_id' => 'required|exists:dusun,id',
            'identitas_rt_id' => 'required|exists:identitas_rt,id',
            'identitas_rw_id' => 'required|exists:identitas_rw,id',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.string' => 'Nama harus berupa teks.',
            'nama.max' => 'Nama tidak boleh lebih dari 255 karakter.',

            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tempat_lahir.string' => 'Tempat lahir harus berupa teks.',
            'tempat_lahir.max' => 'Tempat lahir tidak boleh lebih dari 255 karakter.',

            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Tanggal lahir harus berupa format tanggal yang valid.',

            'alamat_sekarang.required' => 'Alamat sekarang wajib diisi.',
            'alamat_sekarang.string' => 'Alamat sekarang harus berupa teks.',

            'pendidikan.required' => 'Pendidikan wajib diisi.',
            'pendidikan.string' => 'Pendidikan harus berupa teks.',

            'kewarganegaraan.required' => 'Kewarganegaraan wajib diisi.',
            'kewarganegaraan.string' => 'Kewarganegaraan harus berupa teks.',

            'agama.required' => 'Agama wajib diisi.',
            'agama.string' => 'Agama harus berupa teks.',

            'keperluan.required' => 'Keperluan wajib diisi.',
            'keperluan.string' => 'Keperluan harus berupa teks.',
            'keperluan.max' => 'Keperluan tidak boleh lebih dari 150 karakter.',

            'tgl_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tgl_mulai.date' => 'Tanggal mulai harus berupa format tanggal yang valid.',

            'tgl_berakhir.required' => 'Tanggal berakhir wajib diisi.',
            'tgl_berakhir.date' => 'Tanggal berakhir harus berupa format tanggal yang valid.',

            'nama_pemerintah.required' => 'Nama pemerintah wajib dipilih.',
            'nama_pemerintah.exists' => 'Nama pemerintah yang dipilih tidak valid.',

            'jabatan.required' => 'Jabatan wajib diisi.',
            'jabatan.string' => 'Jabatan harus berupa teks.',
            'jabatan.max' => 'Jabatan tidak boleh lebih dari 255 karakter.',

            'dusun_id.required' => 'Dusun wajib dipilih.',
            'dusun_id.exists' => 'Dusun yang dipilih tidak valid.',

            'identitas_rt_id.required' => 'RT wajib dipilih.',
            'identitas_rt_id.exists' => 'RT yang dipilih tidak valid.',

            'identitas_rw_id.required' => 'RW wajib dipilih.',
            'identitas_rw_id.exists' => 'RW yang dipilih tidak valid.',
        ]);

        // Mengambil data warga berdasarkan ID yang dikirim dari form
        $warga = Warga::find($request->warga_id);

        if (!$warga) {
            return redirect()->back()->with('error', 'Warga tidak ditemukan.');
        }

        // Menyusun alamat lengkap dengan format yang diinginkan
        $alamatLengkap = $warga->alamat_sekarang;

        if ($warga->dusun) {
            $alamatLengkap .= ' DUSUN ' . $warga->dusun->no_dusun;
        }

        if ($warga->identitasRt) {
            $alamatLengkap .= ' RT ' . $warga->identitasRt->nomor_rt;
        }

        if ($warga->identitasRw) {
            $alamatLengkap .= ' / RW ' . $warga->identitasRw->nomor_rw;
        }

        // Menambahkan lokasi Desa, Kecamatan, Kabupaten
        $alamatLengkap .= ', Desa Cikedokan, Kecamatan Cikarang Barat, Kabupaten Bekasi';

        // Cek apakah ada surat sebelumnya yang dibuat, dan ambil nomor surat terakhir dari semua warga
        $lastSurat = SuratKurangMampu::orderBy('nomor_surat', 'desc')->first();

        // Jika tidak ada surat sebelumnya, mulai dari '001'
        $newNomor = '001';

        // Jika ada surat sebelumnya, buat nomor surat berikutnya
        if ($lastSurat) {
            $lastNomor = (int) substr($lastSurat->nomor_surat, 0, 3); // Ambil 3 digit pertama (nomor surat)
            $newNomor = str_pad($lastNomor + 1, 3, '0', STR_PAD_LEFT); // Tambahkan 1, dan pad dengan 0 jika perlu
        }

        // PERBAIKAN LOGO: Coba beberapa lokasi logo
        $logoLocations = [
            public_path('frontend/assets/logo/logo.png'),
            public_path('assets/logo/logo.png'),
            public_path('img/logo.png'),
            public_path('images/logo.png'),
            public_path('logo.png')
        ];

        $base64Logo = null;
        foreach ($logoLocations as $path) {
            if (file_exists($path)) {
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data = file_get_contents($path);
                $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($data);
                break; // Keluar dari loop jika logo ditemukan
            }
        }

        // Jika logo masih null, tambahkan log untuk debugging
        if ($base64Logo === null) {
            \Log::warning('Logo tidak ditemukan di lokasi yang dicari');
        }

        // Simpan data ke database, termasuk warga_id
        $surat = Surat::create([
            'nomor_surat' => $newNomor,
            'nama' => $request->nama,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat_sekarang' => $warga->alamat_sekarang,
            'pendidikan' => $request->pendidikan,
            'kewarganegaraan' => $request->kewarganegaraan,
            'agama' => $request->agama,
            'keperluan' => $request->keperluan,
            'tgl_mulai' => $request->tgl_mulai,
            'tgl_berakhir' => $request->tgl_berakhir,
            'nama_pemerintah' => $request->nama_pemerintah,
            'jabatan' => $request->jabatan,
            'dusun_id' => $request->dusun_id,
            'identitas_rt_id' => $request->identitas_rt_id,
            'identitas_rw_id' => $request->identitas_rw_id,
            'warga_id' => $warga->id,
            'jenis_surat' => 'Keterangan Pengantar',
        ]);

        // Kirim semua data yang diperlukan untuk PDF
        $pdf = PDF::loadView('backend.surat.suratkurangmampu.surat_kurang_mampu_pdf', [
            'base64Logo' => $base64Logo,
            'newNomor' => $newNomor,
            'nama' => $request->nama,
            'nik' => $request->nik,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat_sekarang' => $alamatLengkap,
            'pendidikan' => $request->pendidikan,
            'kewarganegaraan' => $request->kewarganegaraan,
            'agama' => $request->agama,
            'keperluan' => $request->keperluan,
            'tgl_mulai' => $request->tgl_mulai,
            'tgl_berakhir' => $request->tgl_berakhir,
            'jabatan' => $request->jabatan,
            'nama_pemerintah' => Pemerintah::find($request->nama_pemerintah)->nama ?? '-',

            // DARI TABEL WARGA
            'gol_darah' => $warga->gol_darah ?? 'Tidak Tahu',
            'nomor_kk' => $warga->nomor_kk ?? '-',
            'jenis_kelamin' => $warga->jenis_kelamin ?? 'Perempuan',
            'pekerjaan' => $warga->pekerjaan ?? 'Belum/Tidak Bekerja',
        ]);

        // Menyimpan PDF ke direktori
        $pdf->save(storage_path('app/public/surats/' . $newNomor . '.pdf'));

        // Mengirimkan PDF ke browser
        return $pdf->download('surat_keterangan_kurang_mampu_' . Str::slug($request->nama, '_') . '.pdf');
    }

}
