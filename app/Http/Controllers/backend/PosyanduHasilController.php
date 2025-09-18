<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\PosyanduHasil;
use Illuminate\Http\Request;

class PosyanduHasilController extends Controller
{
        /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $nomor = $request->input('nomor');
        $data = PosyanduHasil::when($nomor, function ($query) use ($nomor) {
            return $query->where('nomor', $nomor);
        })->get();

        return view('backend.posyandu.hasil', compact('data'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.posyandu.datahasiltambah');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'nomor' => 'required|integer',
            'bulan' => 'required|string|max:255',
            'jumlah' => 'nullable|integer',
            'periksa_diri' => 'nullable|integer',
            'dapat_fe' => 'nullable|integer',
            'ibu_menyusui' => 'nullable|integer',
            'kondom' => 'nullable|integer',
            'pil' => 'nullable|integer',
            'suntik' => 'nullable|integer',
            'semua_balita' => 'nullable|integer',
            'punya_kms' => 'nullable|integer',
            'yang_ditimbang' => 'nullable|integer',
            'yang_naik' => 'nullable|integer',
            'yang_bgm' => 'nullable|integer',
            'vit_a' => 'nullable|integer',
            'kms_keluar' => 'nullable|integer',
            'fe_1' => 'nullable|integer',
            'fe_2' => 'nullable|integer',
            'pmt' => 'nullable|integer',
            'bcg' => 'nullable|integer',
            'dpt_i' => 'nullable|integer',
            'dpt_ii' => 'nullable|integer',
            'dpt_iii' => 'nullable|integer',
            'polio_i' => 'nullable|integer',
            'polio_ii' => 'nullable|integer',
            'polio_iii' => 'nullable|integer',
            'polio_iv' => 'nullable|integer',
            'campak' => 'nullable|integer',
            'hepatitis_i' => 'nullable|integer',
            'hepatitis_ii' => 'nullable|integer',
            'hepatitis_iii' => 'nullable|integer',
            'tt_i' => 'nullable|integer',
            'tt_ii' => 'nullable|integer',
            'jumlah_balita_1' => 'nullable|integer',
            'diare_dapat_oralit' => 'nullable|integer',
            'jumlah_balita_2' => 'nullable|integer',
        ], [
            'nomor.required' => 'Nomor harus diisi.',
            'nomor.integer' => 'Nomor harus berupa angka.',
            'bulan.required' => 'Bulan harus diisi.',
            'bulan.string' => 'Bulan harus berupa teks.',
            'bulan.max' => 'Bulan tidak boleh lebih dari 255 karakter.',
            'jumlah.integer' => 'Jumlah harus berupa angka.',
            'periksa_diri.integer' => 'Periksa diri harus berupa angka.',
            'dapat_fe.integer' => 'Dapat FE harus berupa angka.',
            'ibu_menyusui.integer' => 'Ibu menyusui harus berupa angka.',
            'kondom.integer' => 'Kondom harus berupa angka.',
            'pil.integer' => 'Pil harus berupa angka.',
            'suntik.integer' => 'Suntik harus berupa angka.',
            'semua_balita.integer' => 'Semua balita harus berupa angka.',
            'punya_kms.integer' => 'Punya KMS harus berupa angka.',
            'yang_ditimbang.integer' => 'Yang ditimbang harus berupa angka.',
            'yang_naik.integer' => 'Yang naik harus berupa angka.',
            'yang_bgm.integer' => 'Yang BGM harus berupa angka.',
            'vit_a.integer' => 'Vit A harus berupa angka.',
            'kms_keluar.integer' => 'KMS keluar harus berupa angka.',
            'fe_1.integer' => 'FE 1 harus berupa angka.',
            'fe_2.integer' => 'FE 2 harus berupa angka.',
            'pmt.integer' => 'PMT harus berupa angka.',
            'bcg.integer' => 'BCG harus berupa angka.',
            'dpt_i.integer' => 'DPT I harus berupa angka.',
            'dpt_ii.integer' => 'DPT II harus berupa angka.',
            'dpt_iii.integer' => 'DPT III harus berupa angka.',
            'polio_i.integer' => 'Polio I harus berupa angka.',
            'polio_ii.integer' => 'Polio II harus berupa angka.',
            'polio_iii.integer' => 'Polio III harus berupa angka.',
            'polio_iv.integer' => 'Polio IV harus berupa angka.',
            'campak.integer' => 'Campak harus berupa angka.',
            'hepatitis_i.integer' => 'Hepatitis I harus berupa angka.',
            'hepatitis_ii.integer' => 'Hepatitis II harus berupa angka.',
            'hepatitis_iii.integer' => 'Hepatitis III harus berupa angka.',
            'tt_i.integer' => 'TT I harus berupa angka.',
            'tt_ii.integer' => 'TT II harus berupa angka.',
            'jumlah_balita_1.integer' => 'Jumlah balita 1 harus berupa angka.',
            'diare_dapat_oralit.integer' => 'Diare dapat oralit harus berupa angka.',
            'jumlah_balita_2.integer' => 'Jumlah balita 2 harus berupa angka.',
        ]);

        // Simpan data ke database
        PosyanduHasil::create($request->all());

        // Redirect to the index page with a success message
        return redirect()->route('backend.posyanduhasil.index')->with('success', 'Data Hasil Posyandu berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Retrieve the posyandu data record by its ID
        $PosyanduHasil = PosyanduHasil::findOrFail($id);

        // Return the data to a view with the specified ID
        return view('backend.posyandu.showhasil', compact('PosyanduHasil'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Retrieve the posyandu data record by its ID
        $PosyanduHasil = PosyanduHasil::findOrFail($id);

        // Return the data to the edit view with the specified ID
        return view('backend.posyandu.hasiledit', compact('PosyanduHasil'));
    }

    /**
     * Update the specified resource in storage.
     */
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nomor' => 'required|integer',
            'bulan' => 'required|string|max:255',
            'jumlah' => 'nullable|integer',
            'periksa_diri' => 'nullable|integer',
            'dapat_fe' => 'nullable|integer',
            'ibu_menyusui' => 'nullable|integer',
            'kondom' => 'nullable|integer',
            'pil' => 'nullable|integer',
            'suntik' => 'nullable|integer',
            'semua_balita' => 'nullable|integer',
            'punya_kms' => 'nullable|integer',
            'yang_ditimbang' => 'nullable|integer',
            'yang_naik' => 'nullable|integer',
            'yang_bgm' => 'nullable|integer',
            'vit_a' => 'nullable|integer',
            'kms_keluar' => 'nullable|integer',
            'fe_1' => 'nullable|integer',
            'fe_2' => 'nullable|integer',
            'pmt' => 'nullable|integer',
            'bcg' => 'nullable|integer',
            'dpt_i' => 'nullable|integer',
            'dpt_ii' => 'nullable|integer',
            'dpt_iii' => 'nullable|integer',
            'polio_i' => 'nullable|integer',
            'polio_ii' => 'nullable|integer',
            'polio_iii' => 'nullable|integer',
            'polio_iv' => 'nullable|integer',
            'campak' => 'nullable|integer',
            'hepatitis_i' => 'nullable|integer',
            'hepatitis_ii' => 'nullable|integer',
            'hepatitis_iii' => 'nullable|integer',
            'tt_i' => 'nullable|integer',
            'tt_ii' => 'nullable|integer',
            'jumlah_balita_1' => 'nullable|integer',
            'diare_dapat_oralit' => 'nullable|integer',
            'jumlah_balita_2' => 'nullable|integer',
        ], [
            'nomor.required' => 'Nomor harus diisi.',
            'nomor.integer' => 'Nomor harus berupa angka.',
            'bulan.required' => 'Bulan harus diisi.',
            'bulan.string' => 'Bulan harus berupa teks.',
            'bulan.max' => 'Bulan tidak boleh lebih dari 255 karakter.',
            'jumlah.integer' => 'Jumlah harus berupa angka.',
            'periksa_diri.integer' => 'Periksa diri harus berupa angka.',
            'dapat_fe.integer' => 'Dapat FE harus berupa angka.',
            'ibu_menyusui.integer' => 'Ibu menyusui harus berupa angka.',
            'kondom.integer' => 'Kondom harus berupa angka.',
            'pil.integer' => 'Pil harus berupa angka.',
            'suntik.integer' => 'Suntik harus berupa angka.',
            'semua_balita.integer' => 'Semua balita harus berupa angka.',
            'punya_kms.integer' => 'Punya KMS harus berupa angka.',
            'yang_ditimbang.integer' => 'Yang ditimbang harus berupa angka.',
            'yang_naik.integer' => 'Yang naik harus berupa angka.',
            'yang_bgm.integer' => 'Yang BGM harus berupa angka.',
            'vit_a.integer' => 'Vit A harus berupa angka.',
            'kms_keluar.integer' => 'KMS keluar harus berupa angka.',
            'fe_1.integer' => 'FE 1 harus berupa angka.',
            'fe_2.integer' => 'FE 2 harus berupa angka.',
            'pmt.integer' => 'PMT harus berupa angka.',
            'bcg.integer' => 'BCG harus berupa angka.',
            'dpt_i.integer' => 'DPT I harus berupa angka.',
            'dpt_ii.integer' => 'DPT II harus berupa angka.',
            'dpt_iii.integer' => 'DPT III harus berupa angka.',
            'polio_i.integer' => 'Polio I harus berupa angka.',
            'polio_ii.integer' => 'Polio II harus berupa angka.',
            'polio_iii.integer' => 'Polio III harus berupa angka.',
            'polio_iv.integer' => 'Polio IV harus berupa angka.',
            'campak.integer' => 'Campak harus berupa angka.',
            'hepatitis_i.integer' => 'Hepatitis I harus berupa angka.',
            'hepatitis_ii.integer' => 'Hepatitis II harus berupa angka.',
            'hepatitis_iii.integer' => 'Hepatitis III harus berupa angka.',
            'tt_i.integer' => 'TT I harus berupa angka.',
            'tt_ii.integer' => 'TT II harus berupa angka.',
            'jumlah_balita_1.integer' => 'Jumlah balita 1 harus berupa angka.',
            'diare_dapat_oralit.integer' => 'Diare dapat oralit harus berupa angka.',
            'jumlah_balita_2.integer' => 'Jumlah balita 2 harus berupa angka.',
        ]);

        $data = PosyanduHasil::findOrFail($id);
        $data->update($request->all());

        return redirect()->route('backend.posyanduhasil.index')->with('success', 'Data Hasil Posyandu berhasil diperbarui.');
    }



    /**
     * Remove the specified resource from storage.
     */
/**
 * Remove the specified resource from storage.
 */
    public function destroy(string $id)
    {
        // Retrieve the posyandu data record by its ID
        $PosyanduHasil = PosyanduHasil::findOrFail($id);

        // Delete the record
        $PosyanduHasil->delete();

        // Redirect back to the index page with a success message
        return redirect()->route('backend.posyanduhasil.index')->with('success', 'Data Hasil Posyandu berhasil dihapus.');
    }
}
