<?php
require_once "../config/database.php";

// Pemeriksaan login Admin
if (
    !isset($_SESSION["user_id"], $_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {
    header("Location: ../auth/login.php");
    exit;
}

$db = new Database();

// Mengambil ID pendaftar
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($id <= 0) {
    header("Location: pendaftar.php");
    exit;
}

// Mengambil data pendaftaran
$data = $db->sql("
    SELECT p.*, u.nama_lengkap
    FROM pendaftaran p
    JOIN users u ON p.user_id = u.id
    WHERE p.id = ?
", [$id]);

if (!$data) {
    header("Location: pendaftar.php");
    exit;
}

$p = $data[0];
$pesan = "";

// Token CSRF
if (empty($_SESSION["csrf_verifikasi"])) {
    $_SESSION["csrf_verifikasi"] = bin2hex(random_bytes(32));
}

// Proses verifikasi
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $status = $_POST["status_pendaftaran"] ?? "";
    $catatan = trim($_POST["catatan_admin"] ?? "");
    $token = $_POST["csrf_token"] ?? "";

    $pilihan_status = [
        "Diterima",
        "Ditolak",
        "Perlu Perbaikan"
    ];

    if (!hash_equals($_SESSION["csrf_verifikasi"], $token)) {

        $pesan = "Permintaan tidak valid. Silakan muat ulang halaman.";

    } elseif (!in_array($status, $pilihan_status, true)) {

        $pesan = "Silakan pilih hasil verifikasi yang valid.";

    } elseif (
        in_array($status, ["Ditolak", "Perlu Perbaikan"], true)
        && $catatan === ""
    ) {

        $pesan = "Catatan wajib diisi jika pendaftaran ditolak atau perlu perbaikan.";

    } else {

        try {

            $db->beginTransaction();

            // Ambil kembali data pendaftaran dan kunci baris selama transaksi
            $data_terbaru = $db->sql("
                SELECT *
                FROM pendaftaran
                WHERE id = ?
                FOR UPDATE
            ", [$id]);

            if (!$data_terbaru) {
                throw new Exception("Data pendaftaran tidak ditemukan.");
            }

            $p_terbaru = $data_terbaru[0];

            // Pendaftaran yang sudah diterima tidak dapat diproses ulang
            if ($p_terbaru["status_pendaftaran"] == "Diterima") {

                throw new Exception(
                    "Pendaftaran ini sudah diterima dan tidak dapat diubah."
                );
            }

            // Jika calon santri diterima
            if ($status == "Diterima") {

                // Periksa apakah data santri sudah tersedia
                $santri = $db->get("data_santri", [
                    "pendaftaran_id" => $id
                ]);

                // Buat data santri jika belum tersedia
                if (!$santri) {

                    $nomor_induk = "PPSG"
                        . date("Y")
                        . str_pad($id, 4, "0", STR_PAD_LEFT);

                    $db->insert("data_santri", [
                        "user_id" => $p_terbaru["user_id"],
                        "pendaftaran_id" => $id,
                        "nomor_induk_santri" => $nomor_induk,
                        "tanggal_diterima" => date("Y-m-d"),
                        "status_aktif" => "Aktif"
                    ]);
                }
            }

            // Simpan hasil verifikasi
            $db->save("pendaftaran", [
                "status_pendaftaran" => $status,
                "catatan_admin" => $catatan
            ], [
                "id" => $id
            ]);

            // Simpan seluruh perubahan
            $db->commit();

            unset($_SESSION["csrf_verifikasi"]);

            header(
                "Location: detail_pendaftar.php?id=" . $id . "&verifikasi=berhasil"
            );
            exit;

        } catch (Throwable $e) {

            $db->rollback();

            if (
                $e instanceof Exception &&
                in_array(
                    $e->getMessage(),
                    [
                        "Data pendaftaran tidak ditemukan.",
                        "Pendaftaran ini sudah diterima dan tidak dapat diubah."
                    ],
                    true
                )
            ) {
                $pesan = $e->getMessage();
            } else {
                $pesan = "Proses verifikasi gagal. Silakan periksa kembali database.";
            }
        }
    }
}

// Fungsi mengamankan output
function e($nilai)
{
    return htmlspecialchars($nilai ?? "", ENT_QUOTES, "UTF-8");
}

// Warna status saat ini
$status_sekarang = $p["status_pendaftaran"];

if ($status_sekarang == "Diterima") {
    $warna_status = "success";
} elseif ($status_sekarang == "Ditolak") {
    $warna_status = "danger";
} elseif ($status_sekarang == "Perlu Perbaikan") {
    $warna_status = "warning";
} else {
    $warna_status = "secondary";
}
?>

<?php
include "../includes/admin_header.php";
?>

    <!-- KONTEN UTAMA -->
    <main class="app-main">

        <div class="app-content-header">

            <div class="container-fluid">

                <h3 class="mb-0">Verifikasi Pendaftar</h3>

                <p class="text-secondary">
                    Tentukan hasil pemeriksaan pendaftaran calon santri.
                </p>

            </div>

        </div>

        <div class="app-content">

            <div class="container-fluid">

                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-clipboard-check"></i>
                            Formulir Verifikasi
                        </h3>
                    </div>

                    <div class="card-body">

                        <?php if ($pesan != ""): ?>

                            <div class="alert alert-danger">
                                <i class="bi bi-exclamation-circle"></i>
                                <?= e($pesan) ?>
                            </div>

                        <?php endif; ?>

                        <!-- INFORMASI PENDAFTAR -->
                        <div class="mb-4">

                            <h5 class="mb-3">Informasi Calon Santri</h5>

                            <div class="mb-3">
                                <label class="form-label">
                                    Nama Calon Santri
                                </label>

                                <input type="text"
                                    class="form-control"
                                    value="<?= e($p["nama_lengkap"]) ?>"
                                    readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">NIM</label>

                                <input type="text"
                                    class="form-control"
                                    value="<?= e($p["nim"]) ?>"
                                    readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Status Saat Ini
                                </label>

                                <div>
                                    <span class="badge text-bg-<?= $warna_status ?>">
                                        <?= e($status_sekarang) ?>
                                    </span>
                                </div>
                            </div>

                        </div>

                        <hr>

                        <?php if ($status_sekarang == "Diterima"): ?>

                            <div class="alert alert-success mb-0">
                                <i class="bi bi-check-circle"></i>
                                Pendaftar ini sudah diterima.
                                Status tidak dapat diubah melalui halaman ini.
                            </div>

                        <?php else: ?>

                            <!-- FORM VERIFIKASI -->
                            <form method="POST">

                                <input type="hidden"
                                    name="csrf_token"
                                    value="<?= e($_SESSION["csrf_verifikasi"]) ?>">

                                <div class="mb-3">

                                    <label class="form-label">
                                        Hasil Verifikasi
                                    </label>

                                    <select name="status_pendaftaran"
                                        class="form-select"
                                        required>

                                        <option value="">
                                            Pilih Hasil Verifikasi
                                        </option>

                                        <option value="Diterima"
                                            <?= (($_POST["status_pendaftaran"] ?? "") == "Diterima") ? "selected" : "" ?>>
                                            Diterima
                                        </option>

                                        <option value="Ditolak"
                                            <?= (($_POST["status_pendaftaran"] ?? "") == "Ditolak") ? "selected" : "" ?>>
                                            Ditolak
                                        </option>

                                        <option value="Perlu Perbaikan"
                                            <?= (($_POST["status_pendaftaran"] ?? "") == "Perlu Perbaikan") ? "selected" : "" ?>>
                                            Perlu Perbaikan
                                        </option>

                                    </select>

                                </div>

                                <div class="mb-3">

                                    <label class="form-label">
                                        Catatan Admin
                                    </label>

                                    <textarea name="catatan_admin"
                                        class="form-control"
                                        rows="4"
                                        placeholder="Tuliskan catatan hasil pemeriksaan..."><?= e($_POST["catatan_admin"] ?? "") ?></textarea>

                                    <small class="text-secondary">
                                        Catatan wajib diisi jika pendaftaran ditolak
                                        atau memerlukan perbaikan.
                                    </small>

                                </div>

                                <button type="submit" class="btn btn-success">

                                    <i class="bi bi-save"></i>
                                    Simpan Verifikasi

                                </button>

                            </form>

                        <?php endif; ?>

                    </div>

                </div>

                <a href="detail_pendaftar.php?id=<?= $id ?>"
                    class="btn btn-secondary mt-2 mb-4">

                    <i class="bi bi-arrow-left"></i>
                    Kembali ke Detail

                </a>

            </div>

        </div>

    </main>

<?php
include "../includes/admin_footer.php";
?>