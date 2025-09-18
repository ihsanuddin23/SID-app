<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\FasilitasUmum;
use Illuminate\Http\Request;

class FasilitasUmumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fasilitasumum = FasilitasUmum::all(); // Mengambil semua data dari tabel Fasilitas Umum
        return view('backend.fasilitasumum.index', compact('fasilitasumum'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.fasilitasumum.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'fasilitas_umum' => 'required|string|max:255',
            'nama' => 'nullable|string|max:255',
            'jumlah' => 'required|integer',
            'keterangan' => 'nullable|string|max:255',
        ],
        [
            'fasilitas_umum.required' => 'Jenis fasilitas umum harus diisi.',
            'fasilitas_umum.string' => 'Jenis fasilitas umum harus berupa teks.',
            'fasilitas_umum.max' => 'Jenis fasilitas umum tidak boleh lebih dari 255 karakter.',

            'nama.string' => 'Nama fasilitas umum harus berupa teks.',
            'nama.max' => 'Nama fasilitas umum tidak boleh lebih dari 255 karakter.',

            'jumlah.required' => 'Jumlah volume harus diisi.',
            'jumlah.integer' => 'Jumlah volume harus berupa angka.',

            'keterangan.string' => 'Keterangan fasilitas umum harus berupa teks.',
            'keterangan.max' => 'Keterangan fasilitas umum tidak boleh lebih dari 255 karakter.',
        ]);

        // Simpan data ke database
        FasilitasUmum::create($request->all());

        // Redirect atau kembali ke halaman lain
        return redirect()->route('backend.fasilitasumum.index')->with('success', 'Fasilitas umum berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(FasilitasUmum $fasilitasUmum)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Ambil data berdasarkan ID
        $fasilitasumum = FasilitasUmum::findOrFail($id);
        // Tampilkan form edit dengan data yang sudah ada
        return view('backend.fasilitasumum.edit', compact('fasilitasumum'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        // Validasi input
        $request->validate([
            'fasilitas_umum' => 'required|string|max:255',
            'nama' => 'nullable|string|max:255',
            'jumlah' => 'required|integer',
            'keterangan' => 'nullable|string|max:255',
        ],
        [
            'fasilitas_umum.required' => 'Jenis fasilitas umum harus diisi.',
            'fasilitas_umum.string' => 'Jenis fasilitas umum harus berupa teks.',
            'fasilitas_umum.max' => 'Jenis fasilitas umum tidak boleh lebih dari 255 karakter.',

            'nama.string' => 'Nama fasilitas umum harus berupa teks.',
            'nama.max' => 'Nama fasilitas umum tidak boleh lebih dari 255 karakter.',

            'jumlah.required' => 'Jumlah volume harus diisi.',
            'jumlah.integer' => 'Jumlah volume harus berupa angka.',

            'keterangan.string' => 'Keterangan fasilitas umum harus berupa teks.',
            'keterangan.max' => 'Keterangan fasilitas umum tidak boleh lebih dari 255 karakter.',
        ]);
        // Cari data berdasarkan ID
        $fasilitasumum = FasilitasUmum::findOrFail($id);

        // Update data
        $fasilitasumum->update($request->all());

        // Redirect atau kembali ke halaman lain
        return redirect()->route('backend.fasilitasumum.index')->with('success', 'Fasilitas Umum berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Cari data berdasarkan ID
        $fasilitasumum = FasilitasUmum::findOrFail($id);

        // Hapus data
        $fasilitasumum->delete();

        // Redirect dengan pesan sukses
        return redirect()->route('backend.fasilitasumum.index')->with('success', 'Fasilitas Umum berhasil dihapus.');
    }
}