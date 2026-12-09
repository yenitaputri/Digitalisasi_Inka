<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Proses login pengguna.
     */
    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Periksa username dan password
        if (Auth::attempt($credentials)) {

            // Regenerasi session setelah login
            $request->session()->regenerate();

            // Arahkan semua pengguna ke dashboard admin
            return redirect()->route('admin.dashboard');
        }

        // Jika login gagal
        return back()->withErrors([
            'username' => 'Username atau password yang Anda masukkan salah.',
        ])->onlyInput('username');
    }

    /**
     * Proses logout pengguna.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Hapus session pengguna
        $request->session()->invalidate();

        // Regenerasi token keamanan
        $request->session()->regenerateToken();

        // Kembali ke halaman utama
        return redirect()->route('home');
    }
}
