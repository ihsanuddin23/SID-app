<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Password;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class ResetPasswordController extends Controller
{
    // Menampilkan form untuk reset kata sandi
    public function showResetForm($token)
    {
        return view('auth.passwords.reset', ['token' => $token]);
    }

    // Mengatur ulang kata sandi
    public function reset(Request $request)
    {
        // Validasi email dan token terlebih dahulu
        $request->validate([
            'email' => 'required|email|exists:users,email', // Pastikan email valid dan terdaftar
            'token' => 'required', // Token reset password wajib ada
        ], [
            'email.required' => 'Harap isi email terlebih dahulu.',
            'email.email' => 'Email yang Anda masukkan tidak valid.',
            'email.exists' => 'Bukan email itu yang digunakan untuk reset kata sandi.',
            'token.required' => 'Token reset password diperlukan.',
        ]);

        // Verifikasi email terdaftar
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Bukan email itu yang digunakan untuk reset kata sandi.']);
        }

        // Hanya melakukan validasi password jika email dan token valid
        $passwordRules = [
            'password' => 'required|min:6', // Password wajib diisi
            'password_confirmation' => 'required_with:password|same:password', // Konfirmasi password wajib ada jika password diisi dan harus sama dengan password
        ];

        // Validasi password dan konfirmasi password hanya jika email valid
        $messages = [
            'password.required' => 'Harap isi password terlebih dahulu.',
            'password.min' => 'Password minimal harus terdiri dari 6 karakter.',
            'password_confirmation.required_with' => 'Harap isi konfirmasi password.',
            'password_confirmation.same' => 'Password dan password konfirmasi tidak cocok.',
        ];

        // Validasi password dan konfirmasi password
        $request->validate($passwordRules, $messages);

        // Proses reset kata sandi
        $response = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                $user->forceFill([
                    'password' => bcrypt($request->password)
                ])->save();
            }
        );

        // Jika reset password berhasil
        if ($response == Password::PASSWORD_RESET) {
            return redirect()->route('reset')->with('status', 'Kata sandi berhasil diubah!');
        }

        // Jika terjadi kesalahan saat reset password
        return back()->withErrors(['email' => 'Terjadi kesalahan dalam proses reset!']);
    }
}