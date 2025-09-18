<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\IdentitasRw;
use App\Models\Dusun;
use Illuminate\Validation\Rule;


class IdentitasRWController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $identitasRw = IdentitasRw::with('dusun','identitasRt','warga')->paginate(10); // Ambil data RW dengan dusun
        return view('backend.identitasrw.index', compact('identitasRw'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $dusun = Dusun::all(); // Ambil semua data dusun
        return view('backend.identitasrw.create', compact('dusun'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    // Validasi input
    $request->validate([
        'nomor_rw' => 'required|string|max:255|unique:identitas_rw,nomor_rw',
        'dusun_id' => 'required|exists:dusun,id', // Harus ada di tabel dusun
        'nama_ketua_rw' => 'required|string|max:255',
        'nomor_telepon_ketua_rw' => 'required|string|max:255', // Hapus unique
    ], [
        'nomor_rw.required' => 'Nomor RW wajib diisi.',
        'nomor_rw.unique' => 'Nomor RW sudah terdaftar.',
        'dusun_id.required' => 'Nama Dusun wajib dipilih.',
        'dusun_id.exists' => 'Dusun yang dipilih tidak valid.',
        'nama_ketua_rw.required' => 'Nama Ketua RW wajib diisi.',
        'nomor_telepon_ketua_rw.required' => 'Nomor Telepon wajib diisi.',
    ]);



    IdentitasRw::create([
        'nomor_rw' => $request->nomor_rw,
        'dusun_id' => $request->dusun_id, // Simpan ID dusun
        'nama_ketua_rw' => $request->nama_ketua_rw,
        'tanggal_lahir_ketua_rw' => $request->tanggal_lahir_ketua_rw,
        'pendidikan_ketua_rw' => $request->pendidikan_ketua_rw,
        'pekerjaan_ketua_rw' => $request->pekerjaan_ketua_rw,
        'nomor_telepon_ketua_rw' => $request->nomor_telepon_ketua_rw,
    ]);


    // Redirect dengan pesan sukses
    return redirect()->route('backend.identitasrw.index')->with('success', 'Data RW berhasil ditambahkan.');
}


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $identitasrw = IdentitasRw::findOrFail($id); // Ambil data RW berdasarkan ID
        return view('backend.identitasrw.show', compact('identitasrw'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $identitasRw = IdentitasRw::findOrFail($id); // Ambil data RW berdasarkan ID
        $dusun = Dusun::all(); // Ambil semua dusun untuk dropdown
        return view('backend.identitasrw.edit', compact('identitasRw', 'dusun'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'nomor_rw' => [
                'required',
                'string',
                'max:255',
                Rule::unique('identitas_rw', 'nomor_rw')->ignore($id) // Abaikan ID yang sedang diperbarui
            ],
            'dusun_id' => 'required|exists:dusun,id', // Harus ada di tabel dusun
            'nama_ketua_rw' => 'required|string|max:255',
            'nomor_telepon_ketua_rw' => 'required|string|max:255',
        ], [
            'nomor_rw.required' => 'Nomor RW wajib diisi.',
            'nomor_rw.unique' => 'Nomor RW sudah terdaftar.',
            'dusun_id.required' => 'Nama Dusun wajib dipilih.',
            'dusun_id.exists' => 'Dusun yang dipilih tidak valid.',
            'nama_ketua_rw.required' => 'Nama Ketua RW wajib diisi.',
            'nomor_telepon_ketua_rw.required' => 'Nomor Telepon wajib diisi.',
        ]);

        // Cari data berdasarkan ID
        $identitasRw = IdentitasRw::findOrFail($id);

        // Update data di database
        $identitasRw->update([
            'nomor_rw' => $request->nomor_rw,
            'dusun_id' => $request->dusun_id,
            'nama_ketua_rw' => $request->nama_ketua_rw,
            'nomor_telepon_ketua_rw' => $request->nomor_telepon_ketua_rw,
        ]);

        // Redirect ke index dengan pesan sukses
        return redirect()->route('backend.identitasrw.index')->with('success', 'Data RW berhasil diperbarui.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $identitasRw = IdentitasRw::findOrFail($id);
        $identitasRw->delete(); // Hapus data dari database

        return redirect()->route('backend.identitasrw.index')->with('success', 'Data RW berhasil dihapus.');
    }

}