<?php
// C:\xampp\htdocs\belajar\alumni\tracer_study.php
session_start();
include '../config/koneksi.php';

// Proteksi Keamanan: Jika bukan alumni, tendang kembali ke halaman login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'alumni') {
    header("Location: ../auth/login.php");
    exit();
}

// Ambil data identitas dari session login akun
$session_nim  = $_SESSION['username']; // NIM disimpan di field username saat login
$session_nama = $_SESSION['nama_lengkap'];

// PROSES KETIKA TOMBOL KIRIM DIKLIK
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nim             = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama_alumni     = mysqli_real_escape_string($conn, $_POST['nama_alumni']);
    $prodi           = mysqli_real_escape_string($conn, $_POST['prodi']);
    $status_kerja    = mysqli_real_escape_string($conn, $_POST['status_kerja']);
    
    // Logika pengisian otomatis jika alumni memilih belum bekerja
    if ($status_kerja == "Belum Bekerja") {
        $tempat_kerja    = "-";
        $jabatan         = "-";
        $deskripsi_kerja = "Belum memiliki deskripsi pekerjaan harian.";
    } else {
        $tempat_kerja    = mysqli_real_escape_string($conn, $_POST['tempat_kerja']);
        $jabatan         = mysqli_real_escape_string($conn, $_POST['jabatan']);
        $deskripsi_kerja = mysqli_real_escape_string($conn, $_POST['deskripsi_kerja']);
    }
    
    $kesesuaian_bidang = "Belum Dianalisis"; // Default awal sebelum dihitung forward chaining oleh admin
    $hasil_pakar       = "-";
    $tanggal_isi       = date("Y-m-d");

    // Validasi data dasar wajib diisi
    if (empty($prodi) || empty($status_kerja)) {
        echo "<script>alert('Mohon isi Program Studi dan Status Kerja Anda!'); window.location='tracer_study.php';</script>";
        exit();
    }

    // Insert ke tabel tracer_kuesioner database db_tracer_belajar
    $query_insert = "INSERT INTO tracer_kuesioner (nim, nama_alumni, prodi, status_kerja, tempat_kerja, jabatan, deskripsi_kerja, kesesuaian_bidang, hasil_pakar, tanggal_isi) 
                     VALUES ('$nim', '$nama_alumni', '$prodi', '$status_kerja', '$tempat_kerja', '$jabatan', '$deskripsi_kerja', '$kesesuaian_bidang', '$hasil_pakar', '$tanggal_isi')";

    if (mysqli_query($conn, $query_insert)) {
        echo "<script>
                alert('Data fakta kuesioner Anda berhasil dikirim! Silakan menunggu Admin memproses analisis Forward Chaining.');
                window.location='dashboard.php';
              </script>";
        exit();
    } else {
        echo "<script>alert('Gagal mengirim data! Error: " . mysqli_error($conn) . "'); window.location='tracer_study.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Isi Tracer Study | UNINGRAT TUAL</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
    
    <style>
        body {
            font-family: 'Source Sans Pro', sans-serif;
            background-color: #f4f6f9;
        }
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
        .card-form {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .card-header-custom {
            background-color: #ffffff;
            border-bottom: 2px solid #e9ecef;
            padding: 20px;
        }
        .form-section-title {
            font-weight: 700;
            color: #007bff;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
            margin-top: 25px;
            margin-bottom: 15px;
        }
        .btn-kirim {
            background-color: #007bff;
            color: #ffffff;
            font-weight: 700;
            padding: 12px 30px;
            border-radius: 30px;
            border: none;
            box-shadow: 0 4px 10px rgba(0,123,255,0.2);
            transition: all 0.2s;
        }
        .btn-kirim:hover {
            background-color: #0056b3;
            color: #ffffff;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-alumni shadow-sm">
        <div class="container-fluid">
            <a href="dashboard.php" class="navbar-brand-text text-decoration-none"><i class="fas fa-user-graduate mr-2"></i>PANEL ALUMNI UNINGRAT TUAL</a>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link logout-link" href="../auth/logout.php" onclick="return confirm('Keluar dari sistem kuesioner?')"><i class="fas fa-power-off mr-1"></i> Keluar</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card card-form">
                    <div class="card-header card-header-custom">
                        <h4 class="m-0 font-weight-bold text-dark"><i class="fas fa-file-alt mr-2 text-warning"></i>Formulir Pengisian Data Fakta Alumni</h4>
                    </div>
                    
                    <form action="" method="POST">
                        <div class="card-body px-4">
                            
                            <h5 class="form-section-title"><i class="fas fa-id-card mr-2"></i>1. Biodata Lulusan</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-bold text-secondary">NIM / Username</label>
                                    <input type="text" name="nim" class="form-control bg-light" value="<?= htmlspecialchars($session_nim); ?>" readonly required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="font-weight-bold text-secondary">Nama Lengkap Lulusan</label>
                                    <input type="text" name="nama_alumni" class="form-control bg-light" value="<?= htmlspecialchars($session_nama); ?>" readonly required>
                                </div>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label class="font-weight-bold text-secondary">Program Studi <span class="text-danger">*</span></label>
                                <select name="prodi" class="form-control" required>
                                    <option value="">-- Pilih Program Studi Kelulusan --</option>
                                    <option value="Ilmu Komputer">Ilmu Komputer</option>
                                    <option value="PGSD">PGSD</option>
                                    <option value="Ilmu Hukum">Ilmu Hukum</option>
                                    <option value="Manajemen">Manajemen</option>
                                    <option value="Akuntansi">Akuntansi</option>
                                </select>
                            </div>

                            <h5 class="form-section-title"><i class="fas fa-briefcase mr-2"></i>2. Kondisi Masa Kerja</h5>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold text-secondary">Status Kesibukan Saat Ini <span class="text-danger">*</span></label>
                                <select name="status_kerja" class="form-control" id="status_kerja" onchange="togglePanelKerja()" required>
                                    <option value="">-- Pilih Status Kesibukan --</option>
                                    <option value="Bekerja">Bekerja (Instansi Pemerintah / Swasta)</option>
                                    <option value="Wirausaha">Wirausaha (Membuka Usaha Mandiri)</option>
                                    <option value="Lanjut Studi">Lanjut Studi (Kuliah Magister S2 / Profesi)</option>
                                    <option value="Belum Bekerja">Belum Bekerja / Sedang Mencari Kerja</option>
                                </select>
                            </div>

                            <div id="panel_kerja_tambahan">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="font-weight-bold text-secondary">Nama Instansi / Tempat Kerja / Nama Usaha <span class="text-danger">*</span></label>
                                        <input type="text" name="tempat_kerja" id="tempat_kerja" class="form-control" placeholder="Contoh: Kantor Pengadilan Tual, SDN 2 Kota Tual, PT. Sumber Mandiri">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="font-weight-bold text-secondary">Jabatan / Posisi Profesi Anda <span class="text-danger">*</span></label>
                                        <input type="text" name="jabatan" id="jabatan" class="form-control" placeholder="Contoh: Staf IT, Guru Wali Kelas, Konsultan Hukum, Kasir">
                                    </div>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold text-secondary">Detail Deskripsi Tugas Pekerjaan Harian Anda <span class="text-danger">*</span></label>
                                    <textarea name="deskripsi_kerja" id="deskripsi_kerja" class="form-control" rows="4" placeholder="Jelaskan secara singkat tugas pokok harian Anda. Data teks deskripsi ini sangat penting untuk dibaca oleh mesin inferensi sistem pakar Admin..."></textarea>
                                </div>
                            </div>

                        </div>
                        <div class="card-footer bg-white text-right py-3 border-top d-flex justify-content-between align-items-center">
                            <a href="dashboard.php" class="btn btn-light font-weight-bold border"><i class="fas fa-arrow-left mr-1"></i> Batal</a>
                            <button type="submit" class="btn btn-kirim font-weight-bold"><i class="fas fa-paper-plane mr-2"></i> Kirim Data Kuesioner</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    function togglePanelKerja() {
        var status = document.getElementById("status_kerja").value;
        var panel = document.getElementById("panel_kerja_tambahan");
        
        var inputTempat = document.getElementById("tempat_kerja");
        var inputJabatan = document.getElementById("jabatan");
        var inputDeskripsi = document.getElementById("deskripsi_kerja");

        if (status === "Belum Bekerja" || status === "") {
            panel.style.display = "none";
            // Matikan validasi required jika belum bekerja agar form bisa lolos kirim
            inputTempat.required = false;
            inputJabatan.required = false;
            inputDeskripsi.required = false;
        } else {
            panel.style.display = "block";
            // Hidupkan wajib isi jika memilih bekerja/wirausaha/studi
            inputTempat.required = true;
            inputJabatan.required = true;
            inputDeskripsi.required = true;
        }
    }
    // Jalankan fungsi di awal saat halaman dimuat pertama kali
    togglePanelKerja();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>