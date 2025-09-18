<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Post;
use App\Models\Kategori;
use Illuminate\Support\Str;
use Illuminate\Http\Request;


class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::with('kategori', 'user')->paginate(5);
        return view('backend.post.index', compact('posts')); // Mengirim data ke view
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::where('status', 1)->get()->sortBy('title');
        return view('backend.post.create',compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
            // Pastikan pengguna sudah login
    if (!auth()->check()) {
        return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu.');
    }
        // Validasi data
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'slug' => 'required|string|max:255|unique:posts,slug',
            'kontak_pengelola' => 'nullable|string|max:255',
            'produk_usaha' => 'nullable|string|max:255',
            'pengelola_usaha' => 'nullable|string|max:255',
            'konten' => 'required|string',
            'status' => 'required|boolean',
            'enable_comment' => 'required|boolean',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'judul.required' => 'Judul postingan harus diisi.',
            'judul.string' => 'Judul harus berupa teks.',
            'judul.max' => 'Judul tidak boleh lebih dari 255 karakter.',

            'kategori_id.required' => 'Kategori harus diisi.',
            'kategori_id.string' => 'Kategori harus berupa teks.',
            'kategori_id.max' => 'Kategori tidak boleh lebih dari 255 karakter.',

            'slug.required' => 'Slug harus diisi.',
            'slug.string' => 'Slug harus berupa teks.',
            'slug.max' => 'Slug tidak boleh lebih dari 255 karakter.',
            'slug.unique' => 'Slug sudah digunakan, gunakan slug yang berbeda.',

            'kontak_pengelola.string' => 'Kontak pengelola harus berupa teks.',
            'kontak_pengelola.max' => 'Kontak pengelola tidak boleh lebih dari 255 karakter.',

            'produk_usaha.string' => 'Produk usaha harus berupa teks.',
            'produk_usaha.max' => 'Produk usaha tidak boleh lebih dari 255 karakter.',

            'pengelola_usaha.string' => 'Pengelola usaha harus berupa teks.',
            'pengelola_usaha.max' => 'Pengelola usaha tidak boleh lebih dari 255 karakter.',

            'konten.required' => 'Konten harus diisi.',
            'konten.string' => 'Konten harus berupa teks.',

            'status.required' => 'Status harus diisi.',
            'status.boolean' => 'Status harus berupa nilai true atau false.',

            'enable_comment.required' => 'Pengaturan komentar harus diisi.',
            'enable_comment.boolean' => 'Pengaturan komentar harus berupa nilai true atau false.',

            'gambar.required' => 'Gambar harus diunggah.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat: jpeg, png, jpg, atau gif.',
            'gambar.max' => 'Ukuran gambar tidak boleh lebih dari 2MB.',
        ]);


         // Proses unggah gambar
         $gambarPath = null;
         if ($request->hasFile('gambar')) {
             $gambar = $request->file('gambar');
             $gambarPath = $gambar->store('uploads/posts', 'public'); // Simpan ke storage/public/uploads/posts
         }

        $gambar1Path = null;
        if ($request->hasFile('gambar1')) {
            $gambar1Path = $request->file('gambar1')->store('uploads/posts', 'public');
        }

        $gambar2Path = null;
        if ($request->hasFile('gambar2')) {
            $gambar2Path = $request->file('gambar2')->store('uploads/posts', 'public');
        }

        $gambar3Path = null;
        if ($request->hasFile('gambar3')) {
            $gambar3Path = $request->file('gambar3')->store('uploads/posts', 'public');
        }

         // Simpan data ke database
         Post::create([
             'judul' => $request->judul,
             'kategori_id' => $request->kategori_id,
             'slug' => Str::slug($request["slug"]),
             'kontak_pengelola' => $request->kontak_pengelola,
             'produk_usaha' => $request->produk_usaha,
             'pengelola_usaha' => $request->pengelola_usaha,
             'konten' => $request->konten,
             'status' => $request->status,
             'enable_comment' => $request->enable_comment,
             'gambar' => $gambarPath,
             'gambar1' => $gambar1Path,
             'gambar2' => $gambar2Path,
             'gambar3' => $gambar3Path,
             'user_id' => auth()->id(),
         ]);

         // Redirect dengan pesan sukses
         return redirect()->route('backend.posting.index')->with('success', 'Postingan berhasil dibuat!');
     }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Ambil postingan berdasarkan ID beserta relasinya (kategori dan user)
        $post = Post::with('kategori', 'user')->findOrFail($id);

        // Tampilkan view show dengan mengirim data postingan
        return view('backend.post.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Ambil data postingan berdasarkan ID
        $post = Post::findOrFail($id);

        // Ambil data kategori untuk dropdown
        $kategoris = Kategori::all();

        // Tampilkan form edit dengan data yang sudah ada
        return view('backend.post.edit', compact('post', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Pastikan pengguna sudah login
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu.');
        }

        // Validasi data
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'slug' => 'required|string|max:255|unique:posts,slug,' . $id,
            'kontak_pengelola' => 'nullable|string|max:255',
            'produk_usaha' => 'nullable|string|max:255',
            'pengelola_usaha' => 'nullable|string|max:255',
            'konten' => 'required|string',
            'status' => 'required|boolean',
            'enable_comment' => 'required|boolean',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar3' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'judul.required' => 'Judul postingan harus diisi.',
            'judul.string' => 'Judul harus berupa teks.',
            'judul.max' => 'Judul tidak boleh lebih dari 255 karakter.',

            'kategori_id.required' => 'Kategori harus diisi.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',

            'slug.required' => 'Slug harus diisi.',
            'slug.string' => 'Slug harus berupa teks.',
            'slug.max' => 'Slug tidak boleh lebih dari 255 karakter.',
            'slug.unique' => 'Slug sudah digunakan, gunakan slug yang berbeda.',

            'kontak_pengelola.string' => 'Kontak pengelola harus berupa teks.',
            'kontak_pengelola.max' => 'Kontak pengelola tidak boleh lebih dari 255 karakter.',

            'produk_usaha.string' => 'Produk usaha harus berupa teks.',
            'produk_usaha.max' => 'Produk usaha tidak boleh lebih dari 255 karakter.',

            'pengelola_usaha.string' => 'Pengelola usaha harus berupa teks.',
            'pengelola_usaha.max' => 'Pengelola usaha tidak boleh lebih dari 255 karakter.',

            'konten.required' => 'Konten harus diisi.',
            'konten.string' => 'Konten harus berupa teks.',

            'status.required' => 'Status harus diisi.',
            'status.boolean' => 'Status harus berupa nilai true atau false.',

            'enable_comment.required' => 'Pengaturan komentar harus diisi.',
            'enable_comment.boolean' => 'Pengaturan komentar harus berupa nilai true atau false.',

            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat: jpeg, png, jpg, atau gif.',
            'gambar.max' => 'Ukuran gambar tidak boleh lebih dari 2MB.',
        ]);

        // Ambil data postingan yang akan diupdate
        $post = Post::findOrFail($id);

        // Proses unggah gambar (hanya jika ada gambar baru)
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($post->gambar && file_exists(public_path('storage/' . $post->gambar))) {
                unlink(public_path('storage/' . $post->gambar));
            }

            // Simpan gambar baru
            $gambar = $request->file('gambar');
            $gambarPath = $gambar->store('uploads/posts', 'public');
        } else {
            // Jika tidak ada gambar baru, gunakan gambar lama
            $gambarPath = $post->gambar;
        }

        // Proses unggah gambar1 (hanya jika ada gambar baru)
        if ($request->hasFile('gambar1')) {
            if ($post->gambar1 && file_exists(public_path('storage/' . $post->gambar1))) {
                unlink(public_path('storage/' . $post->gambar1));
            }
            $gambar1Path = $request->file('gambar1')->store('uploads/posts', 'public');
        } else {
            $gambar1Path = $post->gambar1;
        }

        // Proses unggah gambar2 (hanya jika ada gambar baru)
        if ($request->hasFile('gambar2')) {
            if ($post->gambar2 && file_exists(public_path('storage/' . $post->gambar2))) {
                unlink(public_path('storage/' . $post->gambar2));
            }
            $gambar2Path = $request->file('gambar2')->store('uploads/posts', 'public');
        } else {
            $gambar2Path = $post->gambar2;
        }

        // Proses unggah gambar3 (hanya jika ada gambar baru)
        if ($request->hasFile('gambar3')) {
            if ($post->gambar3 && file_exists(public_path('storage/' . $post->gambar3))) {
                unlink(public_path('storage/' . $post->gambar3));
            }
            $gambar3Path = $request->file('gambar3')->store('uploads/posts', 'public');
        } else {
            $gambar3Path = $post->gambar3;
        }

        // Update data postingan
        $post->update([
            'judul' => $request->judul,
            'kategori_id' => $request->kategori_id,
            "slug" => Str::slug($request["slug"]),
            'kontak_pengelola' => $request->kontak_pengelola,
            'produk_usaha' => $request->produk_usaha,
            'pengelola_usaha' => $request->pengelola_usaha,
            'konten' => $request->konten,
            'status' => $request->status,
            'enable_comment' => $request->enable_comment,
            'gambar' => $gambarPath,
            'gambar1' => $gambar1Path,
            'gambar2' => $gambar2Path,
            'gambar3' => $gambar3Path,
            'user_id' => auth()->id(),
        ]);

        // Redirect dengan pesan sukses
        return redirect()->route('backend.posting.index')->with('success', 'Postingan berhasil diperbarui!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete(); // Menggunakan soft delete
        return redirect()->route('backend.posting.index')->with('success', 'Postingan berhasil dipindahkan ke tempat sampah.');
    }
    public function trash()
    {
        $deletedPosts = Post::onlyTrashed()->get(); // Mengambil hanya data yang terhapus
        return view('backend.post.trash', compact('deletedPosts'));
    }
    public function restore($id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $post->restore(); // Memulihkan postingan
        return redirect()->route('backend.posting.trash')->with('success', 'Postingan berhasil dipulihkan.');
    }

    public function forceDelete($id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $post->forceDelete(); // Menghapus permanen
        return redirect()->route('backend.posting.trash')->with('success', 'Postingan berhasil dihapus permanen.');
    }



}