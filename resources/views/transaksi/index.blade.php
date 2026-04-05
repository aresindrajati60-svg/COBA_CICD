@extends('layouts.app')

@section('content')
<div class="container-fluid">

<h2 class="fw-bold mb-1">Laporan Transaksi Wisata</h2>
<p class="text-muted mb-4">Februari 2026</p>

{{-- ================= SUMMARY CARD ================= --}}
<div class="row g-4 mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <small>Total Revenue</small>
            <h3 class="text-primary fw-bold">
                -
            </h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <small>Total Pengunjung</small>
            <h3 class="text-success fw-bold">
                -
            </h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <small>Total Transaksi</small>
            <h3 class="fw-bold text-purple">
                -
            </h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <small>Pending</small>
            <h3 class="fw-bold text-danger">
                -
            </h3>
        </div>
    </div>

</div>


{{-- ================= GRAFIK ================= --}}
<div class="row g-4 mb-4">

    <div class="col-md-6">
        <div class="card shadow-sm p-4 border-0 rounded-4">
            <h5 class="fw-bold mb-3">Tren Revenue & Pengunjung Harian</h5>
            <div id="revenueChart"></div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm p-4 border-0 rounded-4">
            <h5 class="fw-bold mb-3">Metode Pembayaran</h5>
            <div id="paymentChart"></div>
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

                <tr>
                    <td colspan="9" class="text-center text-muted py-4">
                        Belum ada data transaksi
                    </td>
                </tr>

            </tbody>

        </table>
    </div>

</div>

</div>


{{-- ================= SCRIPT GRAFIK ================= --}}

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>

document.addEventListener("DOMContentLoaded", function () {

    // LINE CHART
    var options = {
        chart: {
            type: 'line',
            height: 300
        },

        series: [
            {
                name: 'Revenue',
                data: [700000,300000,700000,850000,250000,500000,300000,400000,450000,200000,350000,300000,250000,300000,200000]
            },
            {
                name: 'Visitors',
                data: [7,3,4,8,2,3,5,3,2,1,3,4,2,3,4]
            }
        ],

        xaxis: {
            categories: [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15]
        }
    };

    var chart = new ApexCharts(
        document.querySelector("#revenueChart"),
        options
    );

    chart.render();


    // PIE CHART
    var paymentOptions = {

        chart: {
            type: 'pie',
            height: 300
        },

        labels: [
            'QRIS',
            'Transfer Bank',
            'E-Wallet'
        ],

        series: [32,31,13]

    };

    var paymentChart = new ApexCharts(
        document.querySelector("#paymentChart"),
        paymentOptions
    );

    paymentChart.render();

});

</script>

@endsection