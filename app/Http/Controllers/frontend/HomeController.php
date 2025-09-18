<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Kategori;
use App\Models\Pemerintah;
use App\Models\APBD;
use App\Models\Warga;
use App\Models\IdentitasRt;
use App\Models\IdentitasRw;
use App\Models\Dusun;
use App\Models\ChatbotLetter;
use App\Models\ChatbotConversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;

class HomeController extends Controller
{
    public function index()
    {
        $tahunSekarang = date('Y');
        $tahunSebelumnya = $tahunSekarang - 1;

        // Ambil data APBD dengan kondisi yang sudah ada
        $apbdes = APBD::where(function ($query) use ($tahunSekarang, $tahunSebelumnya) {
                $query->where('tahun', $tahunSekarang)
                    ->where('realisasi_status', 'tidak')
                    ->orWhere(function ($subQuery) use ($tahunSebelumnya) {
                        $subQuery->where('tahun', $tahunSebelumnya)
                            ->whereIn('realisasi_status', ['ya', 'tidak']);
                    });
            })
            ->orderBy('tahun', 'desc')
            ->get();

        // Jika kurang dari 3, tambahkan dummy data
        while ($apbdes->count() < 3) {
            $apbdes->push((object)[
                'id' => 'dummy' . $apbdes->count(),
                'tahun' => '-',
                'realisasi_status' => 'tidak ada data',
                'gambar' => null,
            ]);
        }

        // Data lain yang sudah ada
        $sliderPosts = Post::where('status', true)->latest()->take(4)->get();
        $allPosts = Post::where('status', true)->latest()->get();
        $categories = Kategori::all();
        $populer = Post::where('status', true)->orderBy('views', 'desc')->take(5)->get();
        $pariwisataPosts = Post::where('status', true)
        ->whereHas('kategori', function ($query) {
            $query->where('title', 'pariwisata'); // Ambil hanya kategori dengan judul 'pariwisata'
        })->latest()->get();

        $pemerintah = Pemerintah::all();
        // Hitung jumlah data
        $wargaCount = Warga::whereIn('kependudukan', ['TETAP', 'PENDATANG', 'BELUM MENGISI'])->count();
        $rtCount = IdentitasRt::count();
        $rwCount = IdentitasRw::count();
        $dusunCount = Dusun::count();
        // Hitung jumlah berdasarkan jenis kelamin
        $lakiCount = Warga::where('jenis_kelamin', 'LAKI-LAKI')->count();
        $perempuanCount = Warga::where('jenis_kelamin', 'PEREMPUAN')->count();

        return view('frontend.home.index', compact(
            'allPosts', 'sliderPosts', 'categories', 'populer', 'pemerintah', 'pariwisataPosts', 'apbdes','wargaCount', 'rtCount', 'rwCount', 'dusunCount','lakiCount', 'perempuanCount'
        ));
    }

    public function cekNik(Request $request)
    {
            $nik_kk = $request->input('nik_kk');

            // Validasi jika input kosong
            if (empty($nik_kk)) {
                return response()->json([
                    'status' => 'error',
                    'message' => "<p class='text-danger'><strong>Harap input NIK/KK terlebih dahulu!</strong></p>"
                ]);
            }

            // Cari warga berdasarkan NIK atau nomor KK
            $warga = Warga::where('nik', $nik_kk)
                        ->orWhere('nomor_kk', $nik_kk)
                        ->first();

            // Jika ditemukan tetapi kependudukan "TIDAK AKTIF"
            if ($warga && $warga->kependudukan == "TIDAK AKTIF") {
                return response()->json([
                    'status' => 'error',
                    'message' => "<p class='text-danger'><strong>NIK/KK tidak dapat dicek karena status kependudukan tidak aktif!</strong></p>
                                <p>Silakan menghubungi pihak desa untuk informasi lebih lanjut.</p>"
                ]);
            }

            // Lanjutkan jika kependudukan adalah "TETAP", "PENDATANG", atau "BELUM MENGISI"
            if ($warga && in_array($warga->kependudukan, ['TETAP', 'PENDATANG', 'BELUM MENGISI'])) {
                // Tentukan apakah yang dicek adalah NIK atau KK
                $jenis = ($warga->nik == $nik_kk) ? "NIK" : "KK";

                // Pesan default jika tidak terdaftar dalam bansos
                $pesanBansos = "Maaf, Anda tidak terdata sebagai penerima bantuan.";

                // Jika terdaftar dalam bansos
                if (!empty($warga->jenis_bansos)) {
                    $pesanBansos = "Anda terdata sebagai penerima bantuan sosial: <strong>{$warga->jenis_bansos}</strong>.";
                }

                return response()->json([
                    'status' => 'success',
                    'message' => "<p><strong>{$jenis} {$nik_kk} Telah Terdaftar</strong></p>
                                <p>Selamat, NIK/KK yang Anda cari telah terdaftar pada sistem data kependudukan Desa Cikedokan.</p>
                                <p>{$pesanBansos}</p>
                                <p>Terima kasih.</p>"
                ]);
            }

            // Jika tidak ditemukan
            return response()->json([
                'status' => 'error',
                'message' => "<p class='text-danger'><strong>NIK/KK tidak ditemukan!</strong></p>
                            <p>Mohon periksa kembali dan coba lagi.</p>"
            ]);
    }

// Perbaikan method validateNik() di HomeController.php

public function validateNik(Request $request)
{
    try {
        // Log request untuk debugging
        Log::info('NIK Validation Request', [
            'request_data' => $request->all(),
            'headers' => $request->headers->all()
        ]);

        // Validasi input NIK
        $validator = Validator::make($request->all(), [
            'nik' => ['required', 'string', 'digits:16'],
        ], [
            'nik.required' => 'NIK harus diisi',
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka',
            'nik.string' => 'Format NIK tidak valid'
        ]);

        if ($validator->fails()) {
            Log::warning('NIK validation failed - input validation', [
                'nik' => $request->input('nik'),
                'errors' => $validator->errors()->toArray()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
                'valid' => false,
            ], 400);
        }

$nik = $request->input('nik');

        // Cari data warga dengan relasi untuk mendapatkan alamat lengkap
        $warga = Warga::with(['dusun', 'identitasRw', 'identitasRt'])
            ->where('nik', $nik)
            ->whereIn('kependudukan', ['TETAP', 'PENDATANG', 'BELUM MENGISI'])
            ->first();

        if (!$warga) {
            return response()->json([
                'status' => 'error',
                'message' => 'NIK tersebut tidak terdaftar dalam database kependudukan desa.',
                'valid' => false,
            ], 404);
        }

        // Hitung umur berdasarkan tanggal lahir
        $umur = $this->calculateAge($warga->tanggal_lahir);

        // Format tanggal lahir
        $tanggalLahirFormatted = $warga->tanggal_lahir;
        if ($warga->tanggal_lahir) {
            try {
                $tanggalLahirFormatted = date('Y-m-d', strtotime($warga->tanggal_lahir));
            } catch (\Exception $e) {
                Log::warning('Error formatting birth date', [
                    'tanggal_lahir' => $warga->tanggal_lahir,
                    'error' => $e->getMessage()
                ]);
            }
        }

        // Gabungkan alamat dari berbagai komponen
        $alamatLengkap = $this->buildAlamatLengkap($warga);

        // PERBAIKAN KRITIS: Mapping data yang benar untuk pendidikan
        $responseData = [
            'status' => 'success',
            'message' => 'NIK valid dan data ditemukan.',
            'valid' => true,
            'data' => [
                'nik' => $warga->nik,
                'nama' => $warga->nama ?? '',
                'tempat_lahir' => $warga->tempat_lahir ?? '',
                'tanggal_lahir' => $tanggalLahirFormatted,
                'umur' => $umur,
                'alamat' => $alamatLengkap,

                // PERBAIKAN UTAMA: Pendidikan field
                'pendidikan' => $warga->pendidikan ?? 'BELUM MENGISI', // Pastikan field ini ada dan tidak null

                'warga_negara' => $warga->kewarganegaraan ?? 'WNI',
                'kewarganegaraan' => $warga->kewarganegaraan ?? 'WNI',
                'agama' => $warga->agama ?? 'Islam',
                'jenis_kelamin' => $warga->jenis_kelamin ?? '',
                'pekerjaan' => $warga->pekerjaan ?? 'Belum/Tidak Bekerja',
                'nomor_kk' => $warga->nomor_kk ?? '',
                'golongan_darah' => $warga->gol_darah ?? 'Tidak Tahu',
                'gol_darah' => $warga->gol_darah ?? 'Tidak Tahu',
                'telepon' => $warga->no_telepon ?? '' // Gunakan field yang benar dari database
            ]
        ];

        // TAMBAHAN: Log untuk debugging pendidikan
        Log::info('NIK validation - pendidikan data', [
            'nik' => $nik,
            'pendidikan_dari_db' => $warga->pendidikan,
            'pendidikan_response' => $responseData['data']['pendidikan']
        ]);

        return response()->json($responseData);

    } catch (\Exception $e) {
        Log::error('Error in NIK validation', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'nik' => $request->input('nik')
        ]);

        return response()->json([
            'status' => 'error',
            'message' => 'Terjadi kesalahan sistem saat memvalidasi NIK.',
            'valid' => false,
        ], 500);
    }
}

/**
 * TAMBAHAN: Method untuk membangun alamat lengkap dari komponen-komponen alamat
 */
private function buildAlamatLengkap($warga)
{
    $alamatComponents = [];

    // Tambahkan alamat sekarang jika ada
    if (!empty($warga->alamat_sekarang)) {
        $alamatComponents[] = $warga->alamat_sekarang;
    }

    // Tambahkan RT jika ada
    if ($warga->identitasRt && !empty($warga->identitasRt->nomor_rt)) {
        $alamatComponents[] = 'RT ' . $warga->identitasRt->nomor_rt;
    }

    // Tambahkan RW jika ada
    if ($warga->identitasRw && !empty($warga->identitasRw->nomor_rw)) {
        $alamatComponents[] = 'RW ' . $warga->identitasRw->nomor_rw;
    }

    // Tambahkan Dusun jika ada
    if ($warga->dusun && !empty($warga->dusun->nama)) {
        $alamatComponents[] = 'Dusun ' . $warga->dusun->nama;
    }

    // Gabungkan semua komponen alamat
    if (!empty($alamatComponents)) {
        return implode(', ', $alamatComponents);
    }

    // Jika tidak ada alamat, kembalikan string kosong atau alamat default
    return 'Alamat tidak tersedia';
}

    // 3. PASTIKAN METHOD calculateAge ADA
    private function calculateAge($birthDate)
    {
        if (empty($birthDate)) {
            return 0;
        }

        try {
            $birthDate = new \DateTime($birthDate);
            $today = new \DateTime('today');
            $age = $today->diff($birthDate)->y;
            return $age;
        } catch (\Exception $e) {
            Log::error('Error calculating age', [
                'birth_date' => $birthDate,
                'error' => $e->getMessage()
            ]);
            return 0;
        }
    }

    public function chatbotMessage(Request $request)
    {
        $message = $request->input('message');
        $sessionId = $request->input('session_id', Str::uuid()->toString());
        $formData = $request->input('form_data', []);
        $queueNumber = $request->input('queue_number');

        // Log untuk debugging
        Log::info('Chatbot Message Request', [
            'message' => $message,
            'session_id' => $sessionId
        ]);

        // Cek apakah pesan adalah permintaan pembatalan formulir
        if (strtolower(trim($message)) === 'batal') {
            // Catat permintaan pembatalan di log
            Log::info('User requested form cancellation', [
                'session_id' => $sessionId
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Pengisian formulir telah dibatalkan. Ada yang bisa saya bantu lainnya?',
                'intent' => 'batal',
                'confidence' => 1.0,
                'form_cancelled' => true
            ]);
        }

        // Cek apakah pesan adalah respon "tidak ada" setelah pengiriman formulir
        $tidakAdaPatterns = [
            '/^tidak ada$/i', '/^tidak$/i', '/^tidak perlu$/i', '/^cukup$/i',
            '/^sudah cukup$/i', '/^sudah$/i', '/^tidak terima kasih$/i', '/^ga ada$/i',
            '/^gak ada$/i', '/^tidak ada lagi$/i', '/^udah$/i', '/^nggak ada$/i',
            '/^ngga ada$/i', '/^tidak usah$/i', '/^gak usah$/i', '/^udah itu aja$/i',
            '/^cukup sekian$/i', '/^itu saja$/i', '/^itu aja$/i'
        ];

        $isTidakAda = false;
        foreach ($tidakAdaPatterns as $pattern) {
            if (preg_match($pattern, trim($message))) {
                $isTidakAda = true;
                break;
            }
        }

        if ($isTidakAda) {
            Log::info('User responded with "tidak ada" or similar', [
                'session_id' => $sessionId,
                'message' => $message
            ]);

            $welcomeMessage = 'Baik. Terima kasih telah menggunakan layanan chatbot Desa kami. Jika ada pertanyaan lain di lain waktu, silakan hubungi kami kembali.' .
                        "\n\n" . 'Selamat datang di Layanan Chatbot Desa!' . "\n\n" .
                        'Saya dapat membantu Anda dengan:' . "\n" .
                        '- Pembuatan surat keterangan pindah' . "\n" .
                        '- Pembuatan surat keterangan tidak mampu (SKTM)' . "\n" .
                        '- Pembuatan surat pengantar' . "\n" .
                        '- Pengecekan status surat';

            return response()->json([
                'status' => 'success',
                'message' => $welcomeMessage,
                'intent' => 'tidak_ada',
                'confidence' => 1.0,
                'reset_chat' => true
            ]);
        }

        // PERBAIKAN: Cek apakah pesan berisi permintaan status surat dengan berbagai format
        // 1. Format standar "cek status nomor DESA-xxxxxxxx"
        if (preg_match('/cek status(.*?)nomor (DESA-[0-9]+)/i', $message, $matches)) {
            $extractedQueueNumber = trim($matches[2]);
            Log::info('Queue number extracted from message (format 1): ' . $extractedQueueNumber);
            return $this->checkStatus(new Request(['queue_number' => $extractedQueueNumber]));
        }

        // 2. Format "surat DESA-xxxxxxxx"
        if (preg_match('/surat\s+(DESA-[0-9]+)/i', $message, $matches)) {
            $extractedQueueNumber = trim($matches[1]);
            Log::info('Queue number extracted from message (format 2): ' . $extractedQueueNumber);
            return $this->checkStatus(new Request(['queue_number' => $extractedQueueNumber]));
        }

        // 3. Format "status DESA-xxxxxxxx"
        if (preg_match('/status\s+(DESA-[0-9]+)/i', $message, $matches)) {
            $extractedQueueNumber = trim($matches[1]);
            Log::info('Queue number extracted from message (format 3): ' . $extractedQueueNumber);
            return $this->checkStatus(new Request(['queue_number' => $extractedQueueNumber]));
        }

        // 4. Format "nomor antrian DESA-xxxxxxxx" atau "antrian DESA-xxxxxxxx"
        if (preg_match('/(nomor\s+)?antrian\s+(DESA-[0-9]+)/i', $message, $matches)) {
            $extractedQueueNumber = isset($matches[2]) ? trim($matches[2]) : '';
            Log::info('Queue number extracted from message (format 4): ' . $extractedQueueNumber);
            return $this->checkStatus(new Request(['queue_number' => $extractedQueueNumber]));
        }

        // 5. Format "DESA-xxxxxxxx" (hanya nomor saja)
        if (preg_match('/\b(DESA-[0-9]+)\b/i', $message, $matches)) {
            $extractedQueueNumber = trim($matches[1]);
            Log::info('Queue number extracted from message (format 5): ' . $extractedQueueNumber);
            return $this->checkStatus(new Request(['queue_number' => $extractedQueueNumber]));
        }

        // Panggil API Python NLP seperti biasa jika bukan permintaan cek status
        try {
            $response = Http::timeout(30)->post(env('PYTHON_NLP_API_URL', 'http://localhost:5001/api') . '/chat', [
                'message' => $message,
                'session_id' => $sessionId,
                'form_data' => $formData,
                'queue_number' => $queueNumber,
            ]);

            // Log response untuk debugging
            Log::info('Python API Response', [
                'status' => $response->status(),
                'body' => $response->json()
            ]);

            $responseData = $response->json();

            // Simpan percakapan ke database - gunakan try-catch terpisah
            try {
                DB::table('chatbot_conversations')->insert([
                    'session_id' => $sessionId,
                    'user_message' => $message,
                    'bot_response' => json_encode($responseData),
                    'intent' => $responseData['intent'] ?? null,
                    'confidence' => $responseData['confidence'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } catch (\Exception $e) {
                Log::error('Error saving conversation to database: ' . $e->getMessage());
                // Lanjutkan meskipun gagal menyimpan percakapan
            }

            return response()->json($responseData);
        } catch (\Exception $e) {
            Log::error('Error calling Python API: ' . $e->getMessage());

            // Tanggapan fallback jika API Python gagal
            return response()->json([
                'status' => 'error',
                'message' => 'Maaf, layanan chatbot sedang mengalami gangguan. Silakan coba lagi nanti.',
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Menangani pengiriman formulir dari chatbot - UPDATED VERSION DENGAN PDF
     */
    public function submitForm(Request $request)
    {
        $formType = $request->input('form_type');
        $formData = $request->input('form_data', []);

        // Log untuk debugging
        Log::info('Form Submission', [
            'form_type' => $formType,
            'form_data' => $formData
        ]);

        // STEP 1: Validasi NIK - Cek apakah NIK terdaftar di tabel warga
        if (!isset($formData['nik']) || empty($formData['nik'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'NIK harus diisi.',
            ], 400);
        }

        // Cek apakah NIK terdaftar di database warga
        $warga = Warga::where('nik', $formData['nik'])
                      ->whereIn('kependudukan', ['TETAP', 'PENDATANG', 'BELUM MENGISI'])
                      ->first();

        if (!$warga) {
            Log::warning('NIK not found in warga database', [
                'nik' => $formData['nik'],
                'form_type' => $formType
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'NIK tidak terdaftar dalam database kependudukan desa. Silakan hubungi petugas desa untuk verifikasi data.',
            ], 422);
        }

        // STEP 2: Validasi data formulir sesuai dengan jenis formulir
        $validator = null;

        switch ($formType) {
            case 'surat_pindah':
                $validator = Validator::make($formData, [
                    'nik' => 'required|digits:16',
                    'alasan_pindah' => 'required|string',
                    'klasifikasi_pindah' => 'required|string',
                    'alamat_tujuan' => 'required|string',
                    'rt_rw_dusun_tujuan' => 'required|string',
                    'desa_kelurahan_tujuan' => 'required|string',
                    'kec_kab_prov_tujuan' => 'required|string',
                    'jenis_kepindahan' => 'required|string',
                    'status_kk_tidak_pindah' => 'nullable|string',
                    'pengikut' => 'nullable|string',
                    'status_kk_pindah' => 'required|string',
                    'tanggal_pindah' => 'required|date',
                    'keterangan' => 'nullable|string',
                ]);
                break;

            case 'surat_miskin': // SKTM
                $validator = Validator::make($formData, [
                    'nik' => 'required|digits:16',
                    'keperluan' => 'required|string',
                    'berlaku_dari' => 'required|date',
                    'berlaku_sampai' => 'required|date|after_or_equal:berlaku_dari',
                ]);
                break;

            case 'surat_pengantar':
                $validator = Validator::make($formData, [
                    'nik' => 'required|digits:16',
                    'keperluan' => 'required|string',
                    'keterangan' => 'nullable|string',
                    'berlaku_dari' => 'required|date',
                    'berlaku_sampai' => 'required|date|after_or_equal:berlaku_dari',
                ]);
                break;

            default:
                return response()->json([
                    'status' => 'error',
                    'message' => 'Jenis formulir tidak valid.',
                ], 400);
        }

        if ($validator && $validator->fails()) {
            Log::warning('Form validation failed', [
                'errors' => $validator->errors()->toArray()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Validasi formulir gagal. ' . implode(', ', $validator->errors()->all()),
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            // Generate nomor antrian
            $queueNumber = $this->generateQueueNumber();

            // STEP 3: Generate dan simpan PDF surat
            $pdfPath = $this->generateLetterPDF($formType, $formData, $warga, $queueNumber);

            // STEP 4: Simpan data surat ke database
                $letterData = [
                    'queue_number' => $queueNumber,
                    'letter_type' => $formType,
                    'nik' => $formData['nik'],
                    'name' => $warga->nama, // Ambil nama dari database warga
                    'phone' => $formData['telepon'] ?? $warga->telepon ?? null,
                    'form_data' => json_encode($formData),
                    'pdf_path' => $pdfPath,
                    'status' => 'completed', // Langsung completed karena PDF sudah dibuat
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                DB::table('chatbot_letters')->insert($letterData);

                Log::info('Letter created successfully with PDF', [
                    'queue_number' => $queueNumber,
                    'letter_type' => $formType,
                    'pdf_path' => $pdfPath
                ]);

            // PERBAIKAN UTAMA: Response harus menyertakan pdf_path dan download_url
            $downloadUrl = url('storage/' . $pdfPath);

            return response()->json([
                'status' => 'success',
                'message' => "Surat berhasil dibuat!\n\nNomor antrian: {$queueNumber}\n\nSurat dapat diunduh menggunakan tombol di bawah ini.",

                // DATA WAJIB UNTUK DOWNLOAD BUTTON (sesuai dengan chatbot.js line ~850)
                'queue_number' => $queueNumber,
                'pdf_path' => $pdfPath,
                'download_url' => $downloadUrl,
                'file_path' => $pdfPath, // alias untuk pdf_path
                'download_path' => $pdfPath, // alias kedua
                'nomor_antrian' => $queueNumber, // alias untuk queue_number
                'antrian' => $queueNumber, // alias kedua

                // METADATA TAMBAHAN
                'letter_type' => $formType,
                'created_at' => now()->format('d-m-Y H:i:s'),
                'file_exists' => file_exists(storage_path('app/public/' . $pdfPath)),
                'file_size' => file_exists(storage_path('app/public/' . $pdfPath)) ? filesize(storage_path('app/public/' . $pdfPath)) : 0
            ]);

        } catch (\Exception $e) {
            Log::error('Error creating letter: ' . $e->getMessage(), [
                'exception' => $e,
                'form_type' => $formType,
                'form_data' => $formData,
                'trace' => $e->getTraceAsString()
            ]);


            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat membuat surat: ' . $e->getMessage(),
            ], 500);
            // LOG UNTUK DEBUGGING
            Log::info('Submit form response data', [
                'response_keys' => array_keys($response),
                'pdf_path' => $pdfPath,
                'download_url' => $downloadUrl,
                'file_exists' => file_exists(storage_path('app/public/' . $pdfPath))
            ]);

            return response()->json($response);
        }
    }

    /**
     * Generate PDF surat berdasarkan jenis surat - ENHANCED VERSION DENGAN TEMPLATE YANG TEPAT
     */
    private function generateLetterPDF($formType, $formData, $warga, $queueNumber)
    {
        // Ambil data pemerintah untuk keperluan surat
        $pemerintahDesa = Pemerintah::first();

        // PERBAIKAN LOGO: Coba beberapa lokasi logo (SAMA SEPERTI SURATCONTROLLER)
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

        // Generate nomor surat otomatis berdasarkan queueNumber
        $newNomor = str_replace('DESA-', '', $queueNumber);
        if (strlen($newNomor) < 3) {
            $newNomor = str_pad($newNomor, 3, '0', STR_PAD_LEFT);
        }

        // Build alamat lengkap SAMA SEPERTI DI SURATCONTROLLER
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

        // MAPPING TEMPLATE YANG BENAR SESUAI FILE PATH YANG DIBERIKAN
        $templatePath = '';
        $fileName = '';

        switch ($formType) {
            case 'surat_pengantar':
                // PASTIKAN MENGGUNAKAN TEMPLATE YANG SAMA DENGAN SURATCONTROLLER
                $templatePath = 'frontend.layanan-mandiri.suratpengantar.surat_pdf';
                $fileName = "surat_pengantar_{$queueNumber}.pdf";
                break;

            case 'surat_pindah':
                // Path: resources/views/frontend/surat/suratpindahpenduduk/surat_pdf.blade.php
                $templatePath = 'frontend.layanan-mandiri.keteranganpindahpenduduk.surat_pdf';
                $fileName = "surat_pindah_{$queueNumber}.pdf";
                break;

        case 'surat_miskin':
            // PERBAIKAN: Menggunakan template SKTM yang benar
            $templatePath = 'frontend.layanan-mandiri.suratkurangmampu.surat_kurang_mampu_pdf';
            $fileName = "surat_kurang_mampu_{$queueNumber}.pdf";
            break;

            default:
                throw new \Exception('Template surat tidak ditemukan untuk jenis: ' . $formType);
        }

        // SIAPKAN DATA PERSIS SAMA SEPERTI DI SURATCONTROLLER
        if ($formType === 'surat_pengantar') {
            // DATA UNTUK SURAT PENGANTAR - MENGIKUTI SURATCONTROLLER
            $data = [
                'base64Logo' => $base64Logo,
                'newNomor' => $newNomor,
                'nama' => $formData['nama'] ?? $warga->nama,
                'nik' => $warga->nik,
                'tempat_lahir' => $formData['tempat_lahir'] ?? $warga->tempat_lahir,
                'tanggal_lahir' => $formData['tanggal_lahir'] ?? $warga->tanggal_lahir,
                'alamat_sekarang' => $alamatLengkap,
                'pendidikan' => $formData['pendidikan'] ?? $warga->pendidikan ?? 'Belum/Tidak Sekolah',
                'kewarganegaraan' => $formData['kewarganegaraan'] ?? $warga->kewarganegaraan ?? 'WNI',
                'agama' => $formData['agama'] ?? $warga->agama ?? 'Islam',
                'keperluan' => $formData['keperluan'] ?? 'Tidak Disebutkan',
                'keterangan' => $formData['keterangan'] ?? '',
                'tgl_mulai' => $formData['berlaku_dari'] ?? now()->format('Y-m-d'),
                'tgl_berakhir' => $formData['berlaku_sampai'] ?? now()->addMonths(6)->format('Y-m-d'),
                'jabatan' => $formData['jabatan'] ?? $pemerintahDesa->jabatan ?? 'Kepala Desa',
                'nama_pemerintah' => $pemerintahDesa->nama ?? 'Nama Kepala Desa',

                // DARI TABEL WARGA (SAMA SEPERTI SURATCONTROLLER)
                'gol_darah' => $warga->gol_darah ?? 'Tidak Tahu',
                'nomor_kk' => $warga->nomor_kk ?? '-',
                'jenis_kelamin' => $warga->jenis_kelamin ?? 'Perempuan',
                'pekerjaan' => $warga->pekerjaan ?? 'Belum/Tidak Bekerja',
            ];
        }
        elseif ($formType === 'surat_pindah') {
            // PERBAIKAN: Parse pengikut dari string menjadi array
            $pengikutArray = [];
            if (!empty($formData['pengikut'])) {
                $pengikutLines = explode("\n", trim($formData['pengikut']));
                foreach ($pengikutLines as $line) {
                    $line = trim($line);
                    if (!empty($line)) {
                        // Format: "Nama (NIK: 1234567890123456)"
                        if (preg_match('/^(.+?)\s*\(NIK:\s*(\d{16})\)$/i', $line, $matches)) {
                            $pengikutArray[] = [
                                'nama' => trim($matches[1]),
                                'nik' => trim($matches[2])
                            ];
                        } else {
                            // Jika format tidak sesuai, anggap sebagai nama saja
                            $pengikutArray[] = [
                                'nama' => $line,
                                'nik' => ''
                            ];
                        }
                    }
                }
            }

            // DATA UNTUK SURAT PINDAH
            $data = [
                'base64Logo' => $base64Logo,
                'newNomor' => $newNomor,
                'nama' => $warga->nama,
                'nik' => $warga->nik,
                'tempat_lahir' => $warga->tempat_lahir,
                'tanggal_lahir' => $warga->tanggal_lahir,
                'alamat_sekarang' => $alamatLengkap,
                'kewarganegaraan' => $warga->kewarganegaraan ?? 'WNI',
                'agama' => $warga->agama ?? 'Islam',
                'jenis_kelamin' => $warga->jenis_kelamin,
                'pekerjaan' => $warga->pekerjaan ?? 'Belum/Tidak Bekerja',

                // Data khusus surat pindah
                'alasan_pindah' => $formData['alasan_pindah'] ?? '',
                'klasifikasi_pindah' => $formData['klasifikasi_pindah'] ?? '',
                'alamat_tujuan' => $formData['alamat_tujuan'] ?? '',
                'rt_rw_dusun_tujuan' => $formData['rt_rw_dusun_tujuan'] ?? '',
                'desa_kelurahan_tujuan' => $formData['desa_kelurahan_tujuan'] ?? '',
                'kec_kab_prov_tujuan' => $formData['kec_kab_prov_tujuan'] ?? '',
                'jenis_kepindahan' => $formData['jenis_kepindahan'] ?? '',
                'status_kk_tidak_pindah' => $formData['status_kk_tidak_pindah'] ?? '',
                'pengikut' => $pengikutArray, // PERBAIKAN: Kirim sebagai array, bukan string
                'status_kk_pindah' => $formData['status_kk_pindah'] ?? '',
                'tanggal_pindah' => $formData['tanggal_pindah'] ?? '',
                'keterangan' => $formData['keterangan'] ?? '',

                'jabatan' => $pemerintahDesa->jabatan ?? 'Kepala Desa',
                'nama_pemerintah' => $pemerintahDesa->nama ?? 'Nama Kepala Desa',

                // Data dari warga yang mungkin dibutuhkan template
                'kabupaten' => 'Bekasi',
                'kecamatan' => 'Cikarang Barat',
                'desa' => 'Cikedokan',
                'alamat_kantor' => 'Jl.Saung Ranggon Kp.Cikedokan Kec.Cikarang Barat Kab.Bekasi Kode Pos: 17530'
            ];
        }
        elseif ($formType === 'surat_miskin') {
                // DATA UNTUK SURAT KURANG MAMPU
                $data = [
                    'base64Logo' => $base64Logo,
                    'newNomor' => $newNomor,
                    'nama' => $warga->nama,
                    'nik' => $warga->nik,
                    'tempat_lahir' => $warga->tempat_lahir,
                    'tanggal_lahir' => $warga->tanggal_lahir,
                    'alamat_sekarang' => $alamatLengkap,
                    'pendidikan' => $warga->pendidikan ?? 'Belum/Tidak Sekolah',
                    'kewarganegaraan' => $warga->kewarganegaraan ?? 'WNI',
                    'agama' => $warga->agama ?? 'Islam',
                    'jenis_kelamin' => $warga->jenis_kelamin,
                    'pekerjaan' => $warga->pekerjaan ?? 'Belum/Tidak Bekerja',
                    'gol_darah' => $warga->gol_darah ?? 'Tidak Tahu',
                    'nomor_kk' => $warga->nomor_kk ?? '-',

                    'keperluan' => $formData['keperluan'] ?? 'Untuk keperluan administrasi',
                    'keterangan' => $formData['keterangan'] ?? '',

                    // PERBAIKAN: Tambahkan variabel yang hilang
                    'tgl_mulai' => $formData['berlaku_dari'] ?? now()->format('Y-m-d'),
                    'tgl_berakhir' => $formData['berlaku_sampai'] ?? now()->addMonths(6)->format('Y-m-d'),

                    'jabatan' => $pemerintahDesa->jabatan ?? 'Kepala Desa',
                    'nama_pemerintah' => $pemerintahDesa->nama ?? 'Nama Kepala Desa',
                ];
            }

        try {
            // PASTIKAN TEMPLATE EXISTS
            if (!view()->exists($templatePath)) {
                Log::error('Template tidak ditemukan: ' . $templatePath);
                throw new \Exception('Template tidak ditemukan: ' . $templatePath);
            }

            Log::info('Using template for PDF generation', [
                'form_type' => $formType,
                'template_path' => $templatePath,
                'template_exists' => view()->exists($templatePath),
                'queue_number' => $queueNumber
            ]);

            // Generate PDF dengan konfigurasi SAMA seperti SuratController
            $pdf = Pdf::loadView($templatePath, $data);

            // GUNAKAN KONFIGURASI DEFAULT SEPERTI SURATCONTROLLER (tanpa setPaper dan setOptions custom)

            // Simpan PDF ke storage
            $storagePath = 'chatbot_letters/' . $fileName;
            $fullPath = storage_path('app/public/' . $storagePath);

            // Pastikan direktori ada
            if (!file_exists(dirname($fullPath))) {
                mkdir(dirname($fullPath), 0755, true);
            }

            $pdf->save($fullPath);

            Log::info('PDF generated successfully', [
                'queue_number' => $queueNumber,
                'file_path' => $storagePath,
                'template' => $templatePath,
                'file_size' => filesize($fullPath)
            ]);

            return $storagePath;

        } catch (\Exception $e) {
            Log::error('Error generating PDF: ' . $e->getMessage(), [
                'queue_number' => $queueNumber,
                'template' => $templatePath,
                'template_exists' => view()->exists($templatePath),
                'form_type' => $formType,
                'exception_trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Menangani pengecekan status surat - UPDATED VERSION DENGAN DOWNLOAD
     */
    public function checkStatus(Request $request)
    {
        $queueNumber = $request->input('queue_number');

        // Normalisasi format nomor
        if (strpos(strtoupper($queueNumber), 'DESA-') === 0) {
            $queueNumber = strtoupper($queueNumber);
        }

        Log::info('Status Check Request', [
            'queue_number' => $queueNumber
        ]);

        // Cek di database Laravel
        try {
            $letter = DB::table('chatbot_letters')
                ->where('queue_number', $queueNumber)
                ->first();

            if ($letter) {
                $statusMessages = [
                    'pending' => '⏳ sedang menunggu untuk diproses',
                    'processing' => '🔄 sedang diproses oleh petugas',
                    'completed' => '✅ selesai dan siap diunduh',
                    'rejected' => '❌ ditolak',
                ];

                $statusMessage = $statusMessages[$letter->status] ?? '❓ status tidak diketahui';

                $formData = json_decode($letter->form_data, true);
                $adminNotes = $formData['admin_notes'] ?? '';

                $letterTypes = [
                    'surat_pengantar' => 'Surat Pengantar',
                    'surat_pindah' => 'Surat Keterangan Pindah',
                    'surat_miskin' => 'Surat Keterangan Tidak Mampu (SKTM)',
                ];

                $letterTypeName = $letterTypes[$letter->letter_type] ?? $letter->letter_type;

                $message = "📋 Status surat Anda:\n\n" .
                          "🏷️ Jenis: {$letterTypeName}\n" .
                          "🔢 Nomor Antrian: {$queueNumber}\n" .
                          "📊 Status: {$statusMessage}\n" .
                          "📅 Dibuat: " . date('d-m-Y H:i', strtotime($letter->created_at));

                if (!empty($adminNotes)) {
                    $message .= "\n\n📝 Catatan admin: {$adminNotes}";
                }

                $response = [
                    'status' => 'success',
                    'message' => $message,
                    'letter_status' => $letter->status,
                    'admin_notes' => $adminNotes,
                    'letter_data' => $letter,
                ];

                // Jika status completed dan ada file PDF, tambahkan link download
                if ($letter->status === 'completed' && !empty($letter->pdf_path)) {
                    $downloadUrl = url('storage/' . $letter->pdf_path);
                    $response['download_url'] = $downloadUrl;
                    $response['message'] .= "\n\n📄 Surat dapat diunduh menggunakan tombol di bawah ini.";
                }

                return response()->json($response);
            }
        } catch (\Exception $e) {
            Log::error('Error checking letter status: ' . $e->getMessage());
        }

        return response()->json([
            'status' => 'error',
            'message' => "❌ Surat dengan nomor antrian {$queueNumber} tidak ditemukan.\n\nPastikan nomor antrian yang Anda masukkan benar atau hubungi petugas desa untuk bantuan lebih lanjut.",
        ], 404);
    }

    /**
     * Method untuk download surat PDF - ENHANCED VERSION
     */
    public function downloadLetter(Request $request)
    {
        $queueNumber = $request->input('queue_number');

        if (empty($queueNumber)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Nomor antrian harus diisi.'
            ], 400);
        }

        try {
            $letter = DB::table('chatbot_letters')
                ->where('queue_number', $queueNumber)
                ->where('status', 'completed')
                ->first();

            if (!$letter) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Surat tidak ditemukan atau belum selesai diproses.'
                ], 404);
            }

            if (empty($letter->pdf_path)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'File PDF surat tidak tersedia.'
                ], 404);
            }

            $filePath = storage_path('app/public/' . $letter->pdf_path);

            if (!file_exists($filePath)) {
                Log::error('PDF file not found', [
                    'queue_number' => $queueNumber,
                    'pdf_path' => $letter->pdf_path,
                    'full_path' => $filePath
                ]);

                return response()->json([
                    'status' => 'error',
                    'message' => 'File PDF tidak ditemukan di server.'
                ], 404);
            }

            return response()->download($filePath);

        } catch (\Exception $e) {
            Log::error('Error downloading letter: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat mengunduh surat.'
            ], 500);
        }
    }

    /**
     * TAMBAHAN: Method untuk handle direct download via URL
     */
    public function downloadLetterDirect($queueNumber)
    {
        try {
            $letter = DB::table('chatbot_letters')
                ->where('queue_number', $queueNumber)
                ->where('status', 'completed')
                ->first();

            if (!$letter) {
                return redirect()->back()->with('error', 'Surat tidak ditemukan atau belum selesai diproses.');
            }

            if (empty($letter->pdf_path)) {
                return redirect()->back()->with('error', 'File PDF surat tidak tersedia.');
            }

            $filePath = storage_path('app/public/' . $letter->pdf_path);

            if (!file_exists($filePath)) {
                Log::error('PDF file not found for direct download', [
                    'queue_number' => $queueNumber,
                    'pdf_path' => $letter->pdf_path,
                    'full_path' => $filePath
                ]);

                return redirect()->back()->with('error', 'File PDF tidak ditemukan di server.');
            }

            $fileName = basename($letter->pdf_path);

            // Log download activity
            Log::info('Letter downloaded directly', [
                'queue_number' => $queueNumber,
                'file_name' => $fileName,
                'user_ip' => request()->ip()
            ]);

            return response()->download($filePath, $fileName, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $fileName . '"'
            ]);

        } catch (\Exception $e) {
            Log::error('Error downloading letter direct: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengunduh surat.');
        }
    }

    /**
     * Menghasilkan nomor antrian unik - ENHANCED VERSION
     */
    private function generateQueueNumber()
    {
        $prefix = env('CHATBOT_QUEUE_NUMBER_PREFIX', 'DESA-') . date('Ymd');

        try {
            $lastLetter = DB::table('chatbot_letters')
                ->where('queue_number', 'like', $prefix . '%')
                ->orderBy('queue_number', 'desc')
                ->first();

            if ($lastLetter) {
                $lastNumber = (int) substr($lastLetter->queue_number, strlen($prefix));
                $newNumber = $lastNumber + 1;
            } else {
                $newNumber = 1;
            }
        } catch (\Exception $e) {
            Log::warning('Error getting last queue number: ' . $e->getMessage());
            $newNumber = random_int(1000, 9999);
        }

        $queueNumber = $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

        Log::info('Generated queue number', [
            'queue_number' => $queueNumber,
            'prefix' => $prefix,
            'number' => $newNumber
        ]);

        return $queueNumber;
    }

    /**
     * TAMBAHAN: Method untuk mendapatkan statistik chatbot (optional)
     */
    public function getChatbotStats()
    {
        try {
            $stats = [
                'total_letters' => DB::table('chatbot_letters')->count(),
                'completed_letters' => DB::table('chatbot_letters')->where('status', 'completed')->count(),
                'pending_letters' => DB::table('chatbot_letters')->where('status', 'pending')->count(),
                'today_letters' => DB::table('chatbot_letters')->whereDate('created_at', today())->count(),
                'letter_types' => DB::table('chatbot_letters')
                    ->select('letter_type', DB::raw('count(*) as count'))
                    ->groupBy('letter_type')
                    ->get(),
            ];

            return response()->json([
                'status' => 'success',
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting chatbot stats: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengambil statistik chatbot'
            ], 500);
        }
    }

    public function hasil()
    {
        return view('frontend.home.hasil');
    }
    public function debugPendidikanData(Request $request)
    {
        $nik = $request->input('nik');

        if (!$nik) {
            return response()->json(['error' => 'NIK required']);
        }

        $warga = Warga::where('nik', $nik)->first();

        if (!$warga) {
            return response()->json(['error' => 'Warga not found']);
        }

        return response()->json([
            'nik' => $warga->nik,
            'nama' => $warga->nama,
            'pendidikan_value' => $warga->pendidikan,
            'pendidikan_type' => gettype($warga->pendidikan),
            'pendidikan_length' => strlen($warga->pendidikan ?? ''),
            'all_attributes' => $warga->getAttributes()
        ]);
    }
}