<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\APBD;
use Illuminate\Support\Facades\Storage;


class APBDController extends Controller
{
    public function index()
    {
        $apbd = APBD::all();
        return view('backend.apbd.index', compact('apbd')); // Mengirim data ke view
    }
    public function create()
    {
        return view('backend.apbd.create');
    }
    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'tahun' => 'required|digits:4|integer|min:1900|max:' . date('Y'),
            'realisasi_status' => 'required|in:ya,tidak',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Inisialisasi path gambar
        $gambarPath = null;

        // Jika ada gambar yang diupload
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');

            // Tambahkan timestamp untuk membedakan gambar meskipun tahunnya sama
            $timestamp = time();
            $namaFile = $request->realisasi_status == 'ya'
                ? "realisasi_{$request->tahun}_{$timestamp}." . $gambar->getClientOriginalExtension()
                : "apbd_{$request->tahun}_{$timestamp}." . $gambar->getClientOriginalExtension();

            // Simpan gambar dengan nama yang unik
            $gambarPath = $gambar->storeAs('uploads/apbd', $namaFile, 'public');
        }

        // Simpan data ke database
        APBD::create([
            'tahun' => $request->tahun,
            'realisasi_status' => $request->realisasi_status,
            'gambar' => $gambarPath, // Gambar tetap pakai satu kolom
        ]);

        return redirect()->route('backend.apbd.index')->with('success', 'APBD berhasil dibuat!');
    }

     public function edit($id)
     {
         $apbd = APBD::findOrFail($id);
         return view('backend.apbd.edit', compact('apbd'));
     }
     public function update(Request $request, APBD $apbd)
     {
         // Validasi input
         $request->validate([
             'tahun' => 'required|digits:4|integer|min:1900|max:' . date('Y'),
             'realisasi_status' => 'required|in:ya,tidak',
             'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
         ]);

         // Simpan data yang diperbarui
         $data = [
             'tahun' => $request->tahun,
             'realisasi_status' => $request->realisasi_status,
         ];

         // Proses upload gambar jika ada
         if ($request->hasFile('gambar')) {
             // Hapus gambar lama jika ada
             if ($apbd->gambar) {
                 Storage::delete('public/' . $apbd->gambar);
             }

             // Simpan gambar baru dengan nama unik
             $gambar = $request->file('gambar');
             $namaFile = $request->realisasi_status == 'ya'
                 ? "realisasi_{$request->tahun}." . $gambar->getClientOriginalExtension()
                 : "apbd_{$request->tahun}." . $gambar->getClientOriginalExtension();

             $gambarPath = $gambar->storeAs('uploads/apbd', $namaFile, 'public');

             // Tambahkan gambar ke data yang diperbarui
             $data['gambar'] = $gambarPath;
         }

         // Update data APBD di database
         $apbd->update($data);

         return redirect()->route('backend.apbd.index')->with('success', 'APBD berhasil diperbarui!');
     }

     public function destroy($id)
    {
        $apbd = APBD::findOrFail($id);

        // Hapus gambar jika ada
        if ($apbd->gambar) {
            Storage::disk('public')->delete($apbd->gambar);
        }

        // Hapus data dari database
        $apbd->delete();

        return redirect()->route('backend.apbd.index')->with('success', 'APBD berhasil dihapus!');
    }

}