<?php
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
//frontend
use App\Http\Controllers\frontend\HomeController  as frontendHomeController;
use App\Http\Controllers\frontend\PemerintahController  as frontendPemerintahController;
use App\Http\Controllers\frontend\PostController;
use App\Http\Controllers\frontend\CommentController;
use App\Http\Controllers\frontend\DemografiController;
use App\Http\Controllers\frontend\VisiMisiController;
use App\Http\Controllers\frontend\SejarahController;
use App\Http\Controllers\frontend\BeritaController;
use App\Http\Controllers\frontend\LayananMandiriController;
use App\Http\Controllers\frontend\APBDController  as frontendAPBDController ;
use App\Http\Controllers\frontend\WilayahController ;
use App\Http\Controllers\frontend\IdentitasRtController  as frontendIdentitasRtController ;
use App\Http\Controllers\frontend\PekerjaanController  as frontendPekerjaanController ;
use App\Http\Controllers\frontend\PerkawinanController  as frontendPerkawinanController ;
use App\Http\Controllers\frontend\AgamaController  as frontendAgamaController ;
use App\Http\Controllers\frontend\JenisKelaminController  as frontendJenisKelaminController ;
use App\Http\Controllers\frontend\KewarganegaraanController  as frontendKewarganegaraanController ;
use App\Http\Controllers\frontend\KependudukanController  as frontendKependudukanController ;
use App\Http\Controllers\frontend\GolDarahController  as frontendGolDarahController ;
use App\Http\Controllers\frontend\UmurController  as frontendUmurController ;
use App\Http\Controllers\frontend\PendidikanController  as frontendPendidikanController ;
use App\Http\Controllers\frontend\RiwayatCacatController  as frontendRiwayatCacatController ;
use App\Http\Controllers\frontend\RiwayatPenyakitController  as frontendRiwayatPenyakitController ;
use App\Http\Controllers\frontend\KBController  as frontendKBController ;
use App\Http\Controllers\frontend\MapController  as frontendMapController ;
use App\Http\Controllers\frontend\PosyanduController  as frontendPosyanduController ;
// backend
use App\Http\Controllers\backend\KategoriController;
use App\Http\Controllers\backend\SaranaPrasaranaController;
use App\Http\Controllers\backend\SaranaTempatTinggalController;
use App\Http\Controllers\backend\FasilitasUmumController;
use App\Http\Controllers\backend\KemasyarakatanController;
use App\Http\Controllers\backend\SaranaPendidikanController;
use App\Http\Controllers\backend\SaranaUsahaController;
use App\Http\Controllers\backend\UsahaController;
use App\Http\Controllers\backend\CommentController as backendCommentController;
use App\Http\Controllers\backend\PostController as backendPostController;
use App\Http\Controllers\backend\HomeController as backendHomeController;
use App\Http\Controllers\backend\PemerintahController as backendPemerintahController;
use App\Http\Controllers\backend\APBDController  as backendAPBDController ;
use App\Http\Controllers\backend\DusunController  as backendDusunController ;
use App\Http\Controllers\backend\IdentitasRWController  as backendIdentitasRWController ;
use App\Http\Controllers\backend\IdentitasRtController  as backendIdentitasRtController ;
use App\Http\Controllers\backend\PosyanduController  as backendPosyanduController ;
use App\Http\Controllers\backend\PosyanduHasilController  as backendPosyanduHasilController ;
use App\Http\Controllers\backend\LaporanController;
use App\Http\Controllers\backend\MapController  as backendMapController ;
use App\Http\Controllers\backend\WargaController  as backendWargaController ;
use App\Http\Controllers\backend\SuratController  as backendSuratController ;
use App\Http\Controllers\backend\KartuKeluargaController  as backendKartuKeluargaController ;
use App\Http\Controllers\backend\ChatbotLetterController ;
// statistik
use App\Http\Controllers\backend\statistik\AgamaController  as backendAgamaController ;
use App\Http\Controllers\backend\statistik\KBController  as backendKBController ;
use App\Http\Controllers\backend\statistik\GolDarahController  as backendGolDarahController ;
use App\Http\Controllers\backend\statistik\KewarganegaraanController  as backendKewarganegaraanController ;
use App\Http\Controllers\backend\statistik\JenisKelaminController  as backendJenisKelaminController ;
use App\Http\Controllers\backend\statistik\PendidikanController  as backendPendidikanController ;
use App\Http\Controllers\backend\statistik\PekerjaanController  as backendPekerjaanController ;
use App\Http\Controllers\backend\statistik\PerkawinanController  as backendPerkawinanController ;
use App\Http\Controllers\backend\statistik\KependudukanController  as backendKependudukanController ;
use App\Http\Controllers\backend\statistik\RiwayatCacatController  as backendRiwayatCacatController ;
use App\Http\Controllers\backend\statistik\RiwayatPenyakitController  as backendRiwayatPenyakitController ;

use App\Models\User;
use Illuminate\Support\Facades\Route;





/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/




Route::name("frontend.")->group(function () {
    Route::get("/", [frontendHomeController::class, "index"])->name("home");
    Route::get("/hasil", [frontendHomeController::class, "hasil"])->name("hasil");
    Route::get('/cek-nik', [frontendHomeController::class, 'cekNik'])->name('cek.nik');
    Route::get("/posting/{slug}", [PostController::class, "index"])->name("posting");
    // frontend - Layanan Mandiri
        // frontend - Layanan Mandiri
        Route::get('/layanan-mandiri', function () {
            return redirect()->route('frontend.home');
        });
    Route::post('/layanan-mandiri/login', [LayananMandiriController::class, 'login'])->name('layanan.mandiri.login');
    Route::post('/layanan-mandiri/logout', [LayananMandiriController::class, 'logout'])->name('layanan.mandiri.logout');
    Route::get('/layanan-mandiri/profile', [LayananMandiriController::class, 'profile'])->name('layanan.mandiri.profile');
    Route::get('/layanan-mandiri/bantuan', [LayananMandiriController::class, 'bantuan'])->name('layanan.mandiri.bantuan');
    Route::post('/layanan-mandiri/update-bantuan', [LayananMandiriController::class, 'updateBantuan'])->name('layanan.mandiri.update-bantuan');
    Route::get('/layanan-mandiri/cetak-biodata', [LayananMandiriController::class, 'cetakBiodata'])->name('layanan.mandiri.cetak_biodata');
    Route::get('/layanan-mandiri/cetak-kk/{id}', [LayananMandiriController::class, 'cetakKK'])->name('layanan.mandiri.cetakKK');
    Route::get('/layanan-mandiri/laporan', [LayananMandiriController::class, 'laporan'])->name('layanan.mandiri.laporan');
    Route::post('/layanan-mandiri/laporan', [LayananMandiriController::class, 'storeLaporan'])->name('layanan.mandiri.storeLaporan');

    // surat
    Route::get('/layanan-mandiri/surat', [LayananMandiriController::class, 'surat'])->name('layanan.mandiri.surat');
    Route::get('/layanan-mandiri/suratpengantar', [LayananMandiriController::class, 'suratpengantar'])->name('layanan.mandiri.suratpengantar');
    Route::post('/layanan-mandiri/suratpdf', [LayananMandiriController::class, 'storesurat'])->name('layanan.mandiri.storesurat');
    Route::get('/layanan-mandiri/suratketeranganpindahpenduduk', [LayananMandiriController::class, 'suratketeranganpindahpenduduk'])->name('layanan.mandiri.suratketeranganpindahpenduduk');
    Route::post('/layanan-mandiri/storesuratketeranganpindahpendudukpdf', [LayananMandiriController::class, 'storesuratketeranganpindahpenduduk'])->name('layanan.mandiri.storesuratketeranganpindahpenduduk');

    // Routes untuk Chatbot API
    Route::post('/chatbot/message', [frontendHomeController::class, 'chatbotMessage'])->name('chatbot.message');
    Route::post('/chatbot/submit-form', [frontendHomeController::class, 'submitForm'])->name('chatbot.submit-form');
    Route::post('/chatbot/check-status', [frontendHomeController::class, 'checkStatus'])->name('chatbot.check-status');
    // Route baru untuk download surat
    Route::get('/chatbot/download-letter', [frontendHomeController::class, 'downloadLetter'])->name('chatbot.downloadLetter');
    // Optional: Direct download via URL
    Route::get('/download/{queueNumber}', [frontendHomeController::class, 'downloadLetterDirect'])
        ->name('chatbot.downloadLetterDirect')
        ->where('queueNumber', 'DESA-[0-9]+');
    Route::post('/validate-nik', [frontendHomeController::class, 'validateNik'])->name('validate-nik');
    // Route::get('/layanan-mandiri/artikel', [LayananMandiriController::class, 'artikel'])->name('layanan.mandiri.artikel');
    // Route::post('/layanan-mandiri/artikel', [LayananMandiriController::class, 'storeArtikel'])->name('layanan.mandiri.storeArtikel');

        Route::post('/debug-pendidikan', [HomeController::class, 'debugPendidikanData']);


    // frontend - Menyimpan Komentar
    Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::get('/demografi-desa-cikedokan', [DemografiController::class, 'index'])->name('demografi');
    Route::get('/visi-misi-desa-cikedokan', [VisiMisiController::class, 'index'])->name('visimisi');
    Route::get('/sejarah-desa-cikedokan', [SejarahController::class, 'index'])->name('sejarah');
    Route::get('/pemerintah', [frontendPemerintahController::class, 'index'])->name('pemerintah');
    Route::get('/berita', [BeritaController::class, 'index'])->name('berita');
    Route::get('/kategori/{slug}', [BeritaController::class, 'kategori'])->name('kategori');
    Route::get('/apbd', [frontendAPBDController::class, 'index'])->name('apbd');
    Route::get('/wilayah', [WilayahController::class, 'index'])->name('wilayah');
    Route::get('/identitasrt', [frontendIdentitasRtController::class, 'index'])->name('identitasrt');
    Route::get("statistik/1", [frontendPekerjaanController::class, 'index'])->name('pekerjaan.index');
    Route::get("statistik/2", [frontendPerkawinanController::class, 'index'])->name('perkawinan.index');
    Route::get("statistik/3", [frontendAgamaController::class, 'index'])->name('agama.index');
    Route::get("statistik/4", [frontendJenisKelaminController::class, 'index'])->name('jeniskelamin.index');
    Route::get("statistik/5", [frontendKewarganegaraanController::class, 'index'])->name('kewarganegaraan.index');
    Route::get("statistik/6", [frontendKependudukanController::class, 'index'])->name('kependudukan.index');
    Route::get("statistik/7", [frontendGolDarahController::class, 'index'])->name('goldarah.index');
    Route::get("statistik/8", [frontendUmurController::class, 'index'])->name('umur.index');
    Route::get("statistik/9", [frontendPendidikanController::class, 'index'])->name('pendidikan.index');
    Route::get("statistik/10", [frontendRiwayatCacatController::class, 'index'])->name('riwayatcacat.index');
    Route::get("statistik/11", [frontendRiwayatPenyakitController::class, 'index'])->name('riwayatpenyakit.index');
    Route::get("statistik/12", [frontendKBController::class, 'index'])->name('akseptorkb.index');
    Route::get("peta", [frontendMapController::class, 'index'])->name('peta.index');
    Route::get("posyandu", [frontendPosyanduController::class, 'index'])->name('posyandu.index');
});


// metode nya get lalu masukkan namespace AuthController
// attribute name merupakan penamaan dari route yang kita buat
// kita tinggal panggil fungsi route(name) pada layout atau controller
Route::get('login', [AuthController::class,'index'])->name('login');
Route::get('signup', [AuthController::class,'register'])->name('signup');
Route::post('proses_login', [AuthController::class,'proses_login'])->name('proses_login');
Route::get('logout', [AuthController::class,'logout'])->name('logout');

Route::post('proses_register',[AuthController::class,'proses_register'])->name('proses_register');

// Lupa password
// Route untuk menampilkan form lupa kata sandi
Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');

// Route untuk mengirimkan email reset
Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

// Route untuk menampilkan form reset kata sandi
Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');

// Route untuk mengupdate kata sandi
Route::post('reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

// kita atur juga untuk middleware menggunakan group pada routing
// didalamnya terdapat group untuk mengecek kondisi login
// jika user yang login merupakan super-admin maka akan diarahkan ke SuperAdminController
// jika user yang login merupakan admin biasa maka akan diarahkan ke AdminController
Route::group(['middleware' => ['auth']], function () {
    Route::group(['middleware' => ['cek_login:super-admin']], function () {
        Route::resource('super-admin', SuperAdminController::class);
    });
    Route::group(['middleware' => ['cek_login:admin']], function () {
        Route::resource('admin', AdminController::class);
    });
});
Route::name("backend.")->prefix("/backend")->middleware(["auth"])->group(function () {

    Route::get("/", [backendHomeController::class, "index"])->name("home");

    Route::resource("posting", backendPostController::class);
    Route::get('/posts/trash', [backendPostController::class, 'trash'])->name('posting.trash');
    Route::put('/posts/{id}/restore', [backendPostController::class, 'restore'])->name('posting.restore');
    Route::delete('/posts/{id}/force-delete', [backendPostController::class, 'forceDelete'])->name('posting.forceDelete');

    Route::resource("kategori", KategoriController::class);
    Route::resource("saranaprasarana", SaranaPrasaranaController::class);
    Route::resource("saranatempattinggal", SaranaTempatTinggalController::class);
    Route::resource("fasilitasumum", FasilitasUmumController::class);
    Route::resource("kemasyarakatan", KemasyarakatanController::class);
    Route::resource("usaha", UsahaController::class);
    Route::resource("saranapendidikan", SaranaPendidikanController::class);
    Route::resource("saranausaha", SaranaUsahaController::class);
    Route::resource("comments", backendCommentController::class)->except(['create', 'edit', 'show']);
    Route::resource("pemerintah", backendPemerintahController::class);
    Route::resource("apbd", backendAPBDController::class);
    Route::resource("dusun", backendDusunController::class);
    Route::resource("identitasrw", backendIdentitasRWController::class);
    Route::resource("identitasrt", backendIdentitasRtController::class);
    Route::resource("posyandu", backendPosyanduController::class);
    Route::resource("posyanduhasil", backendPosyanduHasilController::class);


    //warga
    Route::get("warga/inactive", [backendWargaController::class, 'inactive'])->name('warga.inactive');
    Route::get('/warga/cetak/{id}', [backendWargaController::class, 'cetakPDF'])->name('warga.cetak');
    Route::resource("warga", backendWargaController::class);

    Route::get('/get-rw/{dusun_id}', [backendWargaController::class, 'getRwByDusun']);
    Route::get('/get-rt/{rw_id}', [backendWargaController::class, 'getRtByRw']);
    Route::get('/get-rt-by-rw', [backendWargaController::class, 'getFilterRtByRw'])->name('get.rt.by.rw');
    // kartu keluarga
    Route::get('/kartukeluarga/tidak-aktif', [backendKartuKeluargaController::class, 'showTidakAktif'])->name('kartukeluarga.tidak_aktif');
    Route::get('/kartukeluarga/detailtidakaktif/{id}', [backendKartuKeluargaController::class, 'detailtidakaktif'])
    ->name('kartukeluarga.detailtidakaktif');
    Route::resource("kartukeluarga", backendKartuKeluargaController::class);
    Route::get('/get-rw/{dusun_id}', [backendKartuKeluargaController::class, 'getRwByDusun']);
    Route::get('/get-rt/{rw_id}', [backendKartuKeluargaController::class, 'getRtByRw']);
    // Route untuk update hubungan via AJAX
    Route::put('/kartukeluarga/update-hubungan/{id}', [backendKartuKeluargaController::class, 'updateHubungan'])
    ->name('kartukeluarga.updateHubungan');
    Route::delete('/backend/kartukeluarga/bulk-destroy', [backendKartuKeluargaController::class, 'bulkDestroy'])
    ->name('kartukeluarga.bulkDestroy');

    // Route untuk tambah anggota keluarga, parameter $id adalah id kepala keluarga
    Route::post('/kartukeluarga/tambah-anggota/{id}', [backendKartuKeluargaController::class, 'tambahAnggota'])
        ->name('kartukeluarga.tambahAnggota');
    Route::get('/kartukeluarga/detail/{id}', [backendKartuKeluargaController::class, 'detail'])
    ->name('kartukeluarga.detail');
    Route::get('/kartukeluarga/cetak/{id}', [backendKartuKeluargaController::class, 'cetakKK'])
    ->name('kartukeluarga.cetak');
    Route::get('/unduh/{kk_id}', [backendKartuKeluargaController::class, 'unduh'])->name('kartukeluarga.unduh');
    Route::post('/kartu-keluarga/storekkbaru', [backendKartuKeluargaController::class, 'storekkbaru'])->name('kartukeluarga.storekkbaru');
    // web.php (Route)
    Route::delete('/kartukeluarga/{id}', [backendKartuKeluargaController::class, 'destroy'])->name('kartukeluarga.destroy');
    Route::post('/backend/kartukeluarga/update-alamat', [backendKartuKeluargaController::class, 'updateAlamat'])->name('kartukeluarga.updateAlamat');

    Route::resource("peta", backendMapController::class);

    Route::get("laporan", [LaporanController::class, 'index'])->name('laporan.index');
    // Statistik
    Route::get("agama", [backendAgamaController::class, 'index'])->name('agama.index');
    Route::get("akseptorkb", [backendKBController::class, 'index'])->name('akseptorkb.index');
    Route::get("goldarah", [backendGolDarahController::class, 'index'])->name('goldarah.index');
    Route::get("kewarganegaraan", [backendKewarganegaraanController::class, 'index'])->name('kewarganegaraan.index');
    Route::get("jeniskelamin", [backendJenisKelaminController::class, 'index'])->name('jeniskelamin.index');
    Route::get("pendidikan", [backendPendidikanController::class, 'index'])->name('pendidikan.index');
    Route::get("pekerjaan", [backendPekerjaanController::class, 'index'])->name('pekerjaan.index');
    Route::get("perkawinan", [backendPerkawinanController::class, 'index'])->name('perkawinan.index');
    Route::get("kependudukan", [backendKependudukanController::class, 'index'])->name('kependudukan.index');
    Route::get("riwayatcacat", [backendRiwayatCacatController::class, 'index'])->name('riwayatcacat.index');
    Route::get("riwayatpenyakit", [backendRiwayatPenyakitController::class, 'index'])->name('riwayatpenyakit.index');
    //surat
    Route::get("surat", [backendSuratController::class, 'index'])->name('surat.index');
    Route::get('surat/details/{warga_id}', [backendSuratController::class, 'showSuratDetails'])->name('surat.details');
    Route::get('surat/download/{warga_id}/{nomor_surat}', [backendSuratController::class, 'downloadSurat'])->name('surat.download');
    // Cetak Surat
    Route::get('surat/cetak', [backendSuratController::class, 'cetak_surat'])->name('surat.cetak');
    // Surat Pengantar
    Route::get('surat/suratpengantar', [backendSuratController::class, 'suratpengantar'])->name('surat.suratpengantar');
    // Route untuk menyimpan surat pengantar
    Route::post('surat/suratpengantar/store', [backendSuratController::class, 'storesuratpengantar'])->name('surat.suratpengantar.store');
    // Surat Pindah Penduduk
    Route::get('surat/suratketeranganpindahpenduduk', [backendSuratController::class, 'suratketeranganpindahpenduduk'])->name('surat.suratketeranganpindahpenduduk');
    // Route untuk menyimpan surat pindah penduduk
    Route::post('surat/suratketeranganpindahpenduduk/store', [backendSuratController::class, 'storesuratketeranganpindahpenduduk'])->name('surat.storesuratketeranganpindahpenduduk');

    // Surat Pindah
    Route::get('surat/suratkurangmampu', [backendSuratController::class, 'suratketerangankurangmampu'])->name('surat.suratketerangankurangmampu');
    // Route untuk menyimpan surat pengantar
    Route::post('surat/suratkurangmampu/store', [backendSuratController::class, 'storesuratketerangankurangmampu'])->name('surat.storesuratketerangankurangmampu.store');

    Route::get('/backend/warga/select2', [backendSuratController::class, 'getWargaSelect2'])->name('warga.select2');

    // Routes untuk manajemen surat dari chatbot
    Route::get('/chatbot-letters', [ChatbotLetterController::class, 'index'])->name('chatbot-letters.index');
    Route::get('/chatbot-letters/{id}', [ChatbotLetterController::class, 'show'])->name('chatbot-letters.show');
    Route::put('/chatbot-letters/{id}/status', [ChatbotLetterController::class, 'updateStatus'])->name('chatbot-letters.update-status');
    Route::get('/chatbot-letters/export', [ChatbotLetterController::class, 'export'])->name('chatbot-letters.export');
    Route::get('/chatbot-letters/report', [ChatbotLetterController::class, 'report'])->name('chatbot-letters.report');



});
Route::get("warga/export", [backendWargaController::class, 'exportExcel'])->name('warga.export');
Route::get("warga/export-filtered", [backendWargaController::class, 'exportFilteredExcel'])->name('warga.export.filtered');