<?php
require_once "../config/database.php";

$db = new Database();

// Pemeriksaan login admin
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$pesan = $_SESSION["pesan_profil_admin"] ?? "";
unset($_SESSION["pesan_profil_admin"]);

$error = "";
$error_password = "";

// Token keamanan
if (empty($_SESSION["csrf_profil_admin"])) {
    $_SESSION["csrf_profil_admin"] = bin2hex(random_bytes(32));
}

// Ambil data admin
$data_user = $db->get("users", [
    "id" => $user_id
]);

if (!$data_user) {
    die("Data akun tidak ditemukan.");
}

// Proses formulir
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $aksi = $_POST["aksi"] ?? "";
    $token = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["csrf_profil_admin"], $token)) {

        $error = "Permintaan tidak valid.";

    } elseif ($aksi == "ubah_profil") {

        $nama = trim($_POST["nama_lengkap"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $telepon = trim($_POST["telepon"] ?? "");

        if ($nama == "" || $email == "" || $telepon == "") {

            $error = "Semua kolom wajib diisi.";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $error = "Format email tidak valid.";

        } else {

            $cek_email = $db->sql("
                SELECT id FROM users
                WHERE email = ? AND id != ?
            ", [$email, $user_id]);

            if ($cek_email) {

                $error = "Email sudah digunakan akun lain.";

            } else {

                $db->save("users", [
                    "nama_lengkap" => $nama,
                    "email" => $email,
                    "telepon" => $telepon
                ], [
                    "id" => $user_id
                ]);

                $_SESSION["nama_lengkap"] = $nama;
                $_SESSION["email"] = $email;
                $_SESSION["pesan_profil_admin"] =
                    "Profil berhasil diperbarui.";

                header("Location: profil.php");
                exit;
            }
        }

    } elseif ($aksi == "ubah_password") {

        $password_lama = $_POST["password_lama"] ?? "";
        $password_baru = $_POST["password_baru"] ?? "";
        $konfirmasi = $_POST["konfirmasi_password"] ?? "";

        if ($password_lama == "" ||
            $password_baru == "" ||
            $konfirmasi == "") {

            $error_password = "Semua kolom password wajib diisi.";

        } elseif (!password_verify(
            $password_lama, $data_user["password"]
        )) {

            $error_password = "Password lama tidak sesuai.";

        } elseif (strlen($password_baru) < 6) {

            $error_password = "Password minimal 6 karakter.";

        } elseif ($password_baru === $password_lama) {

            $error_password = "Password baru harus berbeda.";

        } elseif ($password_baru !== $konfirmasi) {

            $error_password = "Konfirmasi password tidak sesuai.";

        } else {

            $db->save("users", [
                "password" => password_hash(
                    $password_baru, PASSWORD_DEFAULT
                )
            ], [
                "id" => $user_id
            ]);

            $_SESSION["pesan_profil_admin"] =
                "Password berhasil diubah.";

            header("Location: profil.php");
            exit;
        }
    }
}

function e($nilai)
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, "UTF-8");
}
?>

<?php
include "../includes/admin_header.php";
?>

<!-- KONTEN UTAMA -->
<main class="app-main">

    <div class="app-content-header">
        <div class="container-fluid">

            <h3 class="mb-0">Profil Admin</h3>

            <p class="text-secondary">
                Kelola informasi akun dan keamanan password.
            </p>

        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <?php if ($pesan != ""): ?>
                <div class="alert alert-success">
                    <?= e($pesan) ?>
                </div>
            <?php endif; ?>

            <div class="row">

                <!-- INFORMASI AKUN -->
                <div class="col-lg-6 mb-3">

                    <div class="card">

                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="bi bi-person-circle me-2"></i>
                                Informasi Akun
                            </h3>
                        </div>

                        <div class="card-body">

                            <?php if ($error != ""): ?>
                                <div class="alert alert-danger">
                                    <?= e($error) ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST">

                                <input type="hidden"
                                       name="aksi"
                                       value="ubah_profil">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= e($_SESSION["csrf_profil_admin"]) ?>">

                                <div class="mb-3">

                                    <label class="form-label">
                                        Nama Lengkap
                                    </label>

                                    <input type="text"
                                           name="nama_lengkap"
                                           class="form-control"
                                           value="<?= e($data_user["nama_lengkap"]) ?>"
                                           required>

                                </div>

                                <div class="mb-3">

                                    <label class="form-label">
                                        Email
                                    </label>

                                    <input type="email"
                                           name="email"
                                           class="form-control"
                                           value="<?= e($data_user["email"]) ?>"
                                           required>

                                </div>

                                <div class="mb-3">

                                    <label class="form-label">
                                        Nomor Telepon
                                    </label>

                                    <input type="tel"
                                           name="telepon"
                                           class="form-control"
                                           value="<?= e($data_user["telepon"]) ?>"
                                           required>

                                </div>

                                <button type="submit"
                                        class="btn btn-success">

                                    <i class="bi bi-save me-1"></i>
                                    Simpan Perubahan

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

                <!-- UBAH PASSWORD -->
                <div class="col-lg-6 mb-3">

                    <div class="card">

                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="bi bi-shield-lock me-2"></i>
                                Ubah Password
                            </h3>
                        </div>

                        <div class="card-body">

                            <?php if ($error_password != ""): ?>
                                <div class="alert alert-danger">
                                    <?= e($error_password) ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST">

                                <input type="hidden"
                                       name="aksi"
                                       value="ubah_password">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= e($_SESSION["csrf_profil_admin"]) ?>">

                                <?php
                                $kolom_password = [
                                    "password_lama" => "Password Lama",
                                    "password_baru" => "Password Baru",
                                    "konfirmasi_password" => "Konfirmasi Password Baru"
                                ];
                                ?>

                                <?php foreach ($kolom_password as $id => $label): ?>

                                    <div class="mb-3">

                                        <label class="form-label"
                                               for="<?= e($id) ?>">
                                            <?= e($label) ?>
                                        </label>

                                        <div class="input-group">

                                            <input type="password"
                                                   name="<?= e($id) ?>"
                                                   id="<?= e($id) ?>"
                                                   class="form-control"
                                                   autocomplete="<?= $id == "password_lama" ? "current-password" : "new-password" ?>"
                                                   required>

                                            <button type="button"
                                                    class="btn btn-outline-secondary"
                                                    aria-label="Tampilkan atau sembunyikan password"
                                                    onclick="togglePassword('<?= e($id) ?>', this)">

                                                <i class="bi bi-eye"></i>

                                            </button>

                                        </div>

                                    </div>

                                <?php endforeach; ?>

                                <button type="submit"
                                        class="btn btn-success">

                                    <i class="bi bi-key me-1"></i>
                                    Ubah Password

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

</main>

<?php
include "../includes/admin_footer.php";
?>