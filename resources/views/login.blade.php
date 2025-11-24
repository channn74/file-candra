<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Website Sistem Informasi</title>

    <!-- Hubungkan file CSS -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <div class="background"></div>

    <div class="login-container">
        <div class="login-box">
            <img src="{{ asset('images/logo_login.png') }}" alt="Logo Universitas" class="logo">

            <form method="POST" action="{{ url('/Login')}}>
                @csrf
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Kata sandi" required>
                <button type="submit">Masuk</button>
            </form>

            <a href="#" class="forgot">Belum punya akun? Daftar di sini</a>
        </div>
    </div>
</body>
</html>