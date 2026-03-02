<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #e9ecef;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-card {
            width: 500px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .login-header {
            background: linear-gradient(135deg, #2f7cc0, #9c27ff);
            color: white;
            text-align: center;
            padding: 50px 20px;
        }

        .login-header i {
            font-size: 40px;
            background: rgba(255,255,255,0.2);
            padding: 20px;
            border-radius: 50%;
            margin-bottom: 20px;
        }

        .login-body {
            padding: 40px;
        }

        .role-box {
            border: 2px solid #dee2e6;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
        }

        .role-box:hover {
            border-color: #2f7cc0;
            transform: translateY(-5px);
        }

        .role-box.active {
            border-color: #2f7cc0;
            background: #f0f7ff;
        }

        .form-control {
            height: 55px;
            border-radius: 12px;
        }

        .input-group-text {
            border-radius: 12px 0 0 12px;
            background: white;
        }

        .btn-login {
            height: 55px;
            border-radius: 12px;
            font-weight: 600;
            background: #bfc5cc;
            border: none;
            transition: 0.3s;
        }

        .btn-login.active {
            background: #2f7cc0;
            color: white;
        }

        .alert-role {
            background: #fdf6e3;
            color: #ff6f00;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <i class="bi bi-shield-lock"></i>
        <h2 class="mt-3">Login Panel</h2>
        <p>Pilih role dan masukkan kredensial Anda</p>
    </div>

    <div class="login-body">
        <form method="POST" action="{{ route('login.proses') }}">
            @csrf

            <h5 class="mb-3">Pilih Role</h5>

            <div class="row mb-4">
                <div class="col-6">
                    <div class="role-box" onclick="selectRole('admin')" id="adminBox">
                        <i class="bi bi-person fs-3"></i>
                        <h6 class="mt-2">Admin</h6>
                    </div>
                </div>

                <div class="col-6">
                    <div class="role-box" onclick="selectRole('superadmin')" id="superadminBox">
                        <i class="bi bi-shield fs-3"></i>
                        <h6 class="mt-2">Super Admin</h6>
                    </div>
                </div>
            </div>

            <input type="hidden" name="role" id="roleInput">

            <div class="mb-3">
                <label>Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username">
                </div>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password">
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100" id="loginBtn">
                <i class="bi bi-box-arrow-in-right"></i> Masuk
            </button>

            <div class="alert-role d-none" id="roleAlert">
                Silakan pilih role terlebih dahulu
            </div>
        </form>
    </div>
</div>

<script>
    function selectRole(role) {
        document.getElementById('roleInput').value = role;

        document.getElementById('adminBox').classList.remove('active');
        document.getElementById('superadminBox').classList.remove('active');

        if(role === 'admin') {
            document.getElementById('adminBox').classList.add('active');
        } else {
            document.getElementById('superadminBox').classList.add('active');
        }

        document.getElementById('loginBtn').classList.add('active');
        document.getElementById('roleAlert').classList.add('d-none');
    }

    document.querySelector("form").addEventListener("submit", function(e) {
        if(!document.getElementById('roleInput').value) {
            e.preventDefault();
            document.getElementById('roleAlert').classList.remove('d-none');
        }
    });
</script>

</body>
</html>