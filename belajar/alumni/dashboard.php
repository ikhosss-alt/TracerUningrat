<?php
// C:\xampp\htdocs\belajar\alumni\dashboard.php
session_start();
include '../config/koneksi.php';

// Proteksi Keamanan: Jika bukan alumni, tendang kembali ke login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'alumni') {
    header("Location: ../auth/login.php");
    exit();
}

// Ambil nama lengkap dari session untuk ditampilkan secara dinamis
$nama_user = isset($_SESSION['nama_lengkap']) ? $_SESSION['nama_lengkap'] : 'Lulusan Unggul';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Alumni | Tracer Study UNINGRAT TUAL</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
    
    <style>
        body {
            font-family: 'Source Sans Pro', sans-serif;
            background-color: #f4f6f9;
        }
        
        /* Navbar Atas Konsisten Warna Kuning Kampus */
        .navbar-alumni {
            background-color: #F7EE05 !important;
            padding: 12px 30px;
        }
        .navbar-brand-text {
            font-weight: 700;
            color: #000000;
            font-size: 1.2rem;
        }
        .logout-link {
            color: #dc3545 !important;
            font-weight: 700;
        }

        /* Jumbotron / Banner Selamat Datang */
        .welcome-banner {
            background: linear-gradient(135deg, #17a2b8, #117a8b);
            color: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        .welcome-banner h1 {
            font-weight: 700;
            font-size: 2.5rem;
        }

        /* Card Menu Utama */
        .menu-card {
            border: none;
            border-radius: 8px;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        .icon-box {
            font-size: 3rem;
            color: #007bff;
            margin-bottom: 15px;
        }
        
        /* Footer */
        .footer-alumni {
            text-align: center;
            padding: 20px 0;
            color: #6c757d;
            font-size: 0.9rem;
            margin-top: 50px;
            border-top: 1px solid #dee2e6;
            background-color: #ffffff;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-alumni shadow-sm">
        <div class="container-fluid">
            <span class="navbar-brand-text"><i class="fas fa-user-graduate mr-2"></i>PANEL ALUMNI UNINGRAT TUAL</span>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link logout-link" href="../auth/logout.php" onclick="return confirm('Keluar dari akun alumni?')">
                        <i class="fas fa-power-off mr-1"></i> Keluar
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container mt-5">
        
        <div class="welcome-banner text-center text-md-left">
            <div class="row align-items-center">
                <div class="col-md-9">
                    <h1>Selamat Datang, <?= htmlspecialchars($nama_user); ?>!</h1>
                    <p class="lead m-0 opacity-90">Kontribusi Anda dalam mengisi Tracer Study sangat berharga untuk peningkatan mutu akreditasi Universitas Doktor Husni Ingratubun Tual.</p>
                </div>
                <div class="col-md-3 text-center d-none d-md-block">
                    <i class="fas fa-graduation-cap fa-5x opacity-30"></i>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            
            <div class="col-md-5 mb-4">
                <div class="card menu-card h-100 text-center p-4">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <div class="icon-box"><i class="fas fa-edit text-primary"></i></div>
                            <h4 class="font-weight-bold text-dark">Isi Kuesioner</h4>
                            <p class="text-muted">Masukkan fakta kesibukan, tempat kerja, serta jabatan Anda saat ini untuk dianalisis oleh sistem pakar.</p>
                        </div>
                        <a href="tracer_study.php" class="btn btn-primary btn-block font-weight-bold shadow-sm mt-3 py-2">
                            Mulai Mengisi <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-5 mb-4">
                <div class="card menu-card h-100 text-center p-4">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <div class="icon-box"><i class="fas fa-brain text-success"></i></div>
                            <h4 class="font-weight-bold text-dark">Hasil Analisis</h4>
                            <p class="text-muted">Lihat status keselarasan bidang kerja Anda berdasarkan hasil keputusan mesin inferensi Forward Chaining admin.</p>
                        </div>
                        <a href="riwayat_analisis.php" class="btn btn-success btn-block font-weight-bold shadow-sm mt-3 py-2">
                            Lihat Status Kerja <i class="fas fa-search ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <footer class="footer-alumni">
        <div class="container">
            Copyright &copy; 2026 <strong>Riski Sandi Letsoin</strong>. All Rights Reserved.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>