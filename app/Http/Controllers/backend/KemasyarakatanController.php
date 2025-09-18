<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Kemasyarakatan;
use Illuminate\Http\Request;

class KemasyarakatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kemasyarakatan = Kemasyarakatan::all(); // Mengambil semua data dari tabel Kemasyarakatan
        return view('backend.kemasyarakatan.index', compact('kemasyarakatan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.kemasyarakatan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'kemasyarakatan' => 'required|string|max:255',
            'jumlah' => 'required|integer',
            'keterangan' => 'nullable|string|max:255',
        ],
        [
            'kemasyarakatan.required' => 'Jenis kemasyarakatan harus diisi.',
            'kemasyarakatan.string' => 'Jenis kemasyarakatan harus berupa teks.',
            'kemasyarakatan.max' => 'Jenis kemasyarakatan tidak boleh lebih dari 255 karakter.',


            'jumlah.required' => 'Jumlah volume harus diisi.',
            'jumlah.integer' => 'Jumlah volume harus berupa angka.',

            'keterangan.string' => 'Keterangan kemasyarakatan harus berupa teks.',
            'keterangan.max' => 'Keterangan kemasyarakatan tidak boleh lebih dari 255 karakter.',
        ]);

        // Simpan data ke database
        Kemasyarakatan::create($request->all());

        // Redirect atau kembali ke halaman lain
        return redirect()->route('backend.kemasyarakatan.index')->with('success', 'Kemasyarakatan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kemasyarakatan $kemasyarakatan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Ambil data berdasarkan ID
        $kemasyarakatan = Kemasyarakatan::findOrFail($id);
        // Tampilkan form edit dengan data yang sudah ada
        return view('backend.kemasyarakatan.edit', compact('kemasyarakatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
         // Validasi input
         $request->validate([
            'kemasyarakatan' => 'required|string|max:255',
            'jumlah' => 'required|integer',
            'keterangan' => 'nullable|string|max:255',
        ],
        [
            'kemasyarakatan.required' => 'Jenis Kemasyarakatan harus diisi.',
            'kemasyarakatan.string' => 'Jenis Kemasyarakatan harus berupa teks.',
            'kemasyarakatan.max' => 'Jenis Kemasyarakatan tidak boleh lebih dari 255 karakter.',


            'jumlah.required' => 'Jumlah volume harus diisi.',
            'jumlah.integer' => 'Jumlah volume harus berupa angka.',

            'keterangan.string' => 'Keterangan kemasyarakatan harus berupa teks.',
            'keterangan.max' => 'Keterangan kemasyarakatan tidak boleh lebih dari 255 karakter.',
        ]);
        // Cari data berdasarkan ID
        $kemasyarakatan = Kemasyarakatan::findOrFail($id);

        // Update data
        $kemasyarakatan->update($request->all());

        // Redirect atau kembali ke halaman lain
        return redirect()->route('backend.kemasyarakatan.index')->with('success', 'Kemasyarakatan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Cari data berdasarkan ID
        $kemasyarakatan = Kemasyarakatan::findOrFail($id);

        // Hapus data
        $kemasyarakatan->delete();

        // Redirect dengan pesan sukses
        return redirect()->route('backend.kemasyarakatan.index')->with('success', 'Kemasyarakatan berhasil dihapus.');
    }
}