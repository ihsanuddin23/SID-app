<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kategori;
use Illuminate\Support\Facades\Validator;
class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategoris = Kategori::all(); // Mengambil semua data dari tabel kategori
        return view('backend.category.index',compact('kategoris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:kategoris,slug|max:255',
        ],[
            'title.required' => 'Judul kategori wajib diisi.',
            'title.string' => 'Judul kategori harus berupa teks.',
            'title.max' => 'Judul kategori tidak boleh lebih dari 255 karakter.',
            'slug.required' => 'Slug kategori wajib diisi.',
            'slug.string' => 'Slug kategori harus berupa teks.',
            'slug.unique' => 'Slug kategori sudah digunakan, gunakan slug yang lain.',
            'slug.max' => 'Slug kategori tidak boleh lebih dari 255 karakter.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Simpan data kategori
        Kategori::create([
            'title' => $request->title,
            'slug' => $request->slug,
        ]);

        // Redirect dengan pesan sukses
        return redirect()->route('backend.kategori.index')->with('success', 'Kategori berhasil dibuat!');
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
        // Retrieve the category by ID
        $kategori = Kategori::findOrFail($id);

        // Return the edit view with the category data
        return view('backend.category.edit', compact('kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Log untuk memeriksa data yang diterima
        \Log::info($request->all());

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:kategoris,slug,' . $id,
            'status' => 'required|boolean', // Tambahkan required untuk memastikan data selalu ada
        ],
        [
            'title.required' => 'Judul kategori wajib diisi.',
            'title.string' => 'Judul kategori harus berupa teks.',
            'title.max' => 'Judul kategori tidak boleh lebih dari 255 karakter.',
            'slug.required' => 'Slug kategori wajib diisi.',
            'slug.string' => 'Slug kategori harus berupa teks.',
            'slug.unique' => 'Slug kategori sudah digunakan, gunakan slug yang lain.',
            'slug.max' => 'Slug kategori tidak boleh lebih dari 255 karakter.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $kategori = Kategori::findOrFail($id);
        $kategori->update([
            'title' => $request->title,
            'slug' => $request->slug,
            'status' => $request->status,
        ]);

        return redirect()->route('backend.kategori.index')->with('success', 'Kategori berhasil diperbarui!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Find the category by ID
        $kategori = Kategori::findOrFail($id);

        // Delete the category
        $kategori->delete();

        // Redirect with success message
        return redirect()->route('backend.kategori.index')->with('success', 'Kategori berhasil dihapus!');
    }
}