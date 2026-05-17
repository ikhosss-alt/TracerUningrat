<?php
// C:\xampp\htdocs\belajar\admin\proses_pakar.php
session_start();
include '../config/koneksi.php';

// Proteksi Keamanan: Hanya Admin yang boleh mengeksekusi mesin ini
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Pastikan ada ID kuesioner yang dikirim lewat URL
if (isset($_GET['id'])) {
    $id_kuesioner = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. Ambil data fakta kuesioner alumni
    $query_alumni = mysqli_query($conn, "SELECT * FROM tracer_kuesioner WHERE id_kuesioner = '$id_kuesioner'");
    
    if (mysqli_num_rows($query_alumni) > 0) {
        $alumni = mysqli_fetch_assoc($query_alumni);
        
        $prodi           = $alumni['prodi'];
        $status_kerja    = $alumni['status_kerja'];
        $jabatan         = $alumni['jabatan'];
        $deskripsi_kerja = $alumni['deskripsi_kerja'];

        // Variabel untuk menampung hasil keputusan akhir
        $kesesuaian_bidang = "Tidak Sesuai"; 
        $hasil_pakar       = "";

        // ==========================================
        // ALGORITMA FORWARD CHAINING (PENALARAN MAJU)
        // ==========================================

        // ATURAN 1: JIKA alumni BELUM BEKERJA atau LANJUT STUDI
        if ($status_kerja == "Belum Bekerja" || $status_kerja == "Lanjut Studi") {
            $kesesuaian_bidang = "Tidak Sesuai";
            $hasil_pakar       = "Sistem menyimpulkan data tidak terikat dengan keselarasan bursa kerja karena status alumni saat ini adalah: " . $status_kerja . ".";
        } 
        
        // ATURAN 2: JIKA alumni BERWIRAUSAHA (Membuka Usaha Mandiri)
        else if ($status_kerja == "Wirausaha") {
            $kesesuaian_bidang = "Sesuai (Mandiri)";
            $hasil_pakar       = "Sistem menyimpulkan alumni menciptakan lapangan kerja secara mandiri (Wirausaha) pada posisi " . $jabatan . ".";
        } 
        
        // ATURAN 3: JIKA alumni BEKERJA -> Lakukan Pencocokan Basis Pengetahuan Aturan Prodi
        else if ($status_kerja == "Bekerja") {
            
            // Ambil keyword aturan pakar berdasarkan prodi alumni dari database
            $query_aturan = mysqli_query($conn, "SELECT keyword FROM aturan_pakar WHERE prodi = '$prodi'");
            
            if (mysqli_num_rows($query_aturan) > 0) {
                $aturan = mysqli_fetch_assoc($query_aturan);
                // Mengubah string keyword (koma) menjadi array tunggal
                $array_keyword = explode(',', strtolower($aturan['keyword']));

                // Gabungkan teks Jabatan dan Deskripsi Kerja untuk dianalisis, lalu ubah ke huruf kecil semua
                $teks_fakta_alumni = strtolower($jabatan . " " . $deskripsi_kerja);

                $status_cocok = false;
                $keyword_ditemukan = [];

                // Lakukan perulangan cek satu per satu kata kunci aturan ke dalam teks alumni
                foreach ($array_keyword as $kw) {
                    $kw = trim($kw); // Bersihkan spasi kosong jika ada
                    if (!empty($kw) && strpos($teks_fakta_alumni, $kw) !== false) {
                        $status_cocok = true;
                        $keyword_ditemukan[] = $kw; // Simpan kata kunci yang cocok untuk laporan log pakar
                    }
                }

                // Jika ada minimal 1 kata kunci yang cocok (True)
                if ($status_cocok) {
                    $kesesuaian_bidang = "Sangat Sesuai";
                    $hasil_pakar       = "Forward Chaining berhasil. Ditemukan kecocokan fakta kata kunci [" . implode(', ', $keyword_ditemukan) . "] antara profil pekerjaan alumni dengan standar kompetensi Program Studi " . $prodi . ".";
                } else {
                    $kesesuaian_bidang = "Tidak Sesuai";
                    $hasil_pakar       = "Forward Chaining selesai. Sistem tidak menemukan satupun kata kunci kompetensi prodi " . $prodi . " pada deskripsi pekerjaan atau jabatan alumni saat ini.";
                }

            } else {
                // Jika aturan prodi tersebut belum di-input admin di DB
                $kesesuaian_bidang = "Belum Dianalisis";
                $hasil_pakar       = "Gagal Analisis: Basis pengetahuan aturan untuk Program Studi " . $prodi . " belum dikonfigurasi di database.";
            }
        }

        // 2. Update hasil analisis pakar ke tabel tracer_kuesioner
        $query_update = "UPDATE tracer_kuesioner SET 
                            kesesuaian_bidang = '$kesesuaian_bidang', 
                            hasil_pakar = '$hasil_pakar' 
                         WHERE id_kuesioner = '$id_kuesioner'";

        if (mysqli_query($conn, $query_update)) {
            echo "<script>
                    alert('Analisis Forward Chaining Berhasil! Status diperbarui menjadi: " . $kesesuaian_bidang . "'); 
                    window.location='dashboard.php';
                  </script>";
            exit();
        } else {
            echo "<script>alert('Gagal memperbarui hasil analisis di database.'); window.location='dashboard.php';</script>";
        }

    } else {
        echo "<script>alert('Data kuesioner alumni tidak ditemukan.'); window.location='dashboard.php';</script>";
    }
} else {
    header("Location: dashboard.php");
}
?>