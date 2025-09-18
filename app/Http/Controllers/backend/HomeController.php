<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Warga;
use App\Models\Comment;
use App\Models\IdentitasRw;
use App\Models\IdentitasRt;
use App\Models\Dusun;
use App\Models\Laporan;
use App\Models\Surat;
use App\Models\SuratPindahPenduduk;
use App\Models\ChatbotLetter;

class HomeController extends Controller
{
    public function index()
    {
        $totalPostingan = Post::count();
        // Menghitung total warga dengan status tertentu
        $totalWarga = Warga::whereIn('kependudukan', ['TETAP', 'PENDATANG', 'BELUM MENGISI'])->count();
        $tidakTetap = Warga::whereIn('kependudukan', ['TIDAK TETAP'])->count();
        $totalKomentar  = Comment::count();
        $dusun          = Dusun::count();
        $rw             = IdentitasRw::count();
        $rt             = IdentitasRt::count();

        // Menghitung jumlah KK unik (tidak termasuk yang 0 dan NULL)
        $totalKK = Warga::whereNotNull('nomor_kk')->where('nomor_kk', '!=', 0)->distinct()->count('nomor_kk');

        // Menghitung jumlah warga dengan nomor_kk = 0 atau NULL
        $totalKKInvalid = Warga::where(function ($query) {
            $query->whereNull('nomor_kk')->orWhere('nomor_kk', 0);
        })->count();

        $totalDraft = Post::where('status', 0)->count();
        $totalLaporan = Laporan::count();
        // Menghitung jumlah warga dengan dusun_id, identitas_rw_id, atau identitas_rt_id NULL
        $totalWargaNullIdentitas = Warga::whereNull('dusun_id')
        ->orWhereNull('identitas_rw_id')
        ->orWhereNull('identitas_rt_id')
        ->count();
         // Menghitung jumlah layanan Surat dan SuratPindahPenduduk
        $totalLayananSurat = Surat::count() + SuratPindahPenduduk::count(); // Menghitung total surat dari kedua model
        $jumlahLakiLaki = Warga::where('jenis_kelamin', 'Laki-laki')->count();
        $jumlahPerempuan = Warga::where('jenis_kelamin', 'Perempuan')->count();
        // Data ChatbotLetter yang baru ditambahkan
        $totalChatbotLetters = ChatbotLetter::count();
        $pendingChatbotLetters = ChatbotLetter::where('status', 'pending')->count();
        $processingChatbotLetters = ChatbotLetter::where('status', 'processing')->count();
        $completedChatbotLetters = ChatbotLetter::where('status', 'completed')->count();
        $rejectedChatbotLetters = ChatbotLetter::where('status', 'rejected')->count();

        return view('backend.home.index', compact(
            'totalPostingan', 'totalWarga', 'totalKomentar', 'dusun', 'rw', 'rt', 'totalKK', 'totalKKInvalid', 'totalDraft', 'totalLaporan', 'tidakTetap','totalWargaNullIdentitas', 'jumlahLakiLaki', 'jumlahPerempuan', 'totalChatbotLetters',
            'pendingChatbotLetters',
            'processingChatbotLetters',
            'completedChatbotLetters',
            'rejectedChatbotLetters'

        ));
    }

}
