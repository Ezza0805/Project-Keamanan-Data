<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - RSA Encryption Web</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <img src="{{ asset('foto/lock-icon.jpg') }}" alt="RSA Icon" class="icon">
                <h1>RSA Encryption Web</h1>
            </div>
            <h2>Masuk ke Akun Anda</h2>
            <form class="auth-form" id="loginForm">
                <div class="form-group">
                    <label for="email">
                        <img src="{{ asset('foto/icon-email.png') }}" alt="Email" class="input-icon">
                        <input type="email" id="email" placeholder="Email" required>
                    </label>
                </div>
                <div class="form-group">
                    <label for="password">
                        <img src="{{ asset('foto/user-icon.png') }}" alt="Password" class="input-icon">
                        <input type="password" id="password" placeholder="Kata Sandi" required>
                    </label>
                </div>
                <button type="submit" class="btn-auth">Masuk</button>
            </form>
            <div class="auth-links">
                <a href="{{ url('/Register') }}">Belum punya akun? Daftar sekarang</a>
                <a href="#">Lupa kata Sandi?</a>
            </div>
        </div>
    </div>
</body>
<script src="{{ asset('js/script.js') }}"></script>
</html>