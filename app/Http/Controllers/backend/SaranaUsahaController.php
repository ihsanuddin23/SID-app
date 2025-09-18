<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\SaranaUsaha;
use Illuminate\Http\Request;

class SaranaUsahaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $saranausaha = SaranaUsaha::all(); // Mengambil semua data dari tabel saranausaha
        return view('backend.saranausaha.index', compact('saranausaha'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.saranausaha.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'jenis' => 'required|string|max:255',
            'nama' => 'nullable|string|max:255',
            'jumlah' => 'required|integer',
        ],
        [
            'jenis.required' => 'Jenis jenis harus diisi.',
            'jenis.string' => 'Jenis jenis harus berupa teks.',
            'jenis.max' => 'Jenis jenis tidak boleh lebih dari 255 karakter.',

            'nama.string' => 'Keterangan jenis harus berupa teks.',
            'nama.max' => 'Keterangan jenis tidak boleh lebih dari 255 karakter.',

            'jumlah.required' => 'Jumlah volume harus diisi.',
            'jumlah.integer' => 'Jumlah volume harus berupa angka.',
        ]);

        // Simpan data ke database
        SaranaUsaha::create($request->all());

        // Redirect atau kembali ke halaman lain
        return redirect()->route('backend.saranausaha.index')->with('success', 'Sarana Usaha berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SaranaUsaha $saranaUsaha)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Ambil data berdasarkan ID
        $saranausaha = SaranaUsaha::findOrFail($id);
        // Tampilkan form edit dengan data yang sudah ada
        return view('backend.saranausaha.edit', compact('saranausaha'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
                // Validasi input
        $request->validate([
            'jenis' => 'required|string|max:255',
            'nama' => 'nullable|string|max:255',
            'jumlah' => 'required|integer',
        ],
        [
            'jenis.required' => 'Jenis jenis harus diisi.',
            'jenis.string' => 'Jenis jenis harus berupa teks.',
            'jenis.max' => 'Jenis jenis tidak boleh lebih dari 255 karakter.',

            'nama.string' => 'Keterangan jenis harus berupa teks.',
            'nama.max' => 'Keterangan jenis tidak boleh lebih dari 255 karakter.',

            'jumlah.required' => 'Jumlah volume harus diisi.',
            'jumlah.integer' => 'Jumlah volume harus berupa angka.',
        ]);
        // Cari data berdasarkan ID
        $saranausaha = SaranaUsaha::findOrFail($id);

        // Update data
        $saranausaha->update($request->all());

        // Redirect atau kembali ke halaman lain
        return redirect()->route('backend.saranausaha.index')->with('success', 'Sarana Usaha berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Cari data berdasarkan ID
        $saranausaha = SaranaUsaha::findOrFail($id);

        // Hapus data
        $saranausaha->delete();

        // Redirect dengan pesan sukses
        return redirect()->route('backend.saranausaha.index')->with('success', 'Sarana Usaha berhasil dihapus.');
    }
}