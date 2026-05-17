<?php
// C:\xampp\htdocs\belajar\auth\proses_login.php
session_start();
include '../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role     = mysqli_real_escape_string($conn, $_POST['role']);

    // Mengubah password inputan menjadi MD5 agar cocok dengan isi DB
    $password_md5 = md5($password);

    // Query cek user berdasarkan username, password, dan role yang dipilih
    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password_md5' AND role='$role'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);

        // Menyimpan data login ke dalam Session
        $_SESSION['id_user']      = $data['id_user'];
        $_SESSION['username']     = $data['username'];
        $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
        $_SESSION['role']         = $data['role'];

        // Pengalihan halaman sesuai hak akses (role)
        if ($role == 'admin') {
            echo "<script>alert('Login Berhasil! Selamat Datang Admin.'); window.location='../admin/dashboard.php';</script>";
        } else if ($role == 'alumni') {
            echo "<script>alert('Login Berhasil! Selamat Datang Lulusan.'); window.location='../alumni/dashboard.php';</script>";
        }
    } else {
        // Jika data tidak ditemukan
        echo "<script>alert('Gagal Masuk! Username, Password, atau Hak Akses Salah.'); window.location='login.php';</script>";
    }
} else {
    header("Location: login.php");
}
?>