<?php
// C:\xampp\htdocs\belajar\admin\aturan.php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// PROSES EDIT DATA KATA KUNCI ATURAN
if (isset($_POST['update_aturan'])) {
    $id_aturan = mysqli_real_escape_string($conn, $_POST['id_aturan']);
    $keyword   = mysqli_real_escape_string($conn, $_POST['keyword']);

    // Ubah inputan menjadi huruf kecil dan bersihkan spasi yang tidak perlu
    $keyword_clean = strtolower(trim($keyword));

    $update = mysqli_query($conn, "UPDATE aturan_pakar SET keyword='$keyword_clean' WHERE id_aturan='$id_aturan'");
    if ($update) {
        echo "<script>alert('Basis pengetahuan aturan prodi berhasil diperbarui!'); window.location='aturan.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui aturan.'); window.location='aturan.php';</script>";
    }
}

// Ambil semua daftar aturan prodi dari DB
$query_rule = mysqli_query($conn, "SELECT * FROM aturan_pakar ORDER BY id_aturan ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basis Pengetahuan | Admin</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
    <style>
        body { font-family: 'Source Sans Pro', sans-serif; background-color: #f4f6f9; }
        .navbar-admin { background-color: #F7EE05 !important; padding: 12px 30px; font-weight:700; }
        .card-custom { border: none; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-admin shadow-sm">
        <span class="text-dark"><i class="fas fa-user-shield mr-2"></i>PANEL KNOWLEDGE BASE ADMIN</span>
        <div class="ml-auto">
            <a href="dashboard.php" class="btn btn-sm btn-dark font-weight-bold px-3 mr-2"><i class="fas fa-chart-line mr-1"></i> Dashboard Utama</a>
            <a class="text-danger font-weight-bold" href="../auth/logout.php"><i class="fas fa-power-off"></i></a>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row">
            <div class="col-12 mb-4">
                <div class="alert alert-info shadow-sm" role="alert">
                    <h5 class="alert-heading font-weight-bold"><i class="fas fa-brain mr-2"></i>Panduan Logika Forward Chaining:</h5>
                    <p class="m-0 font-weight-normal">Pisahkan setiap kata kunci kompetensi kelulusan menggunakan tanda baca <strong>koma ( , )</strong> tanpa spasi tambahan. Mesin inferensi akan mencocokkan kata kunci ini dengan fakta jawaban yang dikirimkan oleh alumni.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <?php while ($row = mysqli_fetch_assoc($query_rule)) { ?>
            <div class="col-md-6 mb-4">
                <div class="card card-custom h-100">
                    <div class="card-header bg-white font-weight-bold text-primary border-bottom-0 pt-3 pb-0">
                        <i class="fas fa-university mr-2"></i>Prodi: <?= htmlspecialchars($row['prodi']); ?>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST">
                            <input type="hidden" name="id_aturan" value="<?= $row['id_aturan']; ?>">
                            <div class="form-group">
                                <label class="text-secondary small font-weight-bold">Daftar Kata Kunci (Keywords):</label>
                                <textarea name="keyword" class="form-control" rows="4" style="font-family: monospace; font-size: 0.9rem;" required><?= htmlspecialchars($row['keyword']); ?></textarea>
                            </div>
                            <button type="submit" name="update_aturan" class="btn btn-sm btn-success font-weight-bold btn-block shadow-sm">
                                <i class="fas fa-save mr-1"></i> Perbarui Aturan Prodi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>