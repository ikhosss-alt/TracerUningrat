<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Tracer Study UNINGRAT TUAL</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
    
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Source Sans Pro', sans-serif;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 15px;
        }

        .login-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            background-color: #ffffff;
            overflow: hidden;
        }

        .login-header {
            background: linear-gradient(135deg, #F7EE05, #E5DC04);
            padding: 25px 20px;
            text-align: center;
            border-bottom: 2px solid #dcd303;
        }
        .login-header img {
            height: 60px;
            margin-bottom: 10px;
            filter: drop-shadow(0px 2px 4px rgba(0,0,0,0.1));
        }
        .login-header h4 {
            font-weight: 700;
            color: #111111;
            margin: 0;
            font-size: 1.35rem;
        }
        .login-header p {
            color: #333333;
            margin: 3px 0 0 0;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .login-body {
            padding: 30px 25px;
        }

        .form-group label {
            font-weight: 700;
            color: #495057;
            font-size: 0.9rem;
        }
        .input-group-text {
            background-color: #f8f9fa;
            border-right: none;
            color: #6c757d;
        }
        .form-control-custom {
            border-left: none;
            height: 45px;
        }
        .form-control-custom:focus {
            box-shadow: none;
            border-color: #ced4da;
        }

        /* TOGGLE EYE EYE MATA PASSWORD */
        .btn-toggle-password {
            background-color: #ffffff;
            border: 1px solid #ced4da;
            border-left: none;
            color: #6c757d;
            cursor: pointer;
            transition: color 0.2s;
        }
        .btn-toggle-password:hover {
            color: #111111;
        }

        /* DESAIN CUSTOM RADIO BOX UNTUK HAK AKSES */
        .role-selection-wrapper {
            display: flex;
            gap: 15px;
        }
        .role-option {
            flex: 1;
            position: relative;
        }
        .role-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            visibility: hidden;
        }
        .role-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 12px;
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.25s ease;
            text-align: center;
        }
        .role-box i {
            font-size: 1.5rem;
            color: #6c757d;
            margin-bottom: 5px;
        }
        .role-box span {
            font-size: 0.85rem;
            font-weight: 700;
            color: #495057;
        }
        /* Efek Aktif / Terpilih */
        .role-option input[type="radio"]:checked + .role-box {
            background-color: rgba(247, 238, 5, 0.1);
            border-color: #E5DC04;
        }
        .role-option input[type="radio"]:checked + .role-box i {
            color: #b5ad02;
        }
        .role-option input[type="radio"]:checked + .role-box span {
            color: #111111;
        }

        /* TOMBOL LOGIN */
        .btn-login {
            background-color: #F7EE05;
            color: #111111;
            font-weight: 700;
            font-size: 1.05rem;
            height: 45px;
            border-radius: 25px;
            border: 2px solid #dcd303;
            box-shadow: 0 4px 12px rgba(247, 238, 5, 0.2);
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background-color: #111111;
            color: #F7EE05;
            border-color: #111111;
            transform: translateY(-2px);
        }

        /* AREA LINK REGISTRASI & LUPA PASSWORD */
        .auth-footer-links {
            font-size: 0.85rem;
            font-weight: 600;
        }
        .auth-footer-links a {
            color: #007bff;
            text-decoration: none;
        }
        .auth-footer-links a:hover {
            text-decoration: underline;
        }
        .back-to-home {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #6c757d;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="card login-card">
        <div class="login-header">
            <img src="../assets/img/logo_uningrat.png" alt="Logo UNINGRAT" onerror="this.src='https://via.placeholder.com/60?text=LOGO'">
            <h4>Tracer Study</h4>
            <p>Universitas Doktor Husni Ingratubun Tual</p>
        </div>

        <div class="login-body">
            <form action="proses_login.php" method="POST">
                
                <div class="form-group mb-3">
                    <label>Pilih Hak Akses</label>
                    <div class="role-selection-wrapper">
                        <label class="role-option">
                            <input type="radio" name="role" value="alumni" required checked>
                            <div class="role-box">
                                <i class="fas fa-user-graduate"></i>
                                <span>Alumni</span>
                            </div>
                        </label>
                        <label class="role-option">
                            <input type="radio" name="role" value="admin" required>
                            <div class="role-box">
                                <i class="fas fa-user-shield"></i>
                                <span>Admin Pusat</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label for="username">Username / NIM</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                        </div>
                        <input type="text" name="username" id="username" class="form-control form-control-custom" placeholder="Masukkan Username atau NIM" required autocomplete="off">
                    </div>
                </div>

                <div class="form-group mb-2">
                    <div class="d-flex justify-content-between">
                        <label for="password">Password</label>
                        <span class="auth-footer-links"><a href="lupa_password.php">Lupa Sandi?</a></span>
                    </div>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        </div>
                        <input type="password" name="password" id="password" class="form-control form-control-custom" placeholder="Masukkan Password Anda" required>
                        <div class="input-group-append">
                            <button class="btn btn-toggle-password" type="button" id="btnToggle" onclick="togglePasswordVisibility()">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-login btn-block shadow-sm mt-4">
                    <i class="fas fa-sign-in-alt mr-2"></i> Masuk ke Sistem
                </button>
            </form>

            <hr class="my-3">

            <div class="text-center auth-footer-links text-muted">
                Alumni baru belum punya akun? <a href="registrasi.php" class="font-weight-bold">Registrasi Sini</a>
            </div>

            <a href="../index.php" class="back-to-home">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Beranda Utama
            </a>
        </div>
    </div>
</div>

<script>
function togglePasswordVisibility() {
    var passwordField = document.getElementById("password");
    var eyeIcon = document.getElementById("eyeIcon");
    
    if (passwordField.type === "password") {
        passwordField.type = "text";
        eyeIcon.classList.remove("fa-eye");
        eyeIcon.classList.add("fa-eye-slash");
    } else {
        passwordField.type = "password";
        eyeIcon.classList.remove("fa-eye-slash");
        eyeIcon.classList.add("fa-eye");
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>