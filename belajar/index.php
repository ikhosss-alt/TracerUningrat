<?php
// C:\xampp\htdocs\belajar\index.php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracer Study | Universitas Doktor Husni Ingratubun Tual</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
    
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Source Sans Pro', sans-serif;
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
        }
        .navbar-custom {
            background: linear-gradient(135deg, #F7EE05, #E5DC04) !important;
            padding: 15px 40px;
            border-bottom: 3px solid #dcd303;
        }
        
        /* PENGATURAN LOGO DI KIRI ATAS */
        .navbar-brand img {
            height: 45px;
            width: auto;
            margin-right: 12px;
            object-fit: contain;
        }
        
        .brand-text {
            font-weight: 700;
            color: #111111;
            font-size: 1.35rem;
            vertical-align: middle;
        }
        .nav-link-custom {
            color: #111111 !important;
            font-weight: 700;
            font-size: 1.1rem;
            margin-left: 25px;
            padding: 6px 16px !important;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        .nav-link-custom:hover {
            background-color: rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }
        .nav-login {
            background-color: #111111;
            color: #F7EE05 !important;
        }
        
        /* HERO SECTION WITH BACKGROUND IMAGE */
        .hero-section {
            position: relative;
            padding: 120px 20px;
            background: linear-gradient(rgba(255, 255, 255, 0.82), rgba(255, 255, 255, 0.82)), 
                        url('./assets/img/kampus_uningrat.jpg') no-repeat center center;
            background-size: cover;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
        }
        
        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            color: #111111;
            margin-bottom: 5px;
        }
        .hero-subtitle {
            font-size: 1.75rem;
            font-weight: 600;
            font-style: italic;
            color: #333333;
            margin-bottom: 35px; /* Jarak disesuaikan kembali agar proporsional */
        }
        .btn-mulai {
            background-color: #F7EE05;
            color: #111;
            font-weight: 700;
            font-size: 1.1rem;
            padding: 12px 35px;
            border-radius: 30px;
            border: 2px solid #dcd303;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .btn-mulai:hover {
            background-color: #111;
            color: #F7EE05;
            border-color: #111;
        }
        .info-cards {
            padding: 60px 0;
            background-color: #ffffff;
            flex: 1;
        }
        .feature-card {
            border: none;
            border-radius: 12px;
            background-color: #f8f9fa;
            padding: 30px 20px;
        }
        .footer-custom {
            background: linear-gradient(135deg, #F7EE05, #E5DC04) !important;
            color: #111111;
            padding: 18px 0;
            font-weight: 700;
            text-align: center;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="./assets/img/logo_uningrat.png" alt="Logo UNINGRAT TUAL" onerror="this.style.display='none'">
                <span class="brand-text">UNINGRAT TUAL</span>
            </a>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="index.php"><i class="fas fa-home mr-1"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom nav-login" href="auth/login.php">
                            <i class="fas fa-sign-in-alt mr-1"></i> Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div class="container">
            <h1 class="hero-title">Tracer Study</h1>
            <p class="hero-subtitle">Universitas Doktor Husni Ingratubun Tual</p>
            
            <a href="auth/login.php" class="btn btn-mulai shadow">
                <i class="fas fa-rocket mr-2"></i> Isi Kuesioner Sekarang
            </a>
        </div>
    </header>

    <section class="info-cards">
        <div class="container text-center">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card feature-card h-100">
                        <div class="feature-icon" style="font-size:2.5rem; color:#007bff;"><i class="fas fa-database"></i></div>
                        <h5 class="font-weight-bold mt-2">Pengumpulan Fakta</h5>
                        <p class="text-muted m-0">Alumni menginputkan data kesibukan profesi, bidang keahlian, dan masa tunggu kerja secara praktis.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card feature-card h-100">
                        <div class="feature-icon" style="font-size:2.5rem; color:#6f42c1;"><i class="fas fa-brain"></i></div>
                        <h5 class="font-weight-bold mt-2">Forward Chaining</h5>
                        <p class="text-muted m-0">Sistem pakar menganalisis keselarasan horizontal bidang ilmu lulusan terhadap realita bursa kerja.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card feature-card h-100">
                        <div class="feature-icon" style="font-size:2.5rem; color:#28a745;"><i class="fas fa-chart-bar"></i></div>
                        <h5 class="font-weight-bold mt-2">Evaluasi IKU</h5>
                        <p class="text-muted m-0">Menghasilkan laporan statistika akurat penyerapan lulusan demi peningkatan mutu akreditasi kampus.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-custom">
        <div class="container">
            Copyright &copy; 2026 Riski Sandi Letsoin.
        </div>
    </footer>

</body>
</html>