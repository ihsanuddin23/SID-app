<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        // Validasi data
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email',
            'comment' => 'required',
            'post_id' => 'required|exists:posts,id',
            'parent_id' => 'nullable|exists:comments,id',
        ]);

        // Simpan komentar
        $comment = Comment::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'comment' => $validated['comment'],
            'post_id' => $validated['post_id'],
            'parent_id' => $validated['parent_id'] ?? null,
            'is_approved' => false, // Admin harus menyetujui komentar
        ]);

        return back()->with('success', 'Komentar Anda telah dikirim dan menunggu persetujuan admin.');
    }
}