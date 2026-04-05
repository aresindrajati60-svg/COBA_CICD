<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Proses login user
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        // Persiapkan credentials
        $credentials = [
            'name' => $request->username, // pastikan kolom 'name' di users
            'password' => $request->password
        ];

        // Coba login
        if (Auth::attempt($credentials)) {

            // Regenerate session untuk keamanan
            $request->session()->regenerate();

            $user = Auth::user();

            // Cek role user, hanya admin atau superadmin yang bisa login
            if (!in_array($user->role, ['admin', 'superadmin'])) {
                Auth::logout();
                return back()->with('error', 'Anda tidak memiliki akses.');
            }

            // Redirect ke dashboard
            return redirect()->route('dashboard');
        }

        // Jika gagal login
        return back()->with('error', 'Username atau password salah!');
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidate session dan regenerate token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}