<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - RSA Encryption Web</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <img src="{{ asset('foto/lock-icon.jpg') }}" alt="RSA Icon" class="icon">
                <h1>Eknripsi RSA</h1>
            </div>
            <h2>Buat Akun Baru</h2>
            <form class="auth-form" id="registerForm">
                <div class="form-group">
                    <label for="fullname">
                        <img src="{{ asset('foto/user-icon.png') }}" alt="Password" class="input-icon">
                        <input type="text" id="fullname" placeholder="Nama Lengkap" required>
                    </label>
                </div>
                <div class="form-group">
                    <label for="email">
                        <img src="{{ asset('foto/icon-email.png') }}" alt="Email" class="input-icon">
                        <input type="email" id="email" placeholder="Email" required>
                    </label>
                </div>
                <div class="form-group">
                    <label for="password">
                        <img src="{{ asset('foto/lock-icon.jpg') }}" alt="Password" class="input-icon">
                        <input type="password" id="password" placeholder="Kata Sandi" required>
                    </label>
                </div>
                <div class="form-group">
                    <label for="confirm-password">
                        <img src="{{ asset('foto/lock-icon.jpg') }}" alt="Confirm Password" class="input-icon">
                        <input type="password" id="confirm-password" placeholder="Konfirmasi Kata Sandi" required>
                    </label>
                </div>
                <button type="submit" class="btn-auth">Daftar</button>
            </form>
            <div class="auth-links">
                <a href="{{ url('/Login-daftar') }}">Sudah punya akun? Masuk sekarang</a>
            </div>
        </div>
    </div>
</body> 
<script src="{{ asset('js/script.js') }}"></script>
</html>