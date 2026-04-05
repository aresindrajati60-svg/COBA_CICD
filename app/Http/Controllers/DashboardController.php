<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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

    // ================= PENGATURAN =================
    public function adminPengaturan()
    {
        $user = auth()->user();

        return view('admin.settings', compact('user'));
    }

    // ================= UPDATE PROFIL =================
    public function updateProfile(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name'  => 'required',
            'email'      => 'required|email',
            'photo'      => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $user = Auth::user();

        // upload foto
        if ($request->hasFile('photo')) {

            if ($user->photo && file_exists(public_path($user->photo))) {
                unlink(public_path($user->photo));
            }

            $file = $request->file('photo');
            $filename = time().'.'.$file->getClientOriginalExtension();

            $file->move(public_path('uploads/profile'), $filename);

            $user->photo = 'uploads/profile/'.$filename;
        }

        $user->first_name = $request->first_name;
        $user->last_name  = $request->last_name;
        $user->email      = $request->email;
        $user->phone      = $request->phone;
        $user->bio        = $request->bio;
        $user->location   = $request->location;

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    // ================= UPDATE PASSWORD =================
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Password saat ini salah!');
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password berhasil diubah!');
    }

    public function superadminPengaturan()
    {
        return view('dashboard.superadmin-pengaturan');
    }
}