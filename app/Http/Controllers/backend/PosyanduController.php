<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PosyanduData;

class PosyanduController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Ambil data bulan dan nomor dari request
        $bulan = $request->input('bulan');
        $nomor = $request->input('nomor');

        // Query data dengan filter jika ada
        $query = PosyanduData::query();

        if ($bulan) {
            $query->where('bulan', $bulan);
        }

        if ($nomor) {
            $query->where('nomor', $nomor);
        }

        // Ambil data yang sudah difilter
        $posyanduData = $query->get();

        // Ambil daftar bulan dan nomor unik untuk dropdown
        $bulanList = PosyanduData::select('bulan')->distinct()->get();
        $nomorList = PosyanduData::select('nomor')->distinct()->get();

        return view('backend.posyandu.index', compact('posyanduData', 'bulanList', 'nomorList', 'bulan', 'nomor'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.posyandu.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the incoming data
        $validatedData = $request->validate([
            'nomor' => 'required|integer', // Validation for the nomor field
            'bulan' => 'required|string|max:255',
            'jumlah_bayi_0_12_bulan' => 'required|integer',
            'jumlah_balita_1_5_tahun' => 'required|integer',
            'jumlah_wus' => 'required|integer',
            'jumlah_pus' => 'required|integer',
            'jumlah_hamil' => 'required|integer',
            'jumlah_menyusui' => 'required|integer',
            'jumlah_bayi_lahir' => 'required|integer',
            'jumlah_bayi_meninggal' => 'required|integer',
            'jumlah_kematian_ibu_hamil' => 'required|integer',
            'jumlah_ibu_melahirkan' => 'required|integer',
            'jumlah_nifas' => 'required|integer',
            'jumlah_petugas_kader_pkk' => 'required|integer',
            'jumlah_petugas_plkb' => 'required|integer',
            'jumlah_petugas_medis_paramedis' => 'required|integer',
            'keterangan' => 'nullable|string',
        ], [
            // Custom validation messages
            'nomor.required' => 'Nomor harus diisi.',
            'nomor.integer' => 'Nomor harus berupa angka.',
            'bulan.required' => 'Bulan harus diisi.',
            'bulan.string' => 'Bulan harus berupa teks.',
            'bulan.max' => 'Bulan tidak boleh lebih dari 255 karakter.',
            'jumlah_bayi_0_12_bulan.required' => 'Jumlah bayi 0-12 bulan harus diisi.',
            'jumlah_bayi_0_12_bulan.integer' => 'Jumlah bayi 0-12 bulan harus berupa angka.',
            'jumlah_balita_1_5_tahun.required' => 'Jumlah balita 1-5 tahun harus diisi.',
            'jumlah_balita_1_5_tahun.integer' => 'Jumlah balita 1-5 tahun harus berupa angka.',
            'jumlah_wus.required' => 'Jumlah WUS harus diisi.',
            'jumlah_wus.integer' => 'Jumlah WUS harus berupa angka.',
            'jumlah_pus.required' => 'Jumlah PUS harus diisi.',
            'jumlah_pus.integer' => 'Jumlah PUS harus berupa angka.',
            'jumlah_hamil.required' => 'Jumlah ibu hamil harus diisi.',
            'jumlah_hamil.integer' => 'Jumlah ibu hamil harus berupa angka.',
            'jumlah_menyusui.required' => 'Jumlah ibu menyusui harus diisi.',
            'jumlah_menyusui.integer' => 'Jumlah ibu menyusui harus berupa angka.',
            'jumlah_bayi_lahir.required' => 'Jumlah bayi lahir harus diisi.',
            'jumlah_bayi_lahir.integer' => 'Jumlah bayi lahir harus berupa angka.',
            'jumlah_bayi_meninggal.required' => 'Jumlah bayi meninggal harus diisi.',
            'jumlah_bayi_meninggal.integer' => 'Jumlah bayi meninggal harus berupa angka.',
            'jumlah_kematian_ibu_hamil.required' => 'Jumlah kematian ibu hamil harus diisi.',
            'jumlah_kematian_ibu_hamil.integer' => 'Jumlah kematian ibu hamil harus berupa angka.',
            'jumlah_ibu_melahirkan.required' => 'Jumlah ibu melahirkan harus diisi.',
            'jumlah_ibu_melahirkan.integer' => 'Jumlah ibu melahirkan harus berupa angka.',
            'jumlah_nifas.required' => 'Jumlah ibu nifas harus diisi.',
            'jumlah_nifas.integer' => 'Jumlah ibu nifas harus berupa angka.',
            'jumlah_petugas_kader_pkk.required' => 'Jumlah kader PKK harus diisi.',
            'jumlah_petugas_kader_pkk.integer' => 'Jumlah kader PKK harus berupa angka.',
            'jumlah_petugas_plkb.required' => 'Jumlah petugas PLKB harus diisi.',
            'jumlah_petugas_plkb.integer' => 'Jumlah petugas PLKB harus berupa angka.',
            'jumlah_petugas_medis_paramedis.required' => 'Jumlah petugas medis paramedis harus diisi.',
            'jumlah_petugas_medis_paramedis.integer' => 'Jumlah petugas medis paramedis harus berupa angka.',
            'keterangan.string' => 'Keterangan harus berupa teks.',
        ]);

        // Store the data in the database
        PosyanduData::create([
            'nomor' => $request->nomor, // Save the nomor field
            'bulan' => $request->bulan,
            'jumlah_bayi_0_12_bulan' => $request->jumlah_bayi_0_12_bulan,
            'jumlah_balita_1_5_tahun' => $request->jumlah_balita_1_5_tahun,
            'jumlah_wus' => $request->jumlah_wus,
            'jumlah_pus' => $request->jumlah_pus,
            'jumlah_hamil' => $request->jumlah_hamil,
            'jumlah_menyusui' => $request->jumlah_menyusui,
            'jumlah_bayi_lahir' => $request->jumlah_bayi_lahir,
            'jumlah_bayi_meninggal' => $request->jumlah_bayi_meninggal,
            'jumlah_kematian_ibu_hamil' => $request->jumlah_kematian_ibu_hamil,
            'jumlah_ibu_melahirkan' => $request->jumlah_ibu_melahirkan,
            'jumlah_nifas' => $request->jumlah_nifas,
            'jumlah_petugas_kader_pkk' => $request->jumlah_petugas_kader_pkk,
            'jumlah_petugas_plkb' => $request->jumlah_petugas_plkb,
            'jumlah_petugas_medis_paramedis' => $request->jumlah_petugas_medis_paramedis,
            'keterangan' => $request->keterangan,
        ]);

        // Redirect to the index page with a success message
        return redirect()->route('backend.posyandu.index')->with('success', 'Data Pengunjung Posyandu  berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Retrieve the posyandu data record by its ID
        $posyanduData = PosyanduData::findOrFail($id);

        // Return the data to a view with the specified ID
        return view('backend.posyandu.show', compact('posyanduData'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Retrieve the posyandu data record by its ID
        $posyanduData = PosyanduData::findOrFail($id);

        // Return the data to the edit view with the specified ID
        return view('backend.posyandu.edit', compact('posyanduData'));
    }

    /**
     * Update the specified resource in storage.
     */
/**
 * Update the specified resource in storage.
 */
    public function update(Request $request, string $id)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'nomor' => 'nullable|integer',
            'bulan' => 'nullable|string|max:255',
            'jumlah_bayi_0_12_bulan' => 'required|integer',
            'jumlah_balita_1_5_tahun' => 'required|integer',
            'jumlah_wus' => 'required|integer',
            'jumlah_pus' => 'required|integer',
            'jumlah_hamil' => 'required|integer',
            'jumlah_menyusui' => 'required|integer',
            'jumlah_bayi_lahir' => 'required|integer',
            'jumlah_bayi_meninggal' => 'required|integer',
            'jumlah_kematian_ibu_hamil' => 'required|integer',
            'jumlah_ibu_melahirkan' => 'required|integer',
            'jumlah_nifas' => 'required|integer',
            'jumlah_petugas_kader_pkk' => 'required|integer',
            'jumlah_petugas_plkb' => 'required|integer',
            'jumlah_petugas_medis_paramedis' => 'required|integer',
            'keterangan' => 'nullable|string',
        ], [
            // Custom validation messages
            'nomor.required' => 'Nomor harus diisi.',
            'nomor.integer' => 'Nomor harus berupa angka.',
            'bulan.required' => 'Bulan harus diisi.',
            'bulan.string' => 'Bulan harus berupa teks.',
            'bulan.max' => 'Bulan tidak boleh lebih dari 255 karakter.',

            'jumlah_bayi_0_12_bulan.required' => 'Jumlah bayi 0-12 bulan harus diisi.',
            'jumlah_bayi_0_12_bulan.integer' => 'Jumlah bayi 0-12 bulan harus berupa angka.',

            'jumlah_balita_1_5_tahun.required' => 'Jumlah balita 1-5 tahun harus diisi.',
            'jumlah_balita_1_5_tahun.integer' => 'Jumlah balita 1-5 tahun harus berupa angka.',

            'jumlah_wus.required' => 'Jumlah WUS harus diisi.',
            'jumlah_wus.integer' => 'Jumlah WUS harus berupa angka.',

            'jumlah_pus.required' => 'Jumlah PUS harus diisi.',
            'jumlah_pus.integer' => 'Jumlah PUS harus berupa angka.',

            'jumlah_hamil.required' => 'Jumlah ibu hamil harus diisi.',
            'jumlah_hamil.integer' => 'Jumlah ibu hamil harus berupa angka.',

            'jumlah_menyusui.required' => 'Jumlah ibu menyusui harus diisi.',
            'jumlah_menyusui.integer' => 'Jumlah ibu menyusui harus berupa angka.',

            'jumlah_bayi_lahir.required' => 'Jumlah bayi lahir harus diisi.',
            'jumlah_bayi_lahir.integer' => 'Jumlah bayi lahir harus berupa angka.',

            'jumlah_bayi_meninggal.required' => 'Jumlah bayi meninggal harus diisi.',
            'jumlah_bayi_meninggal.integer' => 'Jumlah bayi meninggal harus berupa angka.',

            'jumlah_kematian_ibu_hamil.required' => 'Jumlah kematian ibu hamil harus diisi.',
            'jumlah_kematian_ibu_hamil.integer' => 'Jumlah kematian ibu hamil harus berupa angka.',

            'jumlah_ibu_melahirkan.required' => 'Jumlah ibu melahirkan harus diisi.',
            'jumlah_ibu_melahirkan.integer' => 'Jumlah ibu melahirkan harus berupa angka.',

            'jumlah_nifas.required' => 'Jumlah ibu nifas harus diisi.',
            'jumlah_nifas.integer' => 'Jumlah ibu nifas harus berupa angka.',

            'jumlah_petugas_kader_pkk.required' => 'Jumlah kader PKK harus diisi.',
            'jumlah_petugas_kader_pkk.integer' => 'Jumlah kader PKK harus berupa angka.',

            'jumlah_petugas_plkb.required' => 'Jumlah petugas PLKB harus diisi.',
            'jumlah_petugas_plkb.integer' => 'Jumlah petugas PLKB harus berupa angka.',

            'jumlah_petugas_medis_paramedis.required' => 'Jumlah petugas medis paramedis harus diisi.',
            'jumlah_petugas_medis_paramedis.integer' => 'Jumlah petugas medis paramedis harus berupa angka.',

            'keterangan.string' => 'Keterangan harus berupa teks.',
        ]);

        // Retrieve the posyandu data record by its ID
        $posyanduData = PosyanduData::findOrFail($id);

        // Update the record with the validated data
        $posyanduData->update([
            'jumlah_bayi_0_12_bulan' => $request->jumlah_bayi_0_12_bulan,
            'jumlah_balita_1_5_tahun' => $request->jumlah_balita_1_5_tahun,
            'jumlah_wus' => $request->jumlah_wus,
            'jumlah_pus' => $request->jumlah_pus,
            'jumlah_hamil' => $request->jumlah_hamil,
            'jumlah_menyusui' => $request->jumlah_menyusui,
            'jumlah_bayi_lahir' => $request->jumlah_bayi_lahir,
            'jumlah_bayi_meninggal' => $request->jumlah_bayi_meninggal,
            'jumlah_kematian_ibu_hamil' => $request->jumlah_kematian_ibu_hamil,
            'jumlah_ibu_melahirkan' => $request->jumlah_ibu_melahirkan,
            'jumlah_nifas' => $request->jumlah_nifas,
            'jumlah_petugas_kader_pkk' => $request->jumlah_petugas_kader_pkk,
            'jumlah_petugas_plkb' => $request->jumlah_petugas_plkb,
            'jumlah_petugas_medis_paramedis' => $request->jumlah_petugas_medis_paramedis,
            'keterangan' => $request->keterangan,
        ]);

        // Redirect to the index page with a success message
        return redirect()->route('backend.posyandu.index')->with('success', 'Data Pengunjung Posyandu berhasil diperbarui.');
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
        $posyanduData = PosyanduData::findOrFail($id);

        // Delete the record
        $posyanduData->delete();

        // Redirect back to the index page with a success message
        return redirect()->route('backend.posyandu.index')->with('success', 'Data Pengunjung Posyandu berhasil dihapus.');
    }
}