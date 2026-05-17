<?php
// C:\xampp\htdocs\belajar\auth\register.php
session_start();
include '../config/koneksi.php';

$pesan = "";
$status = "";

if (isset($_POST['register'])) {
    $username   = mysqli_real_escape_string($conn, $_POST['username']); // NIM inputan
    $password   = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];

    if (empty($username) || empty($password)) {
        $pesan = "Semua kolom wajib diisi!";
        $status = "danger";
    } else if ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak cocok!";
        $status = "danger";
    } else {
        // LALUAN VALIDASI 1: Cek apakah NIM terdaftar di database data awal
        $cek_nim = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
        
        if (mysqli_num_rows($cek_nim) == 0) {
            // JIKA NIM TIDAK DITEMUKAN, AKSES DITOLAK
            $pesan = "Akses Ditolak! NIM Anda tidak terdaftar dalam sistem Tracer Study. Silakan hubungi Admin Kampus.";
            $status = "danger";
        } else {
            $data_user = mysqli_fetch_assoc($cek_nim);
            
            // LALUAN VALIDASI 2: Cek apakah akun ini sudah punya password (sudah aktif)
            if (!empty($data_user['password'])) {
                $pesan = "NIM ini sudah terregistrasi sebelumnya. Silakan langsung login.";
                $status = "warning";
            } else {
                // JIKA LOLOS: Update password kosong tadi dengan password buatan alumni
                $password_md5 = md5($password);
                $query_update = "UPDATE users SET password = '$password_md5' WHERE username = '$username'";
                
                if (mysqli_query($conn, $query_update)) {
                    $pesan = "Registrasi Berhasil! Akun dengan nama <strong>" . $data_user['nama_lengkap'] . "</strong> telah aktif. Silakan login.";
                    $status = "success";
                } else {
                    $pesan = "Gagal mengaktifkan akun: " . mysqli_error($conn);
                    $status = "danger";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aktivasi Akun Alumni | Tracer Study</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Source Sans Pro', sans-serif;
            background: #f4f6f9;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .register-box {
            width: 450px;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-top: 5px solid #F7EE05;
        }
        .btn-custom {
            background-color: #F7EE05;
            color: #111;
            font-weight: 700;
        }
        .btn-custom:hover {
            background-color: #111;
            color: #F7EE05;
        }
    </style>
</head>
<body>

<div class="register-box">
    <div class="text-center mb-4">
        <h4 class="font-weight-bold text-dark">Registrasi &amp; Aktivasi</h4>
        <p class="text-muted small">Masukkan NIM Anda untuk membuat password baru</p>
    </div>

    <?php if (!empty($pesan)): ?>
        <div class="alert alert-<?= $status; ?> alert-dismissible fade show" role="alert">
            <?= $pesan; ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label class="font-weight-bold">Nomor Induk Mahasiswa (NIM)</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                </div>
                <input type="text" name="username" class="form-control" placeholder="Contoh: 121023552012022035" required>
            </div>
        </div>

        <div class="form-group">
            <label class="font-weight-bold">Buat Password Pilihan Anda</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                </div>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password rahasia" required>
            </div>
        </div>

        <div class="form-group">
            <label class="font-weight-bold">Ulangi Password</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-check-double"></i></span>
                </div>
                <input type="password" name="konfirmasi_password" class="form-control" placeholder="Konfirmasi password" required>
            </div>
        </div>

        <button type="submit" name="register" class="btn btn-custom btn-block shadow-sm mt-4">
            <i class="fas fa-user-shield mr-2"></i> Validasi &amp; Aktivasi Akun
        </button>
    </form>

    <div class="text-center mt-3">
        <p class="small text-muted">Sudah aktivasi akun? <a href="login.php" class="font-weight-bold text-dark">Login di sini</a></p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>