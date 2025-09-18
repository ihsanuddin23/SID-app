<?php

// frontend/PosyanduController.php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\PosyanduData;
use App\Models\PosyanduHasil;
use Illuminate\Http\Request;

class PosyanduController extends Controller
{
 public function index(Request $request)
    {
        // Mengambil nomor dari request
        $nomor = $request->input('nomor');

        // Query untuk PosyanduData (data umum Posyandu)
        $queryData = PosyanduData::query();

        if ($nomor) {
            $queryData->where('nomor', $nomor);
        }

        $posyanduData = $queryData->get();  // Mendapatkan data PosyanduData

        // Query untuk PosyanduHasil (data hasil Posyandu)
        $queryHasil = PosyanduHasil::query();

        if ($nomor) {
            $queryHasil->where('nomor', $nomor);
        }

        $posyanduHasilData = $queryHasil->get();  // Mendapatkan data PosyanduHasil

        // List untuk dropdown filter (Nomor dari 1 sampai 8)
        $nomorList = range(1, 8);

        // Mengirim data ke view
        return view('frontend.posyandu.index', [
            'posyanduData' => $posyanduData,
            'posyanduHasilData' => $posyanduHasilData,
            'nomorList' => $nomorList,
            'nomor' => $nomor
        ]);
    }
}