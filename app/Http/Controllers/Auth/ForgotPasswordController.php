<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Password;
use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{
    // Menampilkan form lupa kata sandi
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }
     // Mengirimkan email reset kata sandi
    public function sendResetLinkEmail(Request $request)
    {
         // Validasi input dengan pesan khusus
        $request->validate(
            ['email' => 'required|email'],
            [
                'email.required' => 'Harap isi email terlebih dahulu.',
                'email.email' => 'Format email tidak valid.'
            ]
        );


         // Mengirimkan link reset kata sandi ke email
         $response = Password::sendResetLink(
             $request->only('email')
         );

         if ($response == Password::RESET_LINK_SENT) {
             return back()->with('status', 'Link reset password telah dikirim ke email Anda!');
         }

         return back()->withErrors(['email' => 'Email tidak terdaftar!']);
    }
}
