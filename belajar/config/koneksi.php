<?php
// C:\xampp\htdocs\belajar\config\koneksi.php

$host = "gateway01.ap-southeast-1.prod.alicloud.tidbcloud.com";
$user = "4Y6Lyy17qQx9hkK.root";
$pass = "jTbWjv7R0NQ1zwl9"; 
$db   = "db_tracer_belajar"; 
$port = 4000;

// Menyambungkan ke database cloud Singapura
$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Koneksi Database Cloud Gagal: " . mysqli_connect_error());
}
?>