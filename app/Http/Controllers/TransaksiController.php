<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $summary = [
            'revenue' => 5960000,
            'pengunjung' => 49,
            'transaksi' => 20,
            'pending' => 2
        ];

        $lokasi = [
            [
                'nama' => 'Taman Safari',
                'revenue' => 2100000,
                'pengunjung' => 8,
                'persen' => -6
            ],
            [
                'nama' => 'Gunung Bromo',
                'revenue' => 2050000,
                'pengunjung' => 12,
                'persen' => 17
            ],
            [
                'nama' => 'Candi Borobudur',
                'revenue' => 1100000,
                'pengunjung' => 14,
                'persen' => -8
            ],
        ];

        $transactions = [
            [
                'kode' => 'PKT001',
                'tanggal' => '1 Feb 2026',
                'customer' => 'Budi Santoso',
                'lokasi' => 'Pantai Kuta',
                'tiket' => 'Reguler Dewasa',
                'jumlah' => 2,
                'pembayaran' => 'QRIS',
                'total' => 100000,
                'status' => 'Selesai'
            ],
            [
                'kode' => 'GMB001',
                'tanggal' => '1 Feb 2026',
                'customer' => 'Siti Nurhaliza',
                'lokasi' => 'Gunung Bromo',
                'tiket' => 'Premium',
                'jumlah' => 4,
                'pembayaran' => 'Transfer Bank',
                'total' => 600000,
                'status' => 'Selesai'
            ],
        ];

        return view('transaksi.index', compact('summary', 'lokasi', 'transactions'));
    }
}