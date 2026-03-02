@extends('layouts.app')

@section('content')

<h4 class="fw-bold">Selamat Datang, Rizal Jamali!</h4>
<p class="text-muted">Dashboard Sistem Informasi Destinasi Wisata CIAYUMAJAKUNING!</p>

<div class="row mt-4">

    <!-- Destinasi -->
    <div class="col-md-3">
        <a href="{{ route('destinasi.index') }}" class="text-decoration-none text-dark">
            <div class="card card-stat shadow-sm card-click">
                <div class="d-flex justify-content-between">
                    <div>
                        <small>Total Destinasi Wisata</small>
                        <h4 class="fw-bold">100</h4>
                        <small class="text-success">+12 dari bulan lalu</small>
                    </div>
                    <i class="bi bi-geo-alt fs-3 text-primary"></i>
                </div>
            </div>
        </a>
    </div>

    <!-- Users -->
    <div class="col-md-3">
        <a href="{{ route('users.index') }}" class="text-decoration-none text-dark">
            <div class="card card-stat shadow-sm card-click">
                <div class="d-flex justify-content-between">
                    <div>
                        <small>Total Pengguna</small>
                        <h4 class="fw-bold">8,543</h4>
                        <small class="text-success">+234 dari bulan lalu</small>
                    </div>
                    <i class="bi bi-people fs-3 text-success"></i>
                </div>
            </div>
        </a>
    </div>

    <!-- Transaksi -->
    <div class="col-md-3">
        <a href="{{ route('transaksi.index') }}" class="text-decoration-none text-dark">
            <div class="card card-stat shadow-sm card-click">
                <div class="d-flex justify-content-between">
                    <div>
                        <small>Transaksi Bulan Ini</small>
                        <h4 class="fw-bold">2,341</h4>
                        <small class="text-success">+18% dari bulan lalu</small>
                    </div>
                    <i class="bi bi-cart fs-3 text-danger"></i>
                </div>
            </div>
        </a>
    </div>

    <!-- Pendapatan -->
    <div class="col-md-3">
        <a href="{{ route('transaksi.index') }}" class="text-decoration-none text-dark">
            <div class="card card-stat shadow-sm card-click">
                <div class="d-flex justify-content-between">
                    <div>
                        <small>Pendapatan</small>
                        <h4 class="fw-bold">Rp 125.4 Jt</h4>
                        <small class="text-success">+15% dari bulan lalu</small>
                    </div>
                    <i class="bi bi-currency-dollar fs-3 text-warning"></i>
                </div>
            </div>
        </a>
    </div>

</div>

<div class="row mt-4">

    <!-- Aktivitas -->
    <div class="col-md-8">
        <div class="card p-4 shadow-sm">
            <h6 class="fw-bold mb-3">Aktivitas Terkini</h6>

            @for($i = 0; $i < 5; $i++)
                <a href="{{ route('destinasi.index') }}" class="text-decoration-none text-dark">
                    <div class="activity-item card-click p-2 rounded d-flex justify-content-between align-items-center">
                        <div>
                            <strong>Admin Wisata 1</strong><br>
                            <small class="text-muted">Menambahkan destinasi "Pantai Pangandaran"</small>
                        </div>
                        <span class="badge bg-success">Success</span>
                    </div>
                </a>
            @endfor

        </div>
    </div>

    <!-- Kategori -->
    <div class="col-md-4">
        <div class="card p-4 shadow-sm">
            <h6 class="fw-bold mb-3">Kategori Wisata</h6>

            <ul class="list-unstyled">
                <li><a href="{{ route('destinasi.index') }}" class="text-decoration-none text-dark">🔴 Pantai</a></li>
                <li><a href="{{ route('destinasi.index') }}" class="text-decoration-none text-dark">🟡 Gunung & Alam</a></li>
                <li><a href="{{ route('destinasi.index') }}" class="text-decoration-none text-dark">🟢 Budaya & Sejarah</a></li>
                <li><a href="{{ route('destinasi.index') }}" class="text-decoration-none text-dark">🔵 Curug</a></li>
                <li><a href="{{ route('destinasi.index') }}" class="text-decoration-none text-dark">🟣 Waterpark</a></li>
            </ul>

        </div>
    </div>

</div>

@endsection