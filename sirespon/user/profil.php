<?php
require_once "../config/database.php";

$db = new Database();

// Pastikan user sudah login
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "user") {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$pesan = "";
$error = "";

$pesan_password = "";
$error_password = "";

if (empty($_SESSION["csrf_profil"])) {
    $_SESSION["csrf_profil"] = bin2hex(random_bytes(32));
}

// Ambil data akun
$data_user = $db->get("users", [
    "id" => $user_id
]);

if (!$data_user) {
    die("Data akun tidak ditemukan.");
}

// Proses perubahan profil
if (
    $_SERVER["REQUEST_METHOD"] == "POST" &&
    ($_POST["aksi"] ?? "") == "ubah_profil"
) {

    if (!hash_equals(
        $_SESSION["csrf_profil"],
        $_POST["csrf_token"] ?? ""
    )) {
        die("Permintaan tidak valid.");
    }

    $nama_lengkap = trim($_POST["nama_lengkap"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $telepon = trim($_POST["telepon"] ?? "");

    if ($nama_lengkap == "" || $email == "" || $telepon == "") {

        $error = "Semua kolom wajib diisi.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Format email tidak valid.";

    } else {

        // Periksa email agar tidak digunakan akun lain
        $cek_email = $db->sql(
            "SELECT id FROM users WHERE email = ? AND id != ?",
            [$email, $user_id]
        );

        if (!empty($cek_email)) {

            $error = "Email sudah digunakan oleh akun lain.";

        } else {

            $hasil = $db->save(
                "users",
                [
                    "nama_lengkap" => $nama_lengkap,
                    "email" => $email,
                    "telepon" => $telepon
                ],
                ["id" => $user_id]
            );

            if ($hasil) {

                $_SESSION["nama_lengkap"] = $nama_lengkap;
                $_SESSION["email"] = $email;

                header("Location: profil.php?berhasil=1");
                exit;

            } else {

                $error = "Profil gagal diperbarui.";
            }
        }
    }

    // Pertahankan data yang diketik jika terjadi kesalahan
    if ($error != "") {
        $data_user["nama_lengkap"] = $nama_lengkap;
        $data_user["email"] = $email;
        $data_user["telepon"] = $telepon;
    }
}

// Pesan berhasil
if (isset($_GET["berhasil"])) {
    $pesan = "Profil berhasil diperbarui.";
}

// Proses perubahan password
if (
    $_SERVER["REQUEST_METHOD"] == "POST" &&
    ($_POST["aksi"] ?? "") == "ubah_password"
) {

    $password_lama = $_POST["password_lama"] ?? "";
    $password_baru = $_POST["password_baru"] ?? "";
    $konfirmasi_password = $_POST["konfirmasi_password"] ?? "";

    if (!hash_equals(
        $_SESSION["csrf_profil"],
        $_POST["csrf_token"] ?? ""
    )) {

        $error_password = "Permintaan tidak valid.";

    } elseif (
        $password_lama == "" ||
        $password_baru == "" ||
        $konfirmasi_password == ""
    ) {

        $error_password = "Semua kolom password wajib diisi.";

    } elseif (!password_verify(
        $password_lama,
        $data_user["password"]
    )) {

        $error_password = "Password lama tidak sesuai.";

    } elseif (strlen($password_baru) < 6) {

        $error_password = "Password baru minimal 6 karakter.";

    } elseif ($password_baru === $password_lama) {

        $error_password = "Password baru harus berbeda dari password lama.";

    } elseif ($password_baru !== $konfirmasi_password) {

        $error_password = "Konfirmasi password baru tidak sesuai.";

    } else {

        $hasil = $db->save(
            "users",
            [
                "password" => password_hash(
                    $password_baru,
                    PASSWORD_DEFAULT
                )
            ],
            ["id" => $user_id]
        );

        if ($hasil) {

            $_SESSION["pesan_password"] =
                "Password berhasil diperbarui.";

            header("Location: profil.php");
            exit;

        } else {

            $error_password = "Password gagal diperbarui.";
        }
    }
}

// Pesan berhasil mengubah password
if (isset($_SESSION["pesan_password"])) {

    $pesan_password = $_SESSION["pesan_password"];

    unset($_SESSION["pesan_password"]);
}

// Ambil data pendaftaran
$data_pendaftaran = $db->get("pendaftaran", [
    "user_id" => $user_id
]);

include "../includes/user_header.php";
?>

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold">
            <i class="bi bi-person-circle text-success me-2"></i>
            Profil Saya
        </h4>

        <p class="text-muted mb-0">
            Informasi akun pengguna SIRESPON.
        </p>
    </div>

    <?php if ($pesan): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            <?= htmlspecialchars($pesan) ?>
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            <?= htmlspecialchars($error) ?>
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">

        <div class="col-lg-7">

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-person-vcard text-success me-2"></i>
                        Informasi Akun
                    </h5>
                </div>

                <div class="card-body p-4">

                    <form method="POST">

                        <input type="hidden" name="aksi" value="ubah_profil">

                        <input type="hidden" name="csrf_token"
                            value="<?= htmlspecialchars($_SESSION["csrf_profil"]) ?>">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                name="nama_lengkap"
                                class="form-control"
                                value="<?= htmlspecialchars($data_user["nama_lengkap"]) ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Email
                            </label>

                            <input type="email"
                                name="email"
                                class="form-control"
                                value="<?= htmlspecialchars($data_user["email"]) ?>"
                                required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Nomor Telepon
                            </label>

                            <input type="text"
                                name="telepon"
                                class="form-control"
                                value="<?= htmlspecialchars($data_user["telepon"]) ?>"
                                required>
                        </div>

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save me-1"></i>
                            Simpan Perubahan
                        </button>

                    </form>

                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-shield-lock text-success me-2"></i>
                        Ubah Password
                    </h5>
                </div>

                <div class="card-body p-4">

                    <?php if ($pesan_password): ?>
                        <div class="alert alert-success">
                            <?= htmlspecialchars($pesan_password) ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($error_password): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error_password) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <input type="hidden" name="aksi"
                            value="ubah_password">

                        <input type="hidden" name="csrf_token"
                            value="<?= htmlspecialchars($_SESSION["csrf_profil"]) ?>">

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Password Lama
                            </label>

                            <div class="input-group">

                                <input type="password"
                                    name="password_lama"
                                    id="password_lama"
                                    class="form-control"
                                    autocomplete="current-password"
                                    required>

                                <button type="button"
                                    class="btn btn-outline-secondary"
                                    onclick="togglePassword('password_lama', this)"
                                    aria-label="Tampilkan password">

                                    <i class="bi bi-eye"></i>

                                </button>

                            </div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Password Baru
                            </label>

                            <div class="input-group">

                                <input type="password"
                                    name="password_baru"
                                    id="password_baru"
                                    class="form-control"
                                    autocomplete="new-password"
                                    minlength="6"
                                    required>

                                <button type="button"
                                    class="btn btn-outline-secondary"
                                    onclick="togglePassword('password_baru', this)"
                                    aria-label="Tampilkan password">

                                    <i class="bi bi-eye"></i>

                                </button>

                            </div>

                            <small class="text-muted">
                                Minimal 6 karakter.
                            </small>

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Konfirmasi Password Baru
                            </label>

                            <div class="input-group">

                                <input type="password"
                                    name="konfirmasi_password"
                                    id="konfirmasi_password"
                                    class="form-control"
                                    autocomplete="new-password"
                                    minlength="6"
                                    required>

                                <button type="button"
                                    class="btn btn-outline-secondary"
                                    onclick="togglePassword('konfirmasi_password', this)"
                                    aria-label="Tampilkan password">

                                    <i class="bi bi-eye"></i>

                                </button>

                            </div>

                        </div>

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-key me-1"></i>
                            Ubah Password
                        </button>

                    </form>

                </div>
            </div>

        </div>

        <div class="col-lg-5">

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-clipboard-check text-success me-2"></i>
                        Informasi Pendaftaran
                    </h5>
                </div>

                <div class="card-body p-4">

                    <?php if ($data_pendaftaran): ?>

                        <div class="mb-3">
                            <div class="text-muted small">Jenis Santri</div>
                            <strong>
                                <?= htmlspecialchars(ucfirst($data_pendaftaran["jenis_santri"])) ?>
                            </strong>
                        </div>

                        <div class="mb-3">
                            <div class="text-muted small">Perguruan Tinggi</div>
                            <strong>
                                <?= htmlspecialchars($data_pendaftaran["perguruan_tinggi"]) ?>
                            </strong>
                        </div>

                        <div class="mb-3">
                            <div class="text-muted small">Program Studi</div>
                            <strong>
                                <?= htmlspecialchars($data_pendaftaran["prodi"]) ?>
                            </strong>
                        </div>

                        <div class="mb-4">
                            <div class="text-muted small">Status Pendaftaran</div>
                            <strong>
                                <?= htmlspecialchars($data_pendaftaran["status_pendaftaran"]) ?>
                            </strong>
                        </div>

                        <a href="status_pendaftaran.php"
                            class="btn btn-outline-success btn-sm">
                            <i class="bi bi-eye me-1"></i>
                            Lihat Detail Pendaftaran
                        </a>

                    <?php else: ?>

                        <div class="text-center py-3">
                            <i class="bi bi-clipboard-x text-success"
                                style="font-size: 40px;"></i>

                            <p class="text-muted mt-3">
                                Anda belum mengisi formulir pendaftaran.
                            </p>

                            <a href="pendaftaran.php"
                                class="btn btn-success btn-sm">
                                Isi Formulir Pendaftaran
                            </a>
                        </div>

                    <?php endif; ?>

                </div>
            </div>

        </div>

    </div>

</div>
<script>
    function togglePassword(id, tombol) {

        const input = document.getElementById(id);
        const ikon = tombol.querySelector("i");

        if (input.type === "password") {

            input.type = "text";
            ikon.className = "bi bi-eye-slash";
            tombol.setAttribute("aria-label", "Sembunyikan password");

        } else {

            input.type = "password";
            ikon.className = "bi bi-eye";
            tombol.setAttribute("aria-label", "Tampilkan password");

        }
    }
</script>
<?php include "../includes/user_footer.php"; ?>