<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function destinasi()
    {
        return view('destinasi.index'); 
    }

    public function detail($id)
    {
        return view('destinasi.detail', compact('id'));
    }

    public function rekomendasi()
    {
        return view('rekomendasi.index');
    }

    public function users()
    {
        return view('user.index');
    }

    public function transaksi()
    {
        return view('transaksi.index');
    }

    public function akun()
    {
        return view('user.akun');
    }

    public function pengaturan()
    {
        return view('pengaturan');
    }
}