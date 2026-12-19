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

// Mengambil data pendaftaran dan akun user
$data = $db->sql("
    SELECT
        p.*,
        u.nama_lengkap,
        u.email,
        u.telepon
    FROM pendaftaran p
    JOIN users u ON p.user_id = u.id
    WHERE p.id = ?
", [$id]);

// Jika data tidak ditemukan
if (!$data) {
    header("Location: pendaftar.php");
    exit;
}

$p = $data[0];

// Fungsi mengamankan output
function e($nilai)
{
    return htmlspecialchars($nilai ?? "", ENT_QUOTES, "UTF-8");
}

// Mengatur warna status
$status = $p["status_pendaftaran"];

if ($status == "Diterima") {
    $warna = "success";
} elseif ($status == "Ditolak") {
    $warna = "danger";
} elseif ($status == "Perlu Perbaikan") {
    $warna = "warning";
} else {
    $warna = "secondary";
}

// Format tanggal
$tanggal_lahir = !empty($p["tanggal_lahir"])
    ? date("d-m-Y", strtotime($p["tanggal_lahir"]))
    : "-";

$tanggal_daftar = !empty($p["tanggal_daftar"])
    ? date("d-m-Y H:i", strtotime($p["tanggal_daftar"]))
    : "-";
?>

<?php
include "../includes/admin_header.php";
?>

    <!-- KONTEN UTAMA -->
    <main class="app-main">

        <div class="app-content-header">

            <div class="container-fluid">

                <h3 class="mb-0">Detail Pendaftar</h3>

                <p class="text-secondary">
                    Informasi lengkap calon santri Pondok Pesantren
                    Sunan Gringsing.
                </p>

            </div>

        </div>

        <div class="app-content">

            <div class="container-fluid">

                <!-- INFORMASI AKUN -->
                <div class="card mb-3">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-person-circle"></i>
                            Informasi Akun
                        </h3>
                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-bordered align-middle mb-0">

                            <tr>
                                <th width="30%">Nama Lengkap</th>
                                <td><?= e($p["nama_lengkap"]) ?></td>
                            </tr>

                            <tr>
                                <th>Email</th>
                                <td><?= e($p["email"]) ?></td>
                            </tr>

                            <tr>
                                <th>Nomor Telepon</th>
                                <td><?= e($p["telepon"]) ?></td>
                            </tr>

                        </table>

                    </div>

                </div>

                <!-- DATA PENDIDIKAN -->
                <div class="card mb-3">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-mortarboard"></i>
                            Data Pendidikan
                        </h3>
                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-bordered align-middle mb-0">

                            <tr>
                                <th width="30%">NIM</th>
                                <td><?= e($p["nim"]) ?></td>
                            </tr>

                            <tr>
                                <th>Perguruan Tinggi</th>
                                <td><?= e($p["perguruan_tinggi"]) ?></td>
                            </tr>

                            <tr>
                                <th>Fakultas</th>
                                <td><?= e($p["fakultas"]) ?></td>
                            </tr>

                            <tr>
                                <th>Program Studi</th>
                                <td><?= e($p["prodi"]) ?></td>
                            </tr>

                            <tr>
                                <th>Semester</th>
                                <td><?= e($p["semester"]) ?></td>
                            </tr>

                        </table>

                    </div>

                </div>

                <!-- DATA PRIBADI -->
                <div class="card mb-3">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-person-vcard"></i>
                            Data Pribadi
                        </h3>
                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-bordered align-middle mb-0">

                            <tr>
                                <th width="30%">Jenis Santri</th>
                                <td><?= e(ucfirst($p["jenis_santri"])) ?></td>
                            </tr>

                            <tr>
                                <th>Jenis Kelamin</th>
                                <td><?= e($p["jenis_kelamin"]) ?></td>
                            </tr>

                            <tr>
                                <th>Tempat Lahir</th>
                                <td><?= e($p["tempat_lahir"]) ?></td>
                            </tr>

                            <tr>
                                <th>Tanggal Lahir</th>
                                <td><?= e($tanggal_lahir) ?></td>
                            </tr>

                            <tr>
                                <th>Jalan / Dusun / RT/RW</th>
                                <td><?= e($p["alamat"]) ?></td>
                            </tr>

                            <tr>
                                <th>Kecamatan</th>
                                <td><?= e($p["kecamatan"]) ?></td>
                            </tr>

                            <tr>
                                <th>Kabupaten / Kota</th>
                                <td><?= e($p["kabupaten_kota"]) ?></td>
                            </tr>

                            <tr>
                                <th>Provinsi</th>
                                <td><?= e($p["provinsi"]) ?></td>
                            </tr>

                            <tr>
                                <th>Kode Pos</th>
                                <td><?= e($p["kode_pos"]) ?></td>
                            </tr>

                        </table>

                    </div>

                </div>

                <!-- DATA ORANG TUA -->
                <div class="card mb-3">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-people"></i>
                            Data Orang Tua
                        </h3>
                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-bordered align-middle mb-0">

                            <tr>
                                <th width="30%">Nama Ayah</th>
                                <td><?= e($p["nama_ayah"]) ?></td>
                            </tr>

                            <tr>
                                <th>Nama Ibu</th>
                                <td><?= e($p["nama_ibu"]) ?></td>
                            </tr>

                            <tr>
                                <th>Nomor WhatsApp Orang Tua</th>
                                <td><?= e($p["no_wa_orang_tua"]) ?></td>
                            </tr>

                        </table>

                    </div>

                </div>

                <!-- STATUS PENDAFTARAN -->
                <div class="card mb-3">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-clipboard-check"></i>
                            Status Pendaftaran
                        </h3>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <strong>Status Pendaftaran:</strong>

                            <span class="badge text-bg-<?= $warna ?>">
                                <?= e($status) ?>
                            </span>
                        </div>

                        <div class="mb-3">
                            <strong>Tanggal Pendaftaran:</strong>
                            <p class="mb-0">
                                <?= e($tanggal_daftar) ?>
                            </p>
                        </div>

                        <div>
                            <strong>Catatan Admin:</strong>

                            <p class="mb-0">
                                <?= nl2br(e($p["catatan_admin"] ?: "-")) ?>
                            </p>
                        </div>

                    </div>

                </div>

                <!-- TOMBOL AKSI -->
                <div class="d-flex flex-wrap gap-2 mb-4">

                    <a href="pendaftar.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i>
                        Kembali
                    </a>

                    <?php if ($status != "Diterima"): ?>

                        <a href="verifikasi_pendaftar.php?id=<?= (int) $p["id"] ?>"
                            class="btn btn-success">

                            <i class="bi bi-check-circle"></i>
                            Verifikasi Pendaftaran

                        </a>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </main>

<?php
include "../includes/admin_footer.php";
?>