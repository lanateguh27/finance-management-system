<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login.
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses login pengguna berdasarkan email dan password.
    public function login(Request $request)
    {
        // Memvalidasi input email dan password.
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Memeriksa kecocokan email dan password dengan database.
        if (Auth::attempt($credentials)) {

            // Memperbarui session untuk mencegah session fixation.
            $request->session()->regenerate();

            // Mengarahkan pengguna ke dashboard setelah login.
            return redirect()->route('dashboard')
                ->with('success', 'Login berhasil. Selamat datang!');
        }

        // Mengembalikan pengguna ke halaman login jika gagal.
        return back()
            ->withErrors([
                'email' => 'Email atau password yang dimasukkan salah.',
            ])
            ->onlyInput('email');
    }

    // Mengakhiri sesi login pengguna.
    public function logout(Request $request)
    {
        // Menghapus autentikasi pengguna saat ini.
        Auth::logout();

        // Menghapus seluruh data session.
        $request->session()->invalidate();

        // Membuat token CSRF baru.
        $request->session()->regenerateToken();

        // Mengarahkan pengguna kembali ke halaman login.
        return redirect()->route('login')
            ->with('success', 'Anda berhasil logout.');
    }
}
