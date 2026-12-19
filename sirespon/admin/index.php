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

// Membuat objek database
$db = new Database();

// Mengambil jumlah data
$total_pendaftar = count($db->show("pendaftaran"));
$total_santri = count($db->show("data_santri"));

$total_diterima = $db->countWhere("pendaftaran", [
    "status_pendaftaran" => "Diterima"
]);

$total_menunggu = $db->countWhere("pendaftaran", [
    "status_pendaftaran" => "Menunggu Verifikasi"
]);

// Token keamanan pengaturan PSB
if (empty($_SESSION["csrf_psb"])) {
    $_SESSION["csrf_psb"] = bin2hex(random_bytes(32));
}

$pesan_psb = "";
$error_psb = "";

// Ambil status penerimaan santri baru
$data_psb = $db->get("pengaturan", [
    "nama_pengaturan" => "status_psb"
]);

$status_psb = $data_psb["nilai_pengaturan"] ?? "Ditutup";

// Ambil nomor WhatsApp pembayaran SPP
$data_wa_spp = $db->get("pengaturan", [
    "nama_pengaturan" => "nomor_wa_spp"
]);

$nomor_wa_spp = $data_wa_spp["nilai_pengaturan"] ?? "";

// Simpan pengaturan PSB
if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST["simpan_psb"])) {

    $token = $_POST["csrf_token"] ?? "";
    $status_baru = $_POST["status_psb"] ?? "";
    $nomor_baru = trim($_POST["nomor_wa_spp"] ?? "");

    if (!is_string($token) ||
        !hash_equals($_SESSION["csrf_psb"], $token)) {

        $error_psb = "Permintaan tidak valid.";

    } elseif (!in_array($status_baru, ["Dibuka", "Ditutup"], true)) {

        $error_psb = "Status penerimaan tidak valid.";

    } elseif ($nomor_baru != "" &&
        !preg_match('/^62[0-9]{8,13}$/', $nomor_baru)) {

        $error_psb = "Gunakan format nomor WhatsApp 628xxxxxxxxxx.";

    } else {

        try {
            $db->beginTransaction();

            $db->save("pengaturan", [
                "nilai_pengaturan" => $status_baru
            ], [
                "nama_pengaturan" => "status_psb"
            ]);

            $db->save("pengaturan", [
                "nilai_pengaturan" => $nomor_baru
            ], [
                "nama_pengaturan" => "nomor_wa_spp"
            ]);

            $db->commit();

            $status_psb = $status_baru;
            $nomor_wa_spp = $nomor_baru;

            $pesan_psb = "Pengaturan penerimaan santri baru berhasil disimpan.";

        } catch (Exception $e) {

            $db->rollback();

            $error_psb = "Pengaturan gagal disimpan.";
        }
    }
}

// Token keamanan formulir WhatsApp
if (empty($_SESSION["csrf_whatsapp"])) {
    $_SESSION["csrf_whatsapp"] = bin2hex(random_bytes(32));
}

$pesan_whatsapp = "";
$error_whatsapp = "";

// Ambil tautan grup WhatsApp
$data_whatsapp = $db->get("pengaturan", [
    "nama_pengaturan" => "link_grup_whatsapp"
]);

$link_whatsapp = $data_whatsapp["nilai_pengaturan"] ?? "";

// Simpan tautan grup WhatsApp
if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    isset($_POST["simpan_whatsapp"])) {

    $token = $_POST["csrf_token"] ?? "";
    $link_baru = trim($_POST["link_whatsapp"] ?? "");

    if (!hash_equals($_SESSION["csrf_whatsapp"], $token)) {
        $error_whatsapp = "Permintaan tidak valid.";
    } else {
        $url = filter_var($link_baru, FILTER_VALIDATE_URL);
        $host = parse_url($link_baru, PHP_URL_HOST);
        $scheme = parse_url($link_baru, PHP_URL_SCHEME);

        if (
            !$url ||
            $scheme != "https" ||
            $host != "chat.whatsapp.com"
        ) {
            $error_whatsapp = "Masukkan tautan undangan grup WhatsApp yang valid.";
        } else {
            if ($data_whatsapp) {
                $db->save("pengaturan", [
                    "nilai_pengaturan" => $link_baru
                ], [
                    "nama_pengaturan" => "link_grup_whatsapp"
                ]);
            } else {
                $db->insert("pengaturan", [
                    "nama_pengaturan" => "link_grup_whatsapp",
                    "nilai_pengaturan" => $link_baru
                ]);
            }

            $link_whatsapp = $link_baru;
            $pesan_whatsapp = "Tautan grup WhatsApp berhasil disimpan.";
        }
    }
}
?>

<?php
include "../includes/admin_header.php";
?>

    <!-- KONTEN UTAMA -->
    <main class="app-main">

        <div class="app-content-header">

            <div class="container-fluid">

                <h3 class="mb-0">Dashboard Admin</h3>

                <p class="text-secondary">
                    Sistem Informasi Registrasi & Penjadwalan Online Pondok Pesantren
                    Sunan Gringsing
                </p>

            </div>

        </div>

        <div class="app-content">

            <div class="container-fluid">

                <!-- INFORMASI ADMIN -->
                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">
                            Ahlan Wasahlan di SIRESPON
                        </h3>
                    </div>

                    <div class="card-body">

                        <h5>
                            Assalamu'alaikum,
                            <?= htmlspecialchars($_SESSION["nama_lengkap"]) ?>.
                        </h5>

                        <p>
                            Ahlan Wasahlan di halaman Dashboard
                            Admin SIRESPON.
                        </p>

                        <p>
                            Melalui halaman ini, pengurus dapat
                            mengelola pendaftaran santri,
                            data santri, pengumuman, dan
                            jadwal pengajian Pondok Pesantren
                            Sunan Gringsing.
                        </p>

                    </div>

                </div>

                <!-- KARTU INFORMASI -->
                <div class="row">

                    <div class="col-lg-3 col-6">

                        <div class="small-box admin-stat stat-dark">

                            <div class="inner">
                                <h3><?= $total_pendaftar ?></h3>
                                <p>Total Pendaftar</p>
                            </div>

                            <i class="small-box-icon bi bi-person-plus"></i>

                        </div>

                    </div>

                    <div class="col-lg-3 col-6">

                        <div class="small-box admin-stat stat-green">

                            <div class="inner">
                                <h3><?= $total_santri ?></h3>
                                <p>Total Santri</p>
                            </div>

                            <i class="small-box-icon bi bi-people"></i>

                        </div>

                    </div>

                    <div class="col-lg-3 col-6">

                        <div class="small-box admin-stat stat-light">

                            <div class="inner">
                                <h3><?= $total_menunggu ?></h3>
                                <p>Menunggu Verifikasi</p>
                            </div>

                            <i class="small-box-icon bi bi-clock"></i>

                        </div>

                    </div>

                    <div class="col-lg-3 col-6">

                        <div class="small-box admin-stat stat-soft">

                            <div class="inner">
                                <h3><?= $total_diterima ?></h3>
                                <p>Pendaftar Diterima</p>
                            </div>

                            <i class="small-box-icon bi bi-check-circle"></i>

                        </div>

                    </div>

                </div>

                <!-- PENGATURAN PENERIMAAN SANTRI BARU -->
                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-person-plus me-1"></i>
                            Penerimaan Santri Baru
                        </h3>
                    </div>

                    <div class="card-body">

                        <?php if ($pesan_psb != ""): ?>
                            <div class="alert alert-success">
                                <?= htmlspecialchars($pesan_psb) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($error_psb != ""): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($error_psb) ?>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">

                            <span class="fw-semibold">
                                Status Penerimaan:
                            </span>

                            <?php if ($status_psb == "Dibuka"): ?>

                                <span class="badge bg-success">
                                    Pendaftaran Dibuka
                                </span>

                            <?php else: ?>

                                <span class="badge bg-danger">
                                    Pendaftaran Ditutup
                                </span>

                            <?php endif; ?>

                        </div>

                        <form method="POST">

                            <input type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION["csrf_psb"]) ?>">

                            <div class="mb-3">

                                <label class="form-label">
                                    Status Penerimaan Santri Baru
                                </label>

                                <select name="status_psb"
                                    class="form-select" required>

                                    <option value="Dibuka"
                                        <?= $status_psb == "Dibuka" ? "selected" : "" ?>>
                                        Buka Pendaftaran
                                    </option>

                                    <option value="Ditutup"
                                        <?= $status_psb == "Ditutup" ? "selected" : "" ?>>
                                        Tutup Pendaftaran
                                    </option>

                                </select>

                                <small class="text-muted">
                                    Atur kapan calon santri dapat melakukan
                                    registrasi dan pengisian formulir pendaftaran.
                                </small>

                            </div>

                            <hr>

                            <div class="mb-3">

                                <label class="form-label">
                                    Nomor WhatsApp Pembayaran SPP
                                </label>

                                <input type="tel"
                                    name="nomor_wa_spp"
                                    class="form-control"
                                    placeholder="628xxxxxxxxxx"
                                    value="<?= htmlspecialchars($nomor_wa_spp) ?>">

                                <small class="text-muted">
                                    Nomor ini akan ditampilkan kepada calon santri
                                    yang sudah diterima. Gunakan awalan 62 tanpa
                                    tanda +, spasi, atau tanda hubung.
                                </small>

                            </div>

                            <button type="submit"
                                name="simpan_psb"
                                class="btn btn-success">

                                <i class="bi bi-save me-1"></i>
                                Simpan Pengaturan

                            </button>

                        </form>

                    </div>

                </div>

                <!-- PENGATURAN GRUP WHATSAPP -->
                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-whatsapp"></i>
                            Tautan Grup WhatsApp Santri
                        </h3>
                    </div>

                    <div class="card-body">

                        <?php if ($pesan_whatsapp != ""): ?>
                            <div class="alert alert-success">
                                <?= htmlspecialchars($pesan_whatsapp) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($error_whatsapp != ""): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($error_whatsapp) ?>
                            </div>
                        <?php endif; ?>

                        <p class="text-muted">
                            Masukkan tautan undangan grup WhatsApp.
                            Tautan ini akan ditampilkan kepada pendaftar
                            yang sudah diterima.
                        </p>

                        <form method="POST">

                            <input type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION["csrf_whatsapp"]) ?>">

                            <div class="mb-3">
                                <label class="form-label">
                                    Tautan Grup WhatsApp
                                </label>

                                <input type="url"
                                    name="link_whatsapp"
                                    class="form-control"
                                    placeholder="https://chat.whatsapp.com/..."
                                    value="<?= htmlspecialchars($link_whatsapp) ?>"
                                    required>
                            </div>

                            <button type="submit"
                                    name="simpan_whatsapp"
                                    class="btn btn-success">

                                <i class="bi bi-save"></i>
                                Simpan Tautan

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </main>

<?php
include "../includes/admin_footer.php";
?>