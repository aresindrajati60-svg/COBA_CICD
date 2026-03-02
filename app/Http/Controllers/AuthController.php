<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'role' => 'required'
        ]);

        $credentials = [
            'name' => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {

            if (Auth::user()->role !== $request->role) {
                Auth::logout();
                return back()->with('error', 'Role tidak sesuai!');
            }

            if (Auth::user()->role == 'admin') {
                return redirect()->route('dashboard');
            }

            if (Auth::user()->role == 'superadmin') {
                return redirect()->route('super.dashboard');
            }
        }

        return back()->with('error', 'Username atau password salah!');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}