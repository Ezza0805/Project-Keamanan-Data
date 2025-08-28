<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>RSA Encryption Web</title>
    @vite('resources/css/app.css') <!-- gunakan Vite untuk load CSS -->
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <img src="lock-icon.jpg" alt="RSA Icon" class="icon">
            <span>Web Enkripsi RSA Kelompok 1</span>
        </div>
        <div class="nav-links">
            <a href="#" class="active">Home</a>
            <a href="#">Cara Kerja</a>
            <a href="#">Tentang</a>
            <a href="login.html" class="nav-login">Login/Daftar</a>
        </div>
    </nav>

    <main class="hero">
        <h1>Amankan Data Anda dengan <span class="highlight">RSA Encryption</span></h1>
        <p class="subtitle">Layanan gratis untuk mengenkripsi dan mendekripsi pesan dengan metode RSA.</p>
        
        <div class="cta-buttons">
            <!-- <button class="btn primary">Mulai Enkripsi</button> -->
            <!-- <button class="btn secondary">Pelajari Lebih Lanjut</button> -->
        </div>

        <div class="features">
            <div class="feature-card">
                <div class="feature-icon">✓</div>
                <p>Enkripsi Pesan</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">0</div>
                <p>Dekripsi Pesan</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">+</div>
                <p>Kunci Publik & Privat</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💻</div>
                <p>Langsung di Browser</p>
            </div>
        </div>
    </main>

    <section class="how-it-works">
        <h2>Cara Kerja</h2>
        <div class="steps">
            <div class="step">
                <div class="step-number">1</div>
                <p>Masukkan pesan</p>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <p>Hasil kan pasangan kunci</p>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <p>Enkripsi & dekripsi pesan</p>
            </div>
            <div class="step">
                <div class="step-number">4</div>
                <p>Selesai!</p>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-links">
            <a href="#">Tentang Kami</a>
            <a href="#">Kontak</a>
            <a href="#">GitHub</a>
            <a href="#">Disclaimer</a>
        </div>
        <p class="copyright">© 2024 RSA Encryption Web</p>
    </footer>
    @vite('resources/js/script.js')
</body>
</html>