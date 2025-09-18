<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SaranaPrasarana;
class SaranaPrasaranaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $saranaprasarana = SaranaPrasarana::all(); // Mengambil semua data dari tabel Sarana Prasarana
        return view('backend.saranaprasarana.index', compact('saranaprasarana'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.saranaprasarana.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'sarana_prasarana' => 'required|string|max:255',
            'kondisi' => 'nullable|string|max:255',
            'jumlah' => 'required|integer',
            'keterangan' => 'nullable|string|max:255',
        ],
        [
            'sarana_prasarana.required' => 'Jenis sarana prasarana harus diisi.',
            'sarana_prasarana.string' => 'Jenis sarana prasarana harus berupa teks.',
            'sarana_prasarana.max' => 'Jenis sarana prasarana tidak boleh lebih dari 255 karakter.',

            'kondisi.required' => 'Kondisi sarana prasarana harus diisi.',
            'kondisi.string' => 'Kondisi sarana prasarana harus berupa teks.',
            'kondisi.max' => 'Kondisi sarana prasarana tidak boleh lebih dari 255 karakter.',

            'jumlah.required' => 'Jumlah volume harus diisi.',
            'jumlah.integer' => 'Jumlah volume harus berupa angka.',

            'keterangan.string' => 'Keterangan sarana prasarana harus berupa teks.',
            'keterangan.max' => 'Keterangan sarana prasarana tidak boleh lebih dari 255 karakter.',
        ]);

        // Simpan data ke database
        SaranaPrasarana::create($request->all());

        // Redirect atau kembali ke halaman lain
        return redirect()->route('backend.saranaprasarana.index')->with('success', 'Sarana Prasarana berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Ambil data berdasarkan ID
        $saranaprasarana = SaranaPrasarana::findOrFail($id);
        // Tampilkan form edit dengan data yang sudah ada
        return view('backend.saranaprasarana.edit', compact('saranaprasarana'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'sarana_prasarana' => 'required|string|max:255',
            'kondisi' => 'required|string|max:255',
            'jumlah' => 'required|integer',
            'keterangan' => 'nullable|string|max:255',
        ],
        [
            'sarana_prasarana.required' => 'Jenis sarana prasarana harus diisi.',
            'sarana_prasarana.string' => 'Jenis sarana prasarana harus berupa teks.',
            'sarana_prasarana.max' => 'Jenis sarana prasarana tidak boleh lebih dari 255 karakter.',

            'kondisi.required' => 'Kondisi sarana prasarana harus diisi.',
            'kondisi.string' => 'Kondisi sarana prasarana harus berupa teks.',
            'kondisi.max' => 'Kondisi sarana prasarana tidak boleh lebih dari 255 karakter.',

            'jumlah.required' => 'Jumlah volume harus diisi.',
            'jumlah.integer' => 'Jumlah volume harus berupa angka.',

            'keterangan.string' => 'Keterangan sarana prasarana harus berupa teks.',
            'keterangan.max' => 'Keterangan sarana prasarana tidak boleh lebih dari 255 karakter.',
        ]);

        // Cari data berdasarkan ID
        $saranaPrasarana = SaranaPrasarana::findOrFail($id);

        // Update data
        $saranaPrasarana->update($request->all());

        // Redirect atau kembali ke halaman lain
        return redirect()->route('backend.saranaprasarana.index')->with('success', 'Sarana Prasarana berhasil diperbarui.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Cari data berdasarkan ID
        $saranaPrasarana = SaranaPrasarana::findOrFail($id);

        // Hapus data
        $saranaPrasarana->delete();

        // Redirect dengan pesan sukses
        return redirect()->route('backend.saranaprasarana.index')->with('success', 'Sarana Prasarana berhasil dihapus.');
    }
}