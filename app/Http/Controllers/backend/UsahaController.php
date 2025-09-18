<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Usaha;
use Illuminate\Http\Request;

class UsahaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usaha = Usaha::all(); // Mengambil semua data dari tabel usaha
        return view('backend.usaha.index', compact('usaha'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.usaha.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         // Validasi input
         $request->validate([
            'usaha' => 'required|string|max:255',
            'jumlah' => 'required|integer',
            'keterangan' => 'nullable|string|max:255',
        ],
        [
            'Usaha.required' => 'Jenis usaha harus diisi.',
            'Usaha.string' => 'Jenis usaha harus berupa teks.',
            'Usaha.max' => 'Jenis usaha tidak boleh lebih dari 255 karakter.',


            'jumlah.required' => 'Jumlah volume harus diisi.',
            'jumlah.integer' => 'Jumlah volume harus berupa angka.',

            'keterangan.string' => 'Keterangan kemasyarakatan harus berupa teks.',
            'keterangan.max' => 'Keterangan kemasyarakatan tidak boleh lebih dari 255 karakter.',
        ]);

        // Simpan data ke database
        Usaha::create($request->all());

        // Redirect atau kembali ke halaman lain
        return redirect()->route('backend.usaha.index')->with('success', 'Usaha berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Usaha $usaha)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Ambil data berdasarkan ID
        $usaha = Usaha::findOrFail($id);
        // Tampilkan form edit dengan data yang sudah ada
        return view('backend.usaha.edit', compact('usaha'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
     // Validasi input
     $request->validate([
        'usaha' => 'required|string|max:255',
        'jumlah' => 'required|integer',
        'keterangan' => 'nullable|string|max:255',
    ],
    [
        'Usaha.required' => 'Jenis usaha harus diisi.',
        'Usaha.string' => 'Jenis usaha harus berupa teks.',
        'Usaha.max' => 'Jenis usaha tidak boleh lebih dari 255 karakter.',


        'jumlah.required' => 'Jumlah volume harus diisi.',
        'jumlah.integer' => 'Jumlah volume harus berupa angka.',

        'keterangan.string' => 'Keterangan kemasyarakatan harus berupa teks.',
        'keterangan.max' => 'Keterangan kemasyarakatan tidak boleh lebih dari 255 karakter.',
    ]);
        // Cari data berdasarkan ID
        $usaha = Usaha::findOrFail($id);

        // Update data
        $usaha->update($request->all());

        // Redirect atau kembali ke halaman lain
        return redirect()->route('backend.usaha.index')->with('success', 'Usaha berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Cari data berdasarkan ID
        $usaha = Usaha::findOrFail($id);

        // Hapus data
        $usaha->delete();

        // Redirect dengan pesan sukses
        return redirect()->route('backend.usaha.index')->with('success', 'Usaha berhasil dihapus.');
    }
}