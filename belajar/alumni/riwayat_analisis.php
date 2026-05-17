<?php
// C:\xampp\htdocs\belajar\alumni\riwayat_analisis.php
session_start();
include '../config/koneksi.php';

// Proteksi Keamanan: Jika bukan alumni, tendang kembali ke login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'alumni') {
    header("Location: ../auth/login.php");
    exit();
}

// Ambil NIM dari session login untuk memfilter data milik alumni ini saja
$session_nim = $_SESSION['username'];

// Ambil riwayat kuesioner alumni yang bersangkutan
$query_riwayat = mysqli_query($conn, "SELECT * FROM tracer_kuesioner WHERE nim = '$session_nim' ORDER BY id_kuesioner DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Analisis | Tracer Study UNINGRAT TUAL</title>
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

        .card-custom {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            background-color: #ffffff;
        }
        .card-header-custom {
            background-color: #ffffff;
            border-bottom: 2px solid #e9ecef;
            padding: 20px;
        }
        
        /* Style Log Penjelasan Pakar */
        .log-box {
            background-color: #f8f9fa;
            border-left: 4px solid #17a2b8;
            padding: 12px;
            border-radius: 0 8px 8px 0;
            font-size: 0.9rem;
            color: #495057;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-alumni shadow-sm">
        <div class="container-fluid">
            <a href="dashboard.php" class="navbar-brand-text text-decoration-none">
                <i class="fas fa-user-graduate mr-2"></i>PANEL ALUMNI UNINGRAT TUAL
            </a>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link logout-link" href="../auth/logout.php" onclick="return confirm('Keluar dari akun alumni?')">
                        <i class="fas fa-power-off mr-1"></i> Keluar
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12">
                
                <div class="card card-custom">
                    <div class="card-header card-header-custom d-flex justify-content-between align-items-center">
                        <h4 class="m-0 font-weight-bold text-dark">
                            <i class="fas fa-history mr-2 text-success"></i>Riwayat Pengisian & Hasil Analisis Kerja
                        </h4>
                        <a href="dashboard.php" class="btn btn-sm btn-light border font-weight-bold px-3">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
                        </a>
                    </div>
                    
                    <div class="card-body p-0 table-responsive">
                        <table class="table table-hover table-striped text-center m-0">
                            <thead class="bg-light text-secondary">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal Isi</th>
                                    <th>Program Studi</th>
                                    <th>Status Kerja</th>
                                    <th>Jabatan / Profesi</th>
                                    <th>Kesesuaian Bidang</th>
                                    <th class="text-left">Keterangan Keputusan Sistem Pakar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                if (mysqli_num_rows($query_riwayat) > 0) {
                                    while ($row = mysqli_fetch_assoc($query_riwayat)) {
                                        
                                        // Pewarnai Badge Status Kesesuaian Bidang
                                        if ($row['kesesuaian_bidang'] == 'Belum Dianalisis') {
                                            $badge = '<span class="badge badge-warning py-1 px-3">Belum Dianalisis</span>';
                                            $log_color = 'border-left: 4px solid #ffc107;';
                                            $pakar_text = '<span class="text-muted italic">Mohon tunggu, Admin pusat sedang memproses pengujian kecocokan data...</span>';
                                        } else if ($row['kesesuaian_bidang'] == 'Sangat Sesuai') {
                                            $badge = '<span class="badge badge-success py-1 px-3"><i class="fas fa-check-circle mr-1"></i>Sangat Sesuai</span>';
                                            $log_color = 'border-left: 4px solid #28a745;';
                                            $pakar_text = htmlspecialchars($row['hasil_pakar']);
                                        } else if ($row['kesesuaian_bidang'] == 'Sesuai (Mandiri)') {
                                            $badge = '<span class="badge text-white py-1 px-3" style="background-color: #6f42c1;"><i class="fas fa-store mr-1"></i>Sesuai (Mandiri)</span>';
                                            $log_color = 'border-left: 4px solid #6f42c1;';
                                            $pakar_text = htmlspecialchars($row['hasil_pakar']);
                                        } else {
                                            $badge = '<span class="badge badge-danger py-1 px-3"><i class="fas fa-times-circle mr-1"></i>Tidak Sesuai</span>';
                                            $log_color = 'border-left: 4px solid #dc3545;';
                                            $pakar_text = htmlspecialchars($row['hasil_pakar']);
                                        }
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><span class="font-weight-bold text-secondary"><?= date('d-m-Y', strtotime($row['tanggal_isi'])); ?></span></td>
                                    <td><?= htmlspecialchars($row['prodi']); ?></td>
                                    <td><span class="badge badge-light border"><?= htmlspecialchars($row['status_kerja']); ?></span></td>
                                    <td class="font-weight-bold text-dark"><?= htmlspecialchars($row['jabatan']); ?></td>
                                    <td><?= $badge; ?></td>
                                    <td class="text-left" style="min-width: 320px;">
                                        <div class="log-box" style="<?= $log_color; ?>">
                                            <?= $pakar_text; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php 
                                    }
                                } else {
                                    echo "<tr><td colspan='7' class='text-muted py-4'>Anda belum pernah mengisi data kuesioner tracer study.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>