<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SaranaTempatTinggal;

class SaranaTempatTinggalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $saranatempattinggal = SaranaTempatTinggal::all(); // Mengambil semua data dari tabel SaranaTempatTinggal
        return view('backend.saranatempattinggal.index', compact('saranatempattinggal'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.saranatempattinggal.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'sarana_tempat_tinggal' => 'required|string|max:255',
            'kondisi' => 'required|string|max:255',
            'jumlah' => 'required|integer',
            'keterangan' => 'nullable|string|max:255',
        ],
        [
            'sarana_tempat_tinggal.required' => 'Jenis sarana tempat tinggal harus diisi.',
            'sarana_tempat_tinggal.string' => 'Jenis sarana tempat tinggal harus berupa teks.',
            'sarana_tempat_tinggal.max' => 'Jenis sarana tempat tinggal tidak boleh lebih dari 255 karakter.',

            'kondisi.required' => 'Kondisi sarana tempat tinggal harus diisi.',
            'kondisi.string' => 'Kondisi sarana tempat tinggal harus berupa teks.',
            'kondisi.max' => 'Kondisi sarana tempat tinggal tidak boleh lebih dari 255 karakter.',

            'jumlah.required' => 'Jumlah volume harus diisi.',
            'jumlah.integer' => 'Jumlah volume harus berupa angka.',

            'keterangan.string' => 'Keterangan sarana tempat tinggal harus berupa teks.',
            'keterangan.max' => 'Keterangan sarana tempat tinggal tidak boleh lebih dari 255 karakter.',
        ]);

        // Simpan data ke database
        SaranaTempatTinggal::create($request->all());

        // Redirect atau kembali ke halaman lain
        return redirect()->route('backend.saranatempattinggal.index')->with('success', 'Sarana Tempat Tinggal berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SaranaTempatTinggal $saranaTempatTinggal)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Ambil data berdasarkan ID
        $saranatempattinggal = SaranaTempatTinggal::findOrFail($id);
        // Tampilkan form edit dengan data yang sudah ada
        return view('backend.saranatempattinggal.edit', compact('saranatempattinggal'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        // Validasi input
        $request->validate([
            'sarana_tempat_tinggal' => 'required|string|max:255',
            'kondisi' => 'required|string|max:255',
            'jumlah' => 'required|integer',
            'keterangan' => 'nullable|string|max:255',
        ],
        [
            'sarana_tempat_tinggal.required' => 'Jenis sarana tempat tinggal harus diisi.',
            'sarana_tempat_tinggal.string' => 'Jenis sarana tempat tinggal harus berupa teks.',
            'sarana_tempat_tinggal.max' => 'Jenis sarana tempat tinggal tidak boleh lebih dari 255 karakter.',

            'kondisi.required' => 'Kondisi sarana tempat tinggal harus diisi.',
            'kondisi.string' => 'Kondisi sarana tempat tinggal harus berupa teks.',
            'kondisi.max' => 'Kondisi sarana tempat tinggal tidak boleh lebih dari 255 karakter.',

            'jumlah.required' => 'Jumlah volume harus diisi.',
            'jumlah.integer' => 'Jumlah volume harus berupa angka.',

            'keterangan.string' => 'Keterangan sarana tempat tinggal harus berupa teks.',
            'keterangan.max' => 'Keterangan sarana tempat tinggal tidak boleh lebih dari 255 karakter.',
        ]);
        // Cari data berdasarkan ID
        $saranatempattinggal = SaranaTempatTinggal::findOrFail($id);

        // Update data
        $saranatempattinggal->update($request->all());

        // Redirect atau kembali ke halaman lain
        return redirect()->route('backend.saranatempattinggal.index')->with('success', 'Sarana Tempat Tinggal berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Cari data berdasarkan ID
        $saranatempattinggal = SaranaTempatTinggal::findOrFail($id);

        // Hapus data
        $saranatempattinggal->delete();

        // Redirect dengan pesan sukses
        return redirect()->route('backend.saranatempattinggal.index')->with('success', 'Sarana Tempat Tinggal berhasil dihapus.');
    }
}