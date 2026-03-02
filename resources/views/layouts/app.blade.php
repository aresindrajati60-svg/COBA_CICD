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

    <style>
        body {
            background-color: #f4f6f9;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: linear-gradient(180deg, #1f6fb2, #2f86d6);
            color: white;
            position: fixed;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            border-radius: 8px;
            margin: 5px 10px;
        }

        .sidebar a:hover {
            background-color: rgba(255,255,255,0.2);
        }

        .content {
            margin-left: 260px;
            padding: 30px;
        }

        .card-stat {
            border: none;
            border-radius: 15px;
            padding: 15px;
        }

        .activity-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .badge-success {
            background-color: #28a745;
        }

        /* 🔥 Tambahan Efek Klik */
        .card-click {
            cursor: pointer;
            transition: 0.3s;
        }

        .card-click:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        /* 🔥 Destinasi Card Modern */
        .destinasi-card {
            border-radius: 15px;
            transition: 0.3s;
            cursor: pointer;
        }

        .destinasi-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 25px rgba(0,0,0,0.1);
        }

        /* 🔥 Search Bar Rounded */
        .input-group {
            border-radius: 12px;
            overflow: hidden;
        }

        /* 🔥 Button Rounded */
        .btn-primary {
            border-radius: 10px;
        }

    </style>
</head>
<body>

<div class="sidebar p-3 text-center">
    <img src="{{ asset('images/Logo.png') }}" alt="Logo" class="img-fluid mb-4" style="max-width: 150px;">


    <a href="{{ route('dashboard') }}">
        <i class="bi bi-house"></i> Halaman Utama
    </a>

    <a href="{{ route('destinasi.index') }}">
        <i class="bi bi-geo-alt"></i> Destinasi Wisata
    </a>

    <a href="{{ route('rekomendasi.index') }}">
        <i class="bi bi-star"></i> Rekomendasi
    </a>

    <a href="{{ route('users.index') }}">
        <i class="bi bi-people"></i> Data Users
    </a>

    <a href="{{ route('transaksi.index') }}">
        <i class="bi bi-cart"></i> Transaksi
    </a>

    <a href="{{ route('akun') }}">
        <i class="bi bi-person"></i> Kelola Akun
    </a>

    <div class="mt-5">
       <form action="{{ route('logout') }}" method="POST" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-link text-white text-decoration-none p-0 ms-3">
        <i class="bi bi-box-arrow-left"></i> Logout
    </button>
</form>

        <a href="{{ route('pengaturan') }}">
            <i class="bi bi-gear"></i> Pengaturan
        </a>
    </div>
</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>