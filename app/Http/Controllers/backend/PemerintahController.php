<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Pemerintah;
use Illuminate\Support\Facades\Storage;

class PemerintahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua data pemerintah dari database
        $pemerintah = Pemerintah::paginate(5);
        // Kirim data ke view dengan compact
        return view("backend.pemerintah.index", compact('pemerintah'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("backend.pemerintah.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
    $request->validate([
        'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif|max:1400',
        'nama' => 'required|string|max:100',
        'jabatan' => 'required|string|max:45',
        'niap' => 'required|string|max:255|unique:pemerintah',
        'tempat_lahir' => 'required|string|max:100',
        'tanggal_lahir' => 'required|date',
        'agama' => 'required|string|max:50',
        'pendidikan_terakhir' => 'required|string|max:100',
        'nomor_sk' => 'nullable|string|max:255',
        'tanggal_sk' => 'nullable|date',
        'masa_jabatan' => 'required|string|max:100',
        'status' => 'required|string|max:50',
        'tupoksi_jabatan' => 'required|string|max:255',
    ], [
        // Pesan error untuk thumbnail
        'thumbnail.required' => 'Gambar thumbnail wajib diunggah.',
        'thumbnail.image' => 'File yang diunggah harus berupa gambar.',
        'thumbnail.mimes' => 'Format gambar yang diperbolehkan adalah jpeg, png, jpg, atau gif.',
        'thumbnail.max' => 'Ukuran gambar tidak boleh lebih dari 1.4MB.',

        // Pesan error untuk nama
        'nama.required' => 'Nama wajib diisi.',
        'nama.max' => 'Nama tidak boleh lebih dari 100 karakter.',

        // Pesan error untuk jabatan
        'jabatan.required' => 'Jabatan wajib diisi.',
        'jabatan.max' => 'Jabatan tidak boleh lebih dari 45 karakter.',

        // Pesan error untuk NIAP
        'niap.required' => 'NIAP wajib diisi.',
        'niap.unique' => 'NIAP harus unik dan sudah terdaftar.',

        // Pesan error untuk tempat lahir
        'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
        'tempat_lahir.max' => 'Tempat lahir tidak boleh lebih dari 100 karakter.',

        // Pesan error untuk tanggal lahir
        'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
        'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',

        // Pesan error untuk agama
        'agama.required' => 'Agama wajib diisi.',
        'agama.max' => 'Agama tidak boleh lebih dari 50 karakter.',

        // Pesan error untuk pendidikan terakhir
        'pendidikan_terakhir.required' => 'Pendidikan terakhir wajib diisi.',
        'pendidikan_terakhir.max' => 'Pendidikan terakhir tidak boleh lebih dari 100 karakter.',

        // Pesan error untuk nomor SK
        'nomor_sk.max' => 'Nomor SK tidak boleh lebih dari 255 karakter.',

        // Pesan error untuk tanggal SK
        'tanggal_sk.date' => 'Format tanggal SK tidak valid.',

        // Pesan error untuk masa jabatan
        'masa_jabatan.required' => 'Masa jabatan wajib diisi.',
        'masa_jabatan.max' => 'Masa jabatan tidak boleh lebih dari 100 karakter.',

        // Pesan error untuk status
        'status.required' => 'Status wajib diisi.',
        'status.max' => 'Status tidak boleh lebih dari 50 karakter.',

        // Pesan error untuk tupoksi jabatan
        'tupoksi_jabatan.required' => 'Tupoksi jabatan wajib diisi.',
        'tupoksi_jabatan.max' => 'Tupoksi jabatan tidak boleh lebih dari 255 karakter.',
    ]);

         // Proses unggah gambar
         $gambarPath = null;
         if ($request->hasFile('thumbnail')) {
             $gambar = $request->file('thumbnail');
             $gambarPath = $gambar->store('uploads/pemerintah', 'public'); // Simpan ke storage/public/uploads/posts
         }

        // Menyimpan data ke database
        Pemerintah::create([
            'thumbnail' => $gambarPath, // Menyimpan nama file gambar
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'niap' => $request->niap,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'agama' => $request->agama,
            'pendidikan_terakhir' => $request->pendidikan_terakhir,
            'nomor_sk' => $request->nomor_sk,
            'tanggal_sk' => $request->tanggal_sk,
            'masa_jabatan' => $request->masa_jabatan,
            'status' => $request->status,
            'tupoksi_jabatan' => $request->tupoksi_jabatan,
        ]);

        return redirect()->route('backend.pemerintah.index')->with('success', 'Daftar Pemerintah berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function edit(string $id)
    {
        // Cari data Pemerintah berdasarkan ID, jika tidak ditemukan akan melemparkan ModelNotFoundException
        $pemerintah = Pemerintah::findOrFail($id);

        // Kembalikan view edit dengan data Pemerintah
        return view('backend.pemerintah.edit', compact('pemerintah'));
    }


    /**
     * Show the form for editing the specified resource.
     */

     public function show(string $id)
     {
         $pemerintah = Pemerintah::findOrFail($id);
         return view('backend.pemerintah.show', compact('pemerintah'));
     }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Cari data Pemerintah yang akan diupdate
        $pemerintah = Pemerintah::findOrFail($id);

        // Validasi input; perhatikan bahwa:
        // - Field 'thumbnail' bersifat nullable pada update
        // - Field 'niap' menggunakan pengecualian dari unique untuk data yang sedang diupdate
        $request->validate([
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1400',
            'nama' => 'required|string|max:100',
            'jabatan' => 'required|string|max:45',
            'niap' => 'required|string|max:255|unique:pemerintah,niap,' . $pemerintah->id,
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required|string|max:50',
            'pendidikan_terakhir' => 'required|string|max:100',
            'nomor_sk' => 'nullable|string|max:255',
            'tanggal_sk' => 'nullable|date',
            'masa_jabatan' => 'required|string|max:100',
            'status' => 'required|string|max:50',
            'tupoksi_jabatan' => 'required|string|max:255',
        ], [
            // Pesan error untuk thumbnail
            'thumbnail.image' => 'File yang diunggah harus berupa gambar.',
            'thumbnail.mimes' => 'Format gambar yang diperbolehkan adalah jpeg, png, jpg, atau gif.',
            'thumbnail.max' => 'Ukuran gambar tidak boleh lebih dari 1.4MB.',

            // Pesan error untuk nama
            'nama.required' => 'Nama wajib diisi.',
            'nama.max' => 'Nama tidak boleh lebih dari 100 karakter.',

            // Pesan error untuk jabatan
            'jabatan.required' => 'Jabatan wajib diisi.',
            'jabatan.max' => 'Jabatan tidak boleh lebih dari 45 karakter.',

            // Pesan error untuk NIAP
            'niap.required' => 'NIAP wajib diisi.',
            'niap.unique' => 'NIAP harus unik dan sudah terdaftar.',

            // Pesan error untuk tempat lahir
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tempat_lahir.max' => 'Tempat lahir tidak boleh lebih dari 100 karakter.',

            // Pesan error untuk tanggal lahir
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',

            // Pesan error untuk agama
            'agama.required' => 'Agama wajib diisi.',
            'agama.max' => 'Agama tidak boleh lebih dari 50 karakter.',

            // Pesan error untuk pendidikan terakhir
            'pendidikan_terakhir.required' => 'Pendidikan terakhir wajib diisi.',
            'pendidikan_terakhir.max' => 'Pendidikan terakhir tidak boleh lebih dari 100 karakter.',

            // Pesan error untuk nomor SK
            'nomor_sk.max' => 'Nomor SK tidak boleh lebih dari 255 karakter.',

            // Pesan error untuk tanggal SK
            'tanggal_sk.date' => 'Format tanggal SK tidak valid.',

            // Pesan error untuk masa jabatan
            'masa_jabatan.required' => 'Masa jabatan wajib diisi.',
            'masa_jabatan.max' => 'Masa jabatan tidak boleh lebih dari 100 karakter.',

            // Pesan error untuk status
            'status.required' => 'Status wajib diisi.',
            'status.max' => 'Status tidak boleh lebih dari 50 karakter.',

            // Pesan error untuk tupoksi jabatan
            'tupoksi_jabatan.required' => 'Tupoksi jabatan wajib diisi.',
            'tupoksi_jabatan.max' => 'Tupoksi jabatan tidak boleh lebih dari 255 karakter.',
        ]);

        // Proses unggah gambar jika ada file baru
        if ($request->hasFile('thumbnail')) {
            // Jika ada gambar lama, hapus dari storage (jika diperlukan)
            if ($pemerintah->thumbnail && Storage::disk('public')->exists($pemerintah->thumbnail)) {
                Storage::disk('public')->delete($pemerintah->thumbnail);
            }
            $gambar = $request->file('thumbnail');
            $gambarPath = $gambar->store('uploads/pemerintah', 'public');
        } else {
            // Jika tidak ada file baru, pertahankan gambar lama
            $gambarPath = $pemerintah->thumbnail;
        }

        // Update data ke database
        $pemerintah->update([
            'thumbnail' => $gambarPath,
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'niap' => $request->niap,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'agama' => $request->agama,
            'pendidikan_terakhir' => $request->pendidikan_terakhir,
            'nomor_sk' => $request->nomor_sk,
            'tanggal_sk' => $request->tanggal_sk,
            'masa_jabatan' => $request->masa_jabatan,
            'status' => $request->status,
            'tupoksi_jabatan' => $request->tupoksi_jabatan,
        ]);

        return redirect()->route('backend.pemerintah.index')->with('success', 'Data Pemerintah berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Cari data Pemerintah berdasarkan ID, jika tidak ditemukan akan melemparkan ModelNotFoundException
        $pemerintah = Pemerintah::findOrFail($id);

        // Hapus file thumbnail dari storage jika ada
        if ($pemerintah->thumbnail && Storage::disk('public')->exists($pemerintah->thumbnail)) {
            Storage::disk('public')->delete($pemerintah->thumbnail);
        }

        // Hapus data dari database
        $pemerintah->delete();

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('backend.pemerintah.index')
                         ->with('success', 'Data Pemerintah berhasil dihapus!');
    }
}
