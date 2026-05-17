<?php
// C:\xampp\htdocs\belajar\auth\logout.php
session_start();
session_destroy(); // Menghapus seluruh session login
echo "<script>alert('Anda telah berhasil keluar dari sistem.'); window.location='login.php';</script>";
exit();
?>