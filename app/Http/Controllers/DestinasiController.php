<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DestinasiController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $destinasi = Destinasi::with('kategori')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('nama', 'like', "%$keyword%")
                      ->orWhere('lokasi', 'like', "%$keyword%");
            })
            ->latest()
            ->paginate(12);

        return view('destinasi.index', compact('destinasi', 'keyword'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('destinasi.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'alamat_lengkap' => 'required|string',
            'jam_buka_weekday' => 'nullable|string|max:100',
            'jam_buka_weekend' => 'nullable|string|max:100',
            'harga_tiket_weekday' => 'nullable|numeric',
            'harga_tiket_weekend' => 'nullable|numeric',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('destinasi', 'public');
        }

        Destinasi::create([
            'nama' => $data['nama'],
            'lokasi' => $data['lokasi'],
            'deskripsi' => $data['deskripsi'],
            'alamat_lengkap' => $data['alamat_lengkap'],
            'weekday' => $data['jam_buka_weekday'] ?? 'Belum ditentukan',
            'weekend' => $data['jam_buka_weekend'] ?? 'Belum ditentukan',
            'harga_tiket_weekday' => $data['harga_tiket_weekday'] ?? 0,
            'harga_tiket_weekend' => $data['harga_tiket_weekend'] ?? 0,
            'id_kategori' => $data['id_kategori'],
            'foto' => $data['foto'] ?? null,
        ]);

        return redirect()->route('destinasi.index')
            ->with('success', 'Destinasi berhasil ditambahkan!');
    }

    public function edit(Destinasi $destinasi)
    {
        $kategori = Kategori::all();
        return view('destinasi.edit', compact('destinasi','kategori'));
    }

    public function update(Request $request, Destinasi $destinasi)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'alamat_lengkap' => 'required|string',
            'jam_buka_weekday' => 'nullable|string|max:100',
            'jam_buka_weekend' => 'nullable|string|max:100',
            'harga_tiket_weekday' => 'nullable|numeric',
            'harga_tiket_weekend' => 'nullable|numeric',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {

            if ($destinasi->foto && Storage::disk('public')->exists($destinasi->foto)) {
                Storage::disk('public')->delete($destinasi->foto);
            }

            $data['foto'] = $request->file('foto')->store('destinasi', 'public');
        }

        $destinasi->update([
            'nama' => $data['nama'],
            'lokasi' => $data['lokasi'],
            'deskripsi' => $data['deskripsi'],
            'alamat_lengkap' => $data['alamat_lengkap'],
            'weekday' => $data['jam_buka_weekday'] ?? 'Belum ditentukan',
            'weekend' => $data['jam_buka_weekend'] ?? 'Belum ditentukan',
            'harga_tiket_weekday' => $data['harga_tiket_weekday'] ?? 0,
            'harga_tiket_weekend' => $data['harga_tiket_weekend'] ?? 0,
            'id_kategori' => $data['id_kategori'],
            'foto' => $data['foto'] ?? $destinasi->foto,
        ]);

        return redirect()->route('destinasi.index')
            ->with('success', 'Destinasi berhasil diperbarui!');
    }

    public function destroy(Destinasi $destinasi)
    {
        if ($destinasi->foto && Storage::disk('public')->exists($destinasi->foto)) {
            Storage::disk('public')->delete($destinasi->foto);
        }

        $destinasi->delete();

        return redirect()->route('destinasi.index')
            ->with('success', 'Destinasi berhasil dihapus!');
    }
}