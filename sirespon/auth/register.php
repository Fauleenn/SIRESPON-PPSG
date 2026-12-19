<?php
require_once "../config/database.php";
require_once "../includes/psb.php";

$db = new Database();

$psb_dibuka = psbDibuka($db);

$pesan = "";
$jenis_pesan = "";

// Proses registrasi
if ($_SERVER["REQUEST_METHOD"] == "POST" && $psb_dibuka) {

    $nama = trim($_POST["nama_lengkap"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $telepon = trim($_POST["telepon"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi_password"] ?? "";

    // Validasi input
    if (
        $nama == "" ||
        $email == "" ||
        $telepon == "" ||
        $password == "" ||
        $konfirmasi == ""
    ) {
        $pesan = "Semua kolom wajib diisi.";
        $jenis_pesan = "danger";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Format email tidak valid.";
        $jenis_pesan = "danger";

    } elseif (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter.";
        $jenis_pesan = "danger";

    } elseif ($password != $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
        $jenis_pesan = "danger";

    } else {

        // Periksa apakah email sudah digunakan
        $cek_email = $db->get("users", ["email" => $email]);

        if ($cek_email) {
            $pesan = "Email sudah terdaftar.";
            $jenis_pesan = "danger";

        } else {

            // Enkripsi password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Simpan akun baru
            $simpan = $db->insert("users", [
                "nama_lengkap" => $nama,
                "email" => $email,
                "password" => $password_hash,
                "telepon" => $telepon,
                "role" => "user"
            ]);

            if ($simpan) {
                header("Location: login.php?registrasi=berhasil");
                exit;
            } else {
                $pesan = "Registrasi gagal. Silakan coba lagi.";
                $jenis_pesan = "danger";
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

    <title>Registrasi | SIRESPON</title>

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
            padding: 30px 15px;
        }

        .register-container {
            width: 100%;
            max-width: 470px;
        }

        .register-card {
            background: white;
            border: 1px solid #dcebe2;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(11, 56, 37, 0.10);
        }

        .register-header {
            background: linear-gradient(120deg, #0b3825, #198754);
            color: white;
            text-align: center;
            padding: 28px 20px;
        }

        .register-logo {
            width: 75px;
            height: 75px;
            object-fit: contain;
            background: white;
            border-radius: 50%;
            padding: 7px;
            margin-bottom: 12px;
        }

        .register-header h3 {
            font-weight: 700;
            margin-bottom: 5px;
        }

        .register-header p {
            color: #e2f5e9;
            margin: 0;
            font-size: 14px;
        }

        .register-body {
            padding: 28px;
        }

        .register-description {
            text-align: center;
            margin-bottom: 22px;
            color: #64748b;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: var(--teks);
        }

        .form-control {
            padding: 11px 13px;
            border-radius: 9px;
            border-color: #dce5df;
        }

        .form-control:focus {
            border-color: var(--hijau);
            box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.12);
        }

        .btn-register {
            background: var(--hijau);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 9px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-register:hover {
            background: #11643d;
            color: white;
        }

        .login-link a {
            color: var(--hijau);
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .register-footer {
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
            .register-body {
                padding: 22px 18px;
            }

            .register-header {
                padding: 24px 15px;
            }
        }
    </style>
</head>

<body>

<div class="register-container">

    <div class="register-card">

        <!-- Header Registrasi -->
        <div class="register-header">

            <a href="../index.php" class="btn-kembali">
                <i class="bi bi-arrow-left me-1"></i>
                Beranda Utama
            </a>

            <img src="../assets/img/logo_ponpes.jpeg"
                alt="Logo Pondok Pesantren Sunan Gringsing"
                class="register-logo">

            <h3>SIRESPON</h3>

            <p>
                Sistem Informasi Registrasi &amp; Penjadwalan Online
            </p>

            <p class="mt-1 fw-semibold">
                Pondok Pesantren Sunan Gringsing
            </p>

        </div>

        <!-- Form Registrasi -->
        <div class="register-body">

            <?php if (!$psb_dibuka): ?>

                <!-- Pemberitahuan PSB Ditutup -->
                <div class="text-center py-3">

                    <i class="bi bi-lock-fill text-warning"
                        style="font-size: 55px;"></i>

                    <h4 class="fw-bold mt-3">
                        Pendaftaran Ditutup
                    </h4>

                    <p class="text-muted">
                        Mohon maaf, Pondok Pesantren Sunan Gringsing
                        belum membuka penerimaan santri baru.
                    </p>

                    <p class="text-muted">
                        Silakan menunggu informasi pembukaan
                        pendaftaran selanjutnya.
                    </p>

                    <a href="../index.php" class="btn btn-success">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali ke Beranda
                    </a>

                </div>

            <?php else: ?>

                <p class="register-description">
                    Silakan buat akun terlebih dahulu untuk
                    melakukan pendaftaran santri.
                </p>

                <?php if ($pesan != ""): ?>

                    <div class="alert alert-<?= htmlspecialchars($jenis_pesan) ?>">
                        <?= htmlspecialchars($pesan) ?>
                    </div>

                <?php endif; ?>

                <form method="POST">

                    <div class="mb-3">

                        <label class="form-label">
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            name="nama_lengkap"
                            class="form-control"
                            placeholder="Masukkan nama lengkap"
                            value="<?= htmlspecialchars($_POST["nama_lengkap"] ?? "") ?>"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Masukkan email"
                            value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Nomor Telepon
                        </label>

                        <input
                            type="text"
                            name="telepon"
                            class="form-control"
                            placeholder="Masukkan nomor telepon"
                            value="<?= htmlspecialchars($_POST["telepon"] ?? "") ?>"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Minimal 6 karakter"
                            required>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Konfirmasi Password
                        </label>

                        <input
                            type="password"
                            name="konfirmasi_password"
                            class="form-control"
                            placeholder="Ulangi password"
                            required>

                    </div>

                    <div class="d-grid">

                        <button type="submit" class="btn btn-register">

                            <i class="bi bi-person-plus-fill me-1"></i>
                            Daftar Sekarang

                        </button>

                    </div>

                </form>

            <?php endif; ?>

            <p class="text-center mt-4 mb-0 login-link">
                Sudah punya akun?
                <a href="login.php">Login di sini</a>
            </p>

        </div>

    </div>

    <div class="register-footer">
        &copy; <?= date("Y") ?> SIRESPON.
        Pondok Pesantren Sunan Gringsing.
    </div>

</div>

</body>
</html>