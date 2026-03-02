@extends('layouts.app')

@section('content')
<div class="container-fluid">

<h2 class="fw-bold mb-1">Laporan Transaksi Wisata</h2>
<p class="text-muted mb-4">Februari 2026</p>

{{-- ================= SUMMARY CARD ================= --}}
<div class="row g-4 mb-4">

    <div class="col-md-3">
        <div class="card summary-card shadow-sm">
            <small>Total Revenue</small>
            <h3 class="text-primary fw-bold">
                Rp {{ number_format($summary['revenue'],0,',','.') }}
            </h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card summary-card shadow-sm">
            <small>Total Pengunjung</small>
            <h3 class="text-success fw-bold">
                {{ $summary['pengunjung'] }}
            </h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card summary-card shadow-sm">
            <small>Total Transaksi</small>
            <h3 class="fw-bold text-purple">
                {{ $summary['transaksi'] }}
            </h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card summary-card shadow-sm">
            <small>Pending</small>
            <h3 class="fw-bold text-danger">
                {{ $summary['pending'] }}
            </h3>
        </div>
    </div>

</div>

{{-- ================= TABEL ================= --}}
<div class="card shadow-sm p-4 border-0 rounded-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Daftar Transaksi</h5>
        <input type="text" class="form-control w-25"
               placeholder="Cari nama customer atau kode booking...">
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Lokasi</th>
                    <th>Tiket</th>
                    <th>Jumlah</th>
                    <th>Pembayaran</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $trx)
                <tr class="table-row-hover">
                    <td class="fw-semibold">{{ $trx['kode'] }}</td>
                    <td>{{ $trx['tanggal'] }}</td>

                    <td>
                        <div class="fw-semibold">{{ $trx['customer'] }}</div>
                    </td>

                    <td>
                        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">
                            {{ $trx['lokasi'] }}
                        </span>
                    </td>

                    <td>{{ $trx['tiket'] }}</td>

                    <td>
                        <div class="jumlah-badge">
                            {{ $trx['jumlah'] }}
                        </div>
                    </td>

                    <td>{{ $trx['pembayaran'] }}</td>

                    <td class="fw-bold">
                        Rp {{ number_format($trx['total'],0,',','.') }}
                    </td>

                    <td>
                        @if($trx['status'] == 'Selesai')
                            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                                ✓ Selesai
                            </span>
                        @else
                            <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill">
                                Pending
                            </span>
                        @endif
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

</div>
@endsection