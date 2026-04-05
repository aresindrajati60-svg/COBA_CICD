<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Wisata</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <style>
        body {
            background-color: #f4f6f9;
            margin: 0;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: linear-gradient(180deg, #1f6fb2, #2f86d6);
            color: white;
            position: fixed;
            display: flex;
            flex-direction: column;
            padding: 10px 15px;
        }

        .sidebar-logo {
            text-align: center;
            margin-bottom: 15px;
            line-height: 0;
        }

        .sidebar-logo img {
            max-width: 200px;
            display: block;
            margin: 0 auto;
        }

        .sidebar-menu {
            flex: 1;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 10px;
            margin-bottom: 6px;
            transition: 0.3s;
            font-weight: 500;
        }

        .sidebar a:hover {
            background-color: rgba(255,255,255,0.2);
            transform: translateX(5px);
        }

        .sidebar a.active {
            background-color: rgba(255,255,255,0.25);
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .btn-logout {
            background: none;
            border: none;
            color: white;
            padding: 10px 15px;
            width: 100%;
            text-align: left;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background-color: rgba(255,255,255,0.2);
            transform: translateX(5px);
        }

        .content {
            margin-left: 260px;
            padding: 30px;
        }
    </style>
</head>
<body>

@if(Auth::check())

<div class="sidebar">

    <!-- Logo -->
    <div class="sidebar-logo">
        <img src="{{ asset('images/Logo.png') }}" alt="Logo">
    </div>

    <!-- Menu -->
    <div class="sidebar-menu">

        <a href="{{ route('dashboard') }}">
            <i class="bi bi-house"></i> Halaman Utama
        </a>

        <a href="{{ route('destinasi.index') }}">
            <i class="bi bi-geo-alt"></i> Destinasi Wisata
        </a>

        {{-- hanya superadmin --}}
        @if(auth()->user()->role == 'superadmin')
        <a href="{{ route('rekomendasi.index') }}">
            <i class="bi bi-star"></i> Rekomendasi
        </a>
        @endif

        {{-- hanya superadmin --}}
        @if(auth()->user()->role == 'superadmin')
        <a href="{{ route('users.index') }}">
            <i class="bi bi-people"></i> Kelola Users
        </a>
        @endif

        <a href="{{ route('transaksi.index') }}">
            <i class="bi bi-cart"></i> Transaksi
        </a>

    </div>

    <!-- Bottom -->
    <div class="sidebar-bottom">

        {{-- admin --}}
@if(auth()->user()->role == 'admin')
<a href="{{ route('admin.pengaturan') }}">
    <i class="bi bi-gear"></i> Pengaturan
</a>
@endif

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>

{{-- superadmin --}}
@if(auth()->user()->role == 'superadmin')
<a href="{{ route('superadmin.pengaturan') }}">
    <i class="bi bi-gear"></i> Pengaturan
</a>
@endif

    </div>

</div>

@endif

<div class="content">
    @yield('content')
</div>

</body>
</html>