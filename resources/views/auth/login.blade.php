<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background: linear-gradient(135deg,#4e73df,#1cc88a);
    font-family: 'Segoe UI', sans-serif;
}

.login-card{
    width:380px;
    border-radius:20px;
    padding:35px;
    backdrop-filter: blur(10px);
    background: rgba(255,255,255,0.9);
    box-shadow:0 20px 40px rgba(0,0,0,0.2);
}

.login-title{
    text-align:center;
    margin-bottom:25px;
}

.login-title i{
    font-size:40px;
    color:#4e73df;
}

.form-control{
    border-radius:10px;
    padding:12px;
}

.input-group-text{
    border-radius:10px 0 0 10px;
}

.btn-login{
    border-radius:10px;
    padding:12px;
    font-weight:600;
    background:#4e73df;
    border:none;
}

.btn-login:hover{
    background:#2e59d9;
}

.footer-text{
    text-align:center;
    margin-top:15px;
    font-size:14px;
    color:#777;
}

</style>

</head>

<body>

<div class="login-card">

<div class="login-title">
<i class="bi bi-shield-lock"></i>
<h3 class="fw-bold mt-2">Login Panel</h3>
<p class="text-muted">Silakan masuk ke dashboard</p>
</div>

<form method="POST" action="{{ route('login.proses') }}">
@csrf

<div class="mb-3">
<label class="form-label">Username</label>
<div class="input-group">
<span class="input-group-text">
<i class="bi bi-person"></i>
</span>
<input type="text" name="username" class="form-control" placeholder="Masukkan username">
</div>
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<div class="input-group">
<span class="input-group-text">
<i class="bi bi-lock"></i>
</span>
<input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password">
<span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
<i class="bi bi-eye"></i>
</span>
</div>
</div>

<button class="btn btn-login w-100">
<i class="bi bi-box-arrow-in-right"></i> Login
</button>

</form>

<div class="footer-text">
© 2026 WisKuy
</div>

</div>

<script>

function togglePassword(){
let pass=document.getElementById("password");

if(pass.type==="password"){
pass.type="text";
}else{
pass.type="password";
}

}

</script>

</body>
</html>