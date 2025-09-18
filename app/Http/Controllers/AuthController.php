<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function index()
    {
        // Ambil data user yang sedang login
        $user = Auth::user();

        // Jika user ditemukan
        if ($user) {
            // Jika level user adalah super-admin
            if ($user->level == 'super-admin') {
                return redirect()->intended('super-admin');
            }
            // Jika level admin adalah admin biasa
            if ($user->level == 'admin') {
                return redirect()->intended('admin');
            }
        }

        // Jika belum login, tampilkan halaman login
        return view('auth.login');
    }

    public function proses_login(Request $request)
    {
        // Validasi input username dan password wajib diisi
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Ambil hanya username dan password dari request
        $credentials = $request->only('username', 'password');

        // Cek apakah username dan password sesuai
        if (Auth::attempt($credentials, $request->has('remember'))) {
            $user = Auth::user();

            // Jika user adalah admin, arahkan ke halaman admin
            if ($user->level == 'super-admin') {
                return redirect()->intended('super-admin');
            }

            // Jika admin adalah admin biasa, arahkan ke halaman admin
            if ($user->level == 'admin') {
                return redirect()->intended('admin');
            }

            // Jika tidak ada role tertentu, arahkan ke halaman default
            return redirect()->intended('/');
        }

        // Jika login gagal, kembalikan ke halaman login dengan pesan error
        return redirect('login')
            ->withInput()
            ->withErrors(['login_gagal' => 'Username atau password salah']);
    }

    public function register()
    {
        // Tampilkan halaman register
        return view('auth.signup');
    }

    public function proses_register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'username' => 'required|unique:users|max:255',
            'email' => 'required|email|unique:users|max:255',
            'password' => [
                'required',
                'min:6',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/',
            ],
        ], [
            // Pesan kustom untuk validasi
            'name.required' => 'Harap isi nama.',
            'username.required' => 'Harap isi username.',
            'username.unique' => 'Username sudah digunakan.',
            'email.required' => 'Harap isi email.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.', // Pesan validasi untuk email yang sudah ada
            'password.required' => 'Harap isi password.',
            'password.min' => 'Password minimal 6 huruf.',
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, dan angka.',
        ]);



        // Jika validasi gagal, kembalikan ke halaman register dengan pesan error
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Tambahkan level default dan hash password
        $request['level'] = 'admin';
        $request['password'] = bcrypt($request->password);

        // Simpan data ke tabel users
        User::create($request->all());

        // Set pesan sukses ke sesi
        Session::flash('success', 'Anda berhasil mendaftar.');

        // Setelah berhasil registrasi, arahkan ke halaman login
        return redirect()->route('signup');
    }


    public function logout(Request $request)
    {
        // Hapus session
        $request->session()->flush();

        // Jalankan fungsi logout bawaan Auth
        Auth::logout();

        // Arahkan kembali ke halaman login
        return redirect('login');
    }
}
