<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Warga;
use App\Models\Kategori;
use App\Models\Pemerintah;
use App\Models\Post;
use App\Models\Artikel;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Surat;
use App\Models\SuratPindahPenduduk;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class LayananMandiriController extends Controller
{

    public function index()
    {
        return view('frontend.layanan-mandiri.index');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nik' => 'required|digits:16',
            'pin' => 'required|digits:6',
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka.',
            'pin.required' => 'PIN wajib diisi.',
            'pin.digits' => 'PIN harus terdiri dari 6 digit angka.',
        ]);

        $warga = Warga::where('nik', $request->nik)->first();

        if (!$warga) {
            return back()->withErrors(['nik' => 'NIK tidak ditemukan.']);
        }

        // Jika kependudukan "TIDAK AKTIF", tampilkan modal
        if ($warga->kependudukan == "TIDAK AKTIF") {
            return back()->with('status_tidak_aktif', 'Maaf, akun Anda tidak dapat mengakses layanan ini karena status kependudukan tidak aktif. Silakan hubungi kantor desa untuk informasi lebih lanjut.');
        }

        $pin = substr($warga->nik, -6);

        if ($request->pin != $pin) {
            return back()->withErrors(['pin' => 'PIN salah.']);
        }

        // Jika lolos pengecekan, simpan sesi dan lanjut ke profile
        Session::put('warga', $warga);
        return redirect()->route('frontend.layanan.mandiri.profile');
    }


    public function profile()
    {
        if (!Session::has('warga')) {
            return redirect()->route('frontend.home')->withErrors(['auth' => 'Silakan login terlebih dahulu.']);
        }

        $warga = Session::get('warga');

        // Mencari NIK berdasarkan nama ayah kandung
        $ayah = DB::table('warga')->where('nama', $warga->nama_ayah_kandung)->first();
        $ibu = DB::table('warga')->where('nama', $warga->nama_ibu_kandung)->first();

        // Mengupdate nilai NIK Ayah dan NIK Ibu jika ditemukan
        $warga->nik_ayah = $ayah ? $ayah->nik : null;
        $warga->nik_ibu = $ibu ? $ibu->nik : null;

        return view('frontend.layanan-mandiri.profil', compact('warga'));
    }

    public function logout()
    {
        Session::forget('warga');

        return redirect()->route('frontend.home')->with('success', 'Berhasil logout.');
    }
    public function bantuan()
    {
        if (!Session::has('warga')) {
            return redirect()->route('frontend.home')->withErrors(['auth' => 'Silakan login terlebih dahulu.']);
        }

        // Ambil data terbaru dari database
        $warga = Warga::find(Session::get('warga')->id);

        return view('frontend.layanan-mandiri.bantuan', compact('warga'));
    }
    public function updateBantuan(Request $request)
    {
        if (!Session::has('warga')) {
            return redirect()->route('frontend.home')->withErrors(['auth' => 'Silakan login terlebih dahulu.']);
        }

        $warga = Warga::find(Session::get('warga')->id);
        $warga->jenis_bansos = $request->jenis_bansos;
        $warga->save();

        // Update session agar data langsung berubah
        Session::put('warga', $warga->fresh());

        return back()->with('success', 'Jenis bantuan berhasil diperbarui.');
    }
    public function cetakBiodata()
    {
        if (!Session::has('warga')) {
            return redirect()->route('frontend.home')->withErrors(['auth' => 'Silakan login terlebih dahulu.']);
        }

        // Ambil data warga dari session, misalnya berdasarkan ID
        $wargaSession = Session::get('warga');
        $warga = \App\Models\Warga::find($wargaSession->id);

        // Update data NIK ayah dan ibu
        $ayah = DB::table('warga')->where('nama', $warga->nama_ayah_kandung)->first();
        $ibu = DB::table('warga')->where('nama', $warga->nama_ibu_kandung)->first();

        $warga->nik_ayah = $ayah ? $ayah->nik : null;
        $warga->nik_ibu = $ibu ? $ibu->nik : null;

        // Jika ingin menyimpan perubahan di session agar request selanjutnya juga menggunakan data terbaru:
        Session::put('warga', $warga);

        $path = public_path('frontend/assets/logo/logo.png');
        if (file_exists($path)) {
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($data);
        } else {
            $base64Logo = null;
        }

        $pdf = Pdf::loadView('frontend.layanan-mandiri.cetak-biodata', compact('warga','base64Logo'))
            ->setPaper('A4', 'portrait');

        return $pdf->stream('Biodata_' . $warga->nama . '.pdf');
    }

    public function laporan()
    {
        if (!Session::has('warga')) {
            return redirect()->route('frontend.home')->withErrors(['auth' => 'Silakan login terlebih dahulu.']);
        }

        $warga = Session::get('warga');
        $jenisLaporan = ['Administrasi', 'Keamanan', 'Gangguan', 'Infrastruktur', 'Bencana', 'Lainnya'];

        return view('frontend.layanan-mandiri.laporan', compact('warga', 'jenisLaporan'));
    }
    public function storeLaporan(Request $request)
    {
        if (!Session::has('warga')) {
            return redirect()->route('frontend.layanan.mandiri')->withErrors(['auth' => 'Silakan login terlebih dahulu.']);
        }

        $request->validate([
            'jenis_laporan' => 'required',
            'judul_laporan' => 'required|string|max:255',
            'isi_laporan' => 'required|string',
            'foto1' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'foto2' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'foto3' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'jenis_laporan.required' => 'Jenis laporan wajib diisi.',
            'judul_laporan.required' => 'Judul laporan wajib diisi.',
            'judul_laporan.string' => 'Judul laporan harus berupa teks.',
            'judul_laporan.max' => 'Judul laporan tidak boleh lebih dari 255 karakter.',
            'isi_laporan.required' => 'Isi laporan wajib diisi.',
            'isi_laporan.string' => 'Isi laporan harus berupa teks.',

            'foto1.image' => 'Foto 1 harus berupa gambar.',
            'foto1.mimes' => 'Foto 1 harus berformat JPEG, PNG, atau JPG.',
            'foto1.max' => 'Foto 1 tidak boleh lebih dari 2MB.',

            'foto2.image' => 'Foto 2 harus berupa gambar.',
            'foto2.mimes' => 'Foto 2 harus berformat JPEG, PNG, atau JPG.',
            'foto2.max' => 'Foto 2 tidak boleh lebih dari 2MB.',

            'foto3.image' => 'Foto 3 harus berupa gambar.',
            'foto3.mimes' => 'Foto 3 harus berformat JPEG, PNG, atau JPG.',
            'foto3.max' => 'Foto 3 tidak boleh lebih dari 2MB.',
        ]);


        $warga = Session::get('warga');

        $laporan = new \App\Models\Laporan();
        $laporan->nama = $warga->nama;
        $laporan->nik = $warga->nik;
        $laporan->jenis_laporan = $request->jenis_laporan;
        $laporan->judul_laporan = $request->judul_laporan;
        $laporan->isi_laporan = $request->isi_laporan;

        // Simpan Foto
        if ($request->hasFile('foto1')) {
            $laporan->foto1 = $request->file('foto1')->store('uploads/laporan', 'public');
        }
        if ($request->hasFile('foto2')) {
            $laporan->foto2 = $request->file('foto2')->store('uploads/laporan', 'public');
        }
        if ($request->hasFile('foto3')) {
            $laporan->foto3 = $request->file('foto3')->store('uploads/laporan', 'public');
        }

        $laporan->save();

        return back()->with('success', 'Laporan berhasil dikirim.');
    }

    public function cetakKK($id)
    {
        // Pastikan warga telah login
        if (!Session::has('warga')) {
            return redirect()->route('frontend.layanan.mandiri')->withErrors(['auth' => 'Silakan login terlebih dahulu.']);
        }

        // Ambil data Kartu Keluarga berdasarkan ID
        $kk = Warga::findOrFail($id);

        // Ambil data anggota keluarga berdasarkan nomor KK dan urutkan berdasarkan hubungan keluarga
        $anggota = Warga::where('nomor_kk', $kk->nomor_kk)
                        ->orderByRaw("FIELD(hubungan_keluarga, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11)") // Urutkan berdasarkan hubungan keluarga
                        ->get();

        // Pastikan data anggota keluarga yang diambil memiliki hubungan keluarga yang benar
        $pdf = Pdf::loadView('frontend.layanan-mandiri.cetak-kk', compact('kk', 'anggota'))
                  ->setPaper('A4', 'landscape');  // Sesuaikan ukuran halaman dan orientasi jika perlu

        // Menghasilkan file PDF dan stream ke browser
        return $pdf->stream('kartu-keluarga-' . $kk->nomor_kk . '.pdf');
    }

    public function surat()
    {
        if (!Session::has('warga')) {
            return redirect()->route('frontend.home')->withErrors(['auth' => 'Silakan login terlebih dahulu.']);
        }

        $warga = Session::get('warga');

        return view('frontend.layanan-mandiri.surat', compact('warga'));
    }
    public function suratpengantar()
    {
        // Mengecek apakah ada session warga, jika tidak, redirect ke halaman login
        if (!Session::has('warga')) {
            return redirect()->route('frontend.home')->withErrors(['auth' => 'Silakan login terlebih dahulu.']);
        }

        // Mengambil data warga dari session
        $warga = Session::get('warga');
        $wargaDetails = Warga::find($warga->id);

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

        return view('frontend.layanan-mandiri.suratpengantar.suratpengantar', compact('wargaDetails', 'pemerintah', 'newNomor', 'lastSurat'));
    }

    public function storesurat(Request $request)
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
        $alamatLengkap = $wargaDetails->alamat_sekarang;

        if ($wargaDetails->dusun) {
            $alamatLengkap .= ' DUSUN ' . $wargaDetails->dusun->no_dusun;
        }

        if ($wargaDetails->identitasRt) {
            $alamatLengkap .= ' RT ' . $wargaDetails->identitasRt->nomor_rt;
        }

        if ($wargaDetails->identitasRw) {
            $alamatLengkap .= ' / RW ' . $wargaDetails->identitasRw->nomor_rw;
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

        // PERBAIKAN LOADING LOGO: Coba beberapa lokasi logo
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
            'alamat_sekarang' => $request->alamat_sekarang,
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
            'gol_darah' => $wargaDetails->gol_darah ?? 'Tidak Tahu',
            'nomor_kk' => $wargaDetails->nomor_kk ?? '-',
            'jenis_kelamin' => $wargaDetails->jenis_kelamin ?? 'Perempuan',
            'pekerjaan' => $wargaDetails->pekerjaan ?? 'Belum/Tidak Bekerja',
        ]);

        // Menyimpan PDF ke direktori
        $pdf->save(storage_path('app/public/surats/' . $newNomor . '.pdf'));

        // Mengirimkan PDF ke browser
        return $pdf->download('surat_keterangan_pengantar_' . Str::slug($request->nama, '_') . '.pdf');
    }
    public function suratketeranganpindahpenduduk()
    {
        // Mengecek apakah ada session warga, jika tidak, redirect ke halaman login
        if (!Session::has('warga')) {
            return redirect()->route('frontend.home')->withErrors(['auth' => 'Silakan login terlebih dahulu.']);
        }

        // Mengambil data warga dari session
        $warga = Session::get('warga');
            // Mengecek apakah warga ditemukan di session
        if (!$warga) {
            return redirect()->route('frontend.home')->withErrors(['auth' => 'Data warga tidak ditemukan. Silakan login kembali.']);
        }
        $wargaDetails = Warga::find($warga->id);
        // Mengecek jika warga tidak ditemukan di database
        if (!$wargaDetails) {
            return redirect()->route('frontend.home')->withErrors(['auth' => 'Data warga tidak valid.']);
        }

        // Mengambil data pengikut yang memiliki nomor_kk yang sama dengan warga yang login
        $pengikut = Warga::where('nomor_kk', $wargaDetails->nomor_kk)
                     ->orderBy('hubungan_keluarga')  // Mengurutkan berdasarkan hubungan keluarga
                     ->get();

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

        // Menampilkan view dengan data warga, pengikut, dan pemerintah
        return view('frontend.layanan-mandiri.keteranganpindahpenduduk.suratketeranganpindahpenduduk', compact('wargaDetails', 'pemerintah', 'newNomor', 'pengikut'));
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


        $warga = Session::get('warga');
        $wargaDetails = Warga::find($warga->id);

        // Alamat lengkap
        $alamatLengkap = $wargaDetails->alamat_sekarang;

        if ($wargaDetails->dusun) {
            $alamatLengkap .= ' DUSUN ' . $wargaDetails->dusun->no_dusun;
        }

        if ($wargaDetails->identitasRt) {
            $alamatLengkap .= ' RT ' . $wargaDetails->identitasRt->nomor_rt;
        }

        if ($wargaDetails->identitasRw) {
            $alamatLengkap .= ' / RW ' . $wargaDetails->identitasRw->nomor_rw;
        }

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

                if ($wargaDetails->nik == $pengikut->nik) {
                    // Hanya hapus session warga, tanpa meng-logout seluruh auth
                    Session::forget('warga');

                }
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





}