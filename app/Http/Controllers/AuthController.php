<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. Menampilkan Halaman Login
    public function showLogin()
    {
        // Kalau user udah login, langsung lempar ke dashboard admin
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.login');
    }

    // 2. Memproses Aksi Login
    public function login(Request $request)
    {
        // Validasi input sesuai syarat dosen (kolom username & password)
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi, Bob!',
            'password.required' => 'Password-nya jangan lupa diisi!',
        ]);

        // Proses autentikasi manual
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        // Jika gagal login, balikin ke halaman login dengan pesan error
        return back()->withErrors([
            'loginError' => 'Username atau password salah nih, coba cek lagi!',
        ])->onlyInput('username');
    }

    // 3. Memproses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
