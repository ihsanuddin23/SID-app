<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dusun;

class DusunController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dusun = Dusun::with(['identitasRw', 'identitasRt', 'warga'])->paginate(5);
        return view('backend.dusun.index', compact('dusun'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.dusun.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'no_dusun' => 'required|string|max:255|unique:dusun,no_dusun',
            'nama_kawil' => 'required|string|max:255',
        ], [
            'no_dusun.required' => 'Nomor Dusun wajib diisi.',
            'no_dusun.string' => 'Nomor Dusun harus berupa teks.',
            'no_dusun.max' => 'Nomor Dusun tidak boleh lebih dari 255 karakter.',
            'no_dusun.unique' => 'Nomor Dusun sudah terdaftar.',
            'nama_kawil.required' => 'Nama Kepala Wilayah wajib diisi.',
            'nama_kawil.string' => 'Nama Kepala Wilayah harus berupa teks.',
            'nama_kawil.max' => 'Nama Kepala Wilayah tidak boleh lebih dari 255 karakter.',
        ]);
        // Simpan data ke database
        Dusun::create([
            'no_dusun' => $request->no_dusun,
            'nama_kawil' => $request->nama_kawil,
        ]);
        // Redirect dengan pesan sukses
        return redirect()->route('backend.dusun.index')->with('success', 'Data dusun berhasil ditambahkan.');

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $dusun = Dusun::findOrFail($id); // Cari data berdasarkan ID
        return view('backend.dusun.show', compact('dusun')); // Kirim data ke view show
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $dusun = Dusun::findOrFail($id); // Ambil data berdasarkan ID
        return view('backend.dusun.edit', compact('dusun')); // Kirim data ke view edit
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'no_dusun' => 'required|string|max:255',
            'nama_kawil' => 'required|string|max:255',
        ], [
            'no_dusun.required' => 'Nomor Dusun wajib diisi.',
            'no_dusun.string' => 'Nomor Dusun harus berupa teks.',
            'no_dusun.max' => 'Nomor Dusun tidak boleh lebih dari 255 karakter.',
            'nama_kawil.required' => 'Nama Kepala Wilayah wajib diisi.',
            'nama_kawil.string' => 'Nama Kepala Wilayah harus berupa teks.',
            'nama_kawil.max' => 'Nama Kepala Wilayah tidak boleh lebih dari 255 karakter.',
        ]);

        // Cari data dusun berdasarkan ID
        $dusun = Dusun::findOrFail($id);

        // Update data
        $dusun->update([
            'no_dusun' => $request->no_dusun,
            'nama_kawil' => $request->nama_kawil,
        ]);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('backend.dusun.index')->with('success', 'Data dusun berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $dusun = Dusun::findOrFail($id); // Cari data berdasarkan ID
        $dusun->delete(); // Hapus data

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('backend.dusun.index')->with('success', 'Data dusun berhasil dihapus.');
    }
}