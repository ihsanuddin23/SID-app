<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\IdentitasRt;
use App\Models\IdentitasRw;
use App\Models\Dusun;
use Illuminate\Support\Facades\Validator;


class IdentitasRtController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua data Identitas RT dengan pagination, diurutkan dari yang pertama diinput
        $identitasrt = IdentitasRt::with(['dusun', 'identitasRw'])->oldest()->paginate(10);

        // Tampilkan ke view
        return view('backend.identitasrt.index', compact('identitasrt'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $dusun = Dusun::all();
        $identitasrw = IdentitasRw::all();

        return view('backend.identitasrt.create', compact('dusun', 'identitasrw'));
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'dusun_id' => 'required|exists:dusun,id',
            'identitas_rw_id' => 'required|exists:identitas_rw,id',
            'nomor_rt' => 'required|string|max:10', // Unique dihapus
            'nama_ketua_rt' => 'required|string|max:100',
            'tanggal_lahir_ketua_rt' => 'required|date',
            'pendidikan_ketua_rt' => 'required|string|max:50',
            'pekerjaan_ketua_rt' => 'required|string|max:50',
            'nomor_telepon_ketua_rt' => 'required|string|max:15|unique:identitas_rt,nomor_telepon_ketua_rt',
        ], [
            'dusun_id.required' => 'Dusun harus dipilih.',
            'dusun_id.exists' => 'Dusun yang dipilih tidak valid.',
            'identitas_rw_id.required' => 'Nomor RW harus dipilih.',
            'identitas_rw_id.exists' => 'Nomor RW yang dipilih tidak valid.',
            'nomor_rt.required' => 'Nomor RT harus diisi.',
            'nama_ketua_rt.required' => 'Nama Ketua RT harus diisi.',
            'tanggal_lahir_ketua_rt.required' => 'Tanggal lahir harus diisi.',
            'tanggal_lahir_ketua_rt.date' => 'Format tanggal tidak valid.',
            'pendidikan_ketua_rt.required' => 'Pendidikan harus diisi.',
            'pekerjaan_ketua_rt.required' => 'Pekerjaan harus diisi.',
            'nomor_telepon_ketua_rt.required' => 'Nomor telepon harus diisi.',
            'nomor_telepon_ketua_rt.unique' => 'Nomor telepon sudah digunakan.',
        ]);

        // Simpan data ke database
        IdentitasRt::create([
            'dusun_id' => $request->dusun_id,
            'identitas_rw_id' => $request->identitas_rw_id,
            'nomor_rt' => $request->nomor_rt,
            'nama_ketua_rt' => $request->nama_ketua_rt,
            'tanggal_lahir_ketua_rt' => $request->tanggal_lahir_ketua_rt,
            'pendidikan_ketua_rt' => $request->pendidikan_ketua_rt,
            'pekerjaan_ketua_rt' => $request->pekerjaan_ketua_rt,
            'nomor_telepon_ketua_rt' => $request->nomor_telepon_ketua_rt,
        ]);

        // Redirect ke index dengan pesan sukses
        return redirect()->route('backend.identitasrt.index')->with('success', 'Data RT berhasil disimpan.');
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $identitasrt = IdentitasRt::with(['dusun', 'identitasRw'])->findOrFail($id);
        return view('backend.identitasrt.show', compact('identitasrt'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $identitasrt = IdentitasRt::findOrFail($id);
        $dusun = Dusun::all();
        $identitasrw = IdentitasRw::all();

        return view('backend.identitasrt.edit', compact('identitasrt', 'dusun', 'identitasrw'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, IdentitasRt $identitasrt)
{
    // Validasi input
    $request->validate([
        'dusun_id' => 'required|exists:dusun,id',
        'identitas_rw_id' => 'required|exists:identitas_rw,id',
        'nomor_rt' => 'required|string|max:10',
        'nama_ketua_rt' => 'required|string|max:100',
        'tanggal_lahir_ketua_rt' => 'required|date',
        'pendidikan_ketua_rt' => 'required|string|max:50',
        'pekerjaan_ketua_rt' => 'required|string|max:50',
        'nomor_telepon_ketua_rt' => 'required|string|max:15|unique:identitas_rt,nomor_telepon_ketua_rt,' . $identitasrt->id,
    ], [
        'dusun_id.required' => 'Dusun harus dipilih.',
        'dusun_id.exists' => 'Dusun yang dipilih tidak valid.',
        'identitas_rw_id.required' => 'Nomor RW harus dipilih.',
        'identitas_rw_id.exists' => 'Nomor RW yang dipilih tidak valid.',
        'nomor_rt.required' => 'Nomor RT harus diisi.',
        'nama_ketua_rt.required' => 'Nama Ketua RT harus diisi.',
        'tanggal_lahir_ketua_rt.required' => 'Tanggal lahir harus diisi.',
        'tanggal_lahir_ketua_rt.date' => 'Format tanggal tidak valid.',
        'pendidikan_ketua_rt.required' => 'Pendidikan harus diisi.',
        'pekerjaan_ketua_rt.required' => 'Pekerjaan harus diisi.',
        'nomor_telepon_ketua_rt.required' => 'Nomor telepon harus diisi.',
        'nomor_telepon_ketua_rt.unique' => 'Nomor telepon sudah digunakan.',
    ]);

    // Update data
    $identitasrt->update($request->all());

    // Redirect ke index dengan pesan sukses
    return redirect()->route('backend.identitasrt.index')->with('success', 'Data RT berhasil diperbarui.');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(IdentitasRt $identitasrt)
    {
        $identitasrt->delete();
        return redirect()->route('backend.identitasrt.index')->with('success', 'Data RT berhasil dihapus.');
    }


}
