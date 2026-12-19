<?php
require_once "../config/database.php";
require_once "../includes/psb.php";

$db = new Database();

$psb_dibuka = psbDibuka($db);

$error = "";
$pesan = "";

// Pesan setelah registrasi berhasil
if (isset($_GET["registrasi"]) && $_GET["registrasi"] == "berhasil") {
    $pesan = "Registrasi berhasil. Silakan login menggunakan akun Anda.";
}

// Proses login
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email == "" || $password == "") {
        $error = "Email dan password wajib diisi.";

    } else {

        // Ambil data pengguna
        $user = $db->get("users", [
            "email" => $email
        ]);

        if ($user && password_verify($password, $user["password"])) {

            // Perbarui session ID
            session_regenerate_id(true);

            // Simpan data session
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["nama_lengkap"] = $user["nama_lengkap"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["role"] = $user["role"];

            // Arahkan berdasarkan role
            if ($user["role"] == "admin") {

                header("Location: ../admin/index.php");
                exit;

            } else {

                // Periksa apakah user sudah mengisi formulir
                $data_pendaftaran = $db->get("pendaftaran", [
                    "user_id" => $user["id"]
                ]);

                // Belum mengisi formulir dan PSB dibuka
                if (!$data_pendaftaran && $psb_dibuka) {

                    header("Location: ../user/pendaftaran.php");
                    exit;

                } else {

                    // Sudah mendaftar atau PSB ditutup
                    header("Location: ../user/index.php");
                    exit;
                }
            }

        } else {
            $error = "Email atau password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | SIRESPON</title>

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/tema.css">

    <style>
        :root {
            --hijau-tua: #0b3825;
            --hijau: #198754;
            --hijau-muda: #eaf7ef;
            --teks: #334155;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #eaf7ef, #f8fcf9);
            color: var(--teks);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px 15px;
        }

        .login-container {
            width: 100%;
            max-width: 430px;
        }

        .login-card {
            background: white;
            border: 1px solid #dcebe2;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(11, 56, 37, 0.10);
        }

        .login-header {
            background: linear-gradient(120deg, #0b3825, #198754);
            color: white;
            text-align: center;
            padding: 30px 20px;
        }

        .login-logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
            background: white;
            border-radius: 50%;
            padding: 7px;
            margin-bottom: 12px;
        }

        .login-header h3 {
            font-weight: 700;
            margin-bottom: 5px;
        }

        .login-header p {
            color: #e2f5e9;
            margin: 0;
            font-size: 14px;
        }

        .login-body {
            padding: 30px;
        }

        .login-description {
            text-align: center;
            color: #64748b;
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: var(--teks);
        }

        .form-control {
            padding: 12px 13px;
            border-radius: 9px;
            border-color: #dce5df;
        }

        .form-control:focus {
            border-color: var(--hijau);
            box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.12);
        }

        .btn-login {
            background: var(--hijau);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 9px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-login:hover {
            background: #11643d;
            color: white;
        }

        .register-link a {
            color: var(--hijau);
            font-weight: 600;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .login-footer {
            text-align: center;
            color: #64748b;
            font-size: 12px;
            margin-top: 18px;
        }

        .btn-kembali {
            display: flex;
            align-items: center;
            width: fit-content;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            margin-bottom: 15px;
            transition: 0.2s;
        }

        .btn-kembali:hover {
            color: #d1fae5;
            transform: translateX(-3px);
        }

        @media (max-width: 575px) {
            .login-body {
                padding: 23px 18px;
            }

            .login-header {
                padding: 25px 15px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="login-card">

        <!-- Header Login -->
        <div class="login-header">

            <a href="../index.php" class="btn-kembali">
                <i class="bi bi-arrow-left me-1"></i>
                Beranda Utama
            </a>

            <img src="../assets/img/logo_ponpes.jpeg"
                alt="Logo Pondok Pesantren Sunan Gringsing"
                class="login-logo">

            <h3>SIRESPON</h3>

            <p>
                Sistem Informasi Registrasi &amp; Penjadwalan Online
            </p>

            <p class="mt-1 fw-semibold">
                Pondok Pesantren Sunan Gringsing
            </p>

        </div>

        <!-- Form Login -->
        <div class="login-body">

            <p class="login-description">
                Silakan login menggunakan akun yang sudah terdaftar.
            </p>

            <?php if ($pesan != ""): ?>

                <div class="alert alert-success">
                    <?= htmlspecialchars($pesan) ?>
                </div>

            <?php endif; ?>

            <?php if ($error != ""): ?>

                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">Email</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Masukkan email"
                        value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"
                        required>

                </div>

                <div class="mb-4">

                    <label class="form-label">Password</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required>

                </div>

                <div class="d-grid">

                    <button type="submit" class="btn btn-login">
                        <i class="bi bi-box-arrow-in-right me-1"></i>
                        Login Sekarang
                    </button>

                </div>

            </form>

            <!-- Informasi Penerimaan Santri Baru -->
            <?php if ($psb_dibuka): ?>

                <p class="text-center mt-4 mb-0 register-link">
                    Belum punya akun?
                    <a href="register.php">Daftar di sini</a>
                </p>

            <?php else: ?>

                <div class="alert alert-warning text-center small mt-4 mb-0">

                    <i class="bi bi-lock-fill me-1"></i>

                    <strong>Pendaftaran Ditutup</strong>

                    <p class="mt-2 mb-0">
                        Mohon maaf, Pondok Pesantren Sunan Gringsing
                        belum membuka penerimaan santri baru.
                    </p>

                </div>

            <?php endif; ?>

        </div>
    </div>

    <div class="login-footer">
        &copy; <?= date("Y") ?> SIRESPON.
        Pondok Pesantren Sunan Gringsing.
    </div>

</div>

</body>
</html>