<?php
// C:\xampp\htdocs\belajar\admin\dashboard.php
session_start();
include '../config/koneksi.php';

// Proteksi Keamanan: Jika bukan admin, tendang kembali ke login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// 1. HITUNG STATISTIK SECARA DINAMIS DARI DATABASE
// Total Alumni Terdata
$q_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM tracer_kuesioner");
$d_total = mysqli_fetch_assoc($q_total)['total'];

// Total Sangat Sesuai
$q_sesuai = mysqli_query($conn, "SELECT COUNT(*) as total FROM tracer_kuesioner WHERE kesesuaian_bidang='Sangat Sesuai'");
$d_sesuai = mysqli_fetch_assoc($q_sesuai)['total'];

// Total Wirausaha / Sesuai Mandiri
$q_mandiri = mysqli_query($conn, "SELECT COUNT(*) as total FROM tracer_kuesioner WHERE kesesuaian_bidang='Sesuai (Mandiri)'");
$d_mandiri = mysqli_fetch_assoc($q_mandiri)['total'];

// Total Menunggu Analisis Pakar
$q_tunggu = mysqli_query($conn, "SELECT COUNT(*) as total FROM tracer_kuesioner WHERE kesesuaian_bidang='Belum Dianalisis'");
$d_tunggu = mysqli_fetch_assoc($q_tunggu)['total'];

// 2. AMBIL SEMUA DATA KUESIONER ALUMNI
$query_alumni = mysqli_query($conn, "SELECT * FROM tracer_kuesioner ORDER BY id_kuesioner DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Tracer Study UNINGRAT TUAL</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
    
    <style>
        body {
            font-family: 'Source Sans Pro', sans-serif;
            background-color: #f4f6f9;
        }
        
        /* Navbar Atas Konsisten Warna Kuning Kampus */
        .navbar-admin {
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

        .content-header {
            padding: 25px 0;
        }
        .page-title {
            font-weight: 700;
            color: #333;
        }

        /* Desain Kotak Statistik Box */
        .stat-box {
            border-radius: 8px;
            padding: 20px;
            color: #fff;
            position: relative;
            overflow: hidden;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .stat-box h3 {
            font-size: 2.2rem;
            font-weight: 700;
            margin: 0 0 5px 0;
        }
        .stat-box p {
            font-size: 1rem;
            margin: 0;
            font-weight: 600;
            opacity: 0.9;
        }
        .stat-box .icon {
            position: absolute;
            right: 15px;
            bottom: 10px;
            font-size: 3.5rem;
            opacity: 0.25;
        }

        .bg-total { background-color: #17a2b8; }
        .bg-sesuai { background-color: #28a745; }
        .bg-mandiri { background-color: #6f42c1; }
        .bg-tunggu { background-color: #ffc107; color: #333 !important; }

        .card-table {
            border: none;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .card-header-custom {
            background-color: #ffffff;
            border-bottom: 2px solid #f4f6f9;
            padding: 15px 20px;
        }
        .table-thead {
            background-color: #f8f9fa;
        }
        .table th {
            font-weight: 600;
            color: #495057;
            border-top: none;
        }
        .table td {
            vertical-align: middle !important;
        }
        
        .btn-hitung {
            background-color: #007bff;
            color: #fff;
            font-weight: 600;
            border-radius: 4px;
            transition: all 0.2s;
        }
        .btn-hitung:hover {
            background-color: #0056b3;
            color: #fff;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-admin shadow-sm">
        <div class="container-fluid">
            <span class="navbar-brand-text"><i class="fas fa-user-shield mr-2"></i>PANEL ADMIN UNINGRAT TUAL</span>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link logout-link" href="../auth/logout.php" onclick="return confirm('Keluar dari sistem admin?')">
                        <i class="fas fa-power-off mr-1"></i> Keluar
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container-fluid px-4">
        
        <div class="content-header">
            <h2 class="page-title"><i class="fas fa-chart-line mr-2 text-dark"></i>Dashboard Analisis Forward Chaining</h2>
            <a href="aturan.php" class="btn btn-dark font-weight-bold my-2 shadow-sm">
                <i class="fas fa-cog mr-1"></i> Atur Kata Kunci Aturan Pakar
            </a>
        </div>

        <div class="row">
            <div class="col-xl-3 col-md-6">
                <div class="stat-box bg-total">
                    <h3><?= $d_total; ?></h3>
                    <p>Total Alumni Terdata</p>
                    <div class="icon"><i class="fas fa-users"></i></div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stat-box bg-sesuai">
                    <h3><?= $d_sesuai; ?></h3>
                    <p>Kerja Sangat Sesuai</p>
                    <div class="icon"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stat-box bg-mandiri">
                    <h3><?= $d_mandiri; ?></h3>
                    <p>Alumni Berwirausaha</p>
                    <div class="icon"><i class="fas fa-store"></i></div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stat-box bg-tunggu">
                    <h3><?= $d_tunggu; ?></h3>
                    <p>Menunggu Analisis</p>
                    <div class="icon"><i class="fas fa-hourglass-half"></i></div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <div class="card card-table">
                    <div class="card-header card-header-custom">
                        <h4 class="m-0 font-weight-bold text-dark" style="font-size: 1.15rem;">
                            <i class="fas fa-table mr-2 text-primary"></i>Ringkasan Jawaban & Hasil Keputusan Pakar
                        </h4>
                    </div>
                    <div class="card-body p-0 table-responsive">
                        <table class="table table-hover table-striped text-center m-0">
                            <thead class="table-thead">
                                <tr>
                                    <th>No</th>
                                    <th>NIM</th>
                                    <th>Nama Alumni</th>
                                    <th>Program Studi</th>
                                    <th>Status Kerja</th>
                                    <th>Kesesuaian Bidang</th>
                                    <th>Hasil Pakar (Logika Aturan)</th>
                                    <th>Tanggal Isi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                if(mysqli_num_rows($query_alumni) > 0) {
                                    while($row = mysqli_fetch_assoc($query_alumni)) { 
                                        // Mewarnai badge kesesuaian bidang
                                        if($row['kesesuaian_bidang'] == 'Belum Dianalisis') {
                                            $badge_status = '<span class="badge badge-warning py-1 px-2">Belum Dianalisis</span>';
                                        } else if($row['kesesuaian_bidang'] == 'Sangat Sesuai') {
                                            $badge_status = '<span class="badge badge-success py-1 px-2"><i class="fas fa-check mr-1"></i>Sangat Sesuai</span>';
                                        } else if($row['kesesuaian_bidang'] == 'Sesuai (Mandiri)') {
                                            $badge_status = '<span class="badge badge-purple py-1 px-2 text-white" style="background-color:#6f42c1;">Sesuai (Mandiri)</span>';
                                        } else {
                                            $badge_status = '<span class="badge badge-danger py-1 px-2">Tidak Sesuai</span>';
                                        }
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td class="font-weight-bold text-secondary"><?= htmlspecialchars($row['nim']); ?></td>
                                    <td class="text-left pl-3"><?= htmlspecialchars($row['nama_alumni']); ?></td>
                                    <td class="text-left"><?= htmlspecialchars($row['prodi']); ?></td>
                                    <td><span class="badge badge-light border"><?= htmlspecialchars($row['status_kerja']); ?></span></td>
                                    <td><?= $badge_status; ?></td>
                                    <td class="text-muted text-left" style="font-size:0.9rem; max-width:250px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                        <?= htmlspecialchars($row['hasil_pakar']); ?>
                                    </td>
                                    <td><?= date('d-m-Y', strtotime($row['tanggal_isi'])); ?></td>
                                    <td>
                                        <a href="proses_pakar.php?id=<?= $row['id_kuesioner']; ?>" class="btn btn-sm btn-hitung px-3 shadow-sm">
                                            <i class="fas fa-brain mr-1"></i> Hitung Pakar
                                        </a>
                                    </td>
                                </tr>
                                <?php 
                                    } 
                                } else {
                                    echo "<tr><td colspan='9' class='text-muted py-4'>Belum ada data kuesioner dari alumni.</td></tr>";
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