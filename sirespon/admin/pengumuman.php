<?php
require_once "../config/database.php";

$db = new Database();

// Pemeriksaan login admin
if (
    !isset($_SESSION["user_id"], $_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {
    header("Location: ../auth/login.php");
    exit;
}

// Membuat token CSRF
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$pesan = "";
$error = "";

// Fungsi mengamankan output
function e($nilai)
{
    return htmlspecialchars($nilai ?? "", ENT_QUOTES, "UTF-8");
}

// Proses tambah, edit, dan hapus
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $error = "Permintaan tidak valid.";
    } else {

        $aksi = $_POST["aksi"] ?? "";

        // Tambah atau edit pengumuman
        if ($aksi == "simpan") {

            $id = (int) ($_POST["id"] ?? 0);
            $judul = trim($_POST["judul"] ?? "");
            $isi = trim($_POST["isi"] ?? "");
            $status = $_POST["status"] ?? "";

            if ($judul == "" || $isi == "") {
                $error = "Judul dan isi pengumuman wajib diisi.";
            } elseif (!in_array($status, ["Draft", "Publikasi"])) {
                $error = "Status pengumuman tidak valid.";
            } else {

                $data = [
                    "judul" => $judul,
                    "isi" => $isi,
                    "status" => $status
                ];

                if ($id > 0) {

                    $hasil = $db->save(
                        "pengumuman",
                        $data,
                        [
                            "id" => $id,
                            "admin_id" => $_SESSION["user_id"]
                        ]
                    );

                    if ($hasil) {
                        $pesan = "Pengumuman berhasil diperbarui.";
                    } else {
                        $error = "Pengumuman gagal diperbarui.";
                    }

                } else {

                    $data["admin_id"] = $_SESSION["user_id"];
                    $data["tanggal_publikasi"] = date("Y-m-d H:i:s");

                    $hasil = $db->insert("pengumuman", $data);

                    if ($hasil) {
                        $pesan = "Pengumuman berhasil ditambahkan.";
                    } else {
                        $error = "Pengumuman gagal ditambahkan.";
                    }
                }
            }
        }

        // Hapus pengumuman
        elseif ($aksi == "hapus") {

            $id = (int) ($_POST["id"] ?? 0);

            if ($id > 0) {

                $hasil = $db->del("pengumuman", [
                    "id" => $id,
                    "admin_id" => $_SESSION["user_id"]
                ]);

                if ($hasil) {
                    $pesan = "Pengumuman berhasil dihapus.";
                } else {
                    $error = "Pengumuman gagal dihapus.";
                }

            } else {
                $error = "Data pengumuman tidak valid.";
            }
        }
    }
}

// Ambil data pengumuman
$data_pengumuman = $db->sql(
    "SELECT * FROM pengumuman
     WHERE admin_id = ?
     ORDER BY tanggal_publikasi DESC",
    [$_SESSION["user_id"]]
);

// Ambil data untuk diedit
$edit = null;

if (isset($_GET["edit"])) {

    $id_edit = (int) $_GET["edit"];

    $hasil_edit = $db->sql(
        "SELECT * FROM pengumuman
         WHERE id = ? AND admin_id = ?",
        [$id_edit, $_SESSION["user_id"]]
    );

    if (!empty($hasil_edit)) {
        $edit = $hasil_edit[0];
    }
}

// Statistik pengumuman
$total_pengumuman = count($data_pengumuman);
$total_publikasi = 0;
$total_draft = 0;

foreach ($data_pengumuman as $p) {

    if ($p["status"] == "Publikasi") {
        $total_publikasi++;
    } else {
        $total_draft++;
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

                <h3 class="mb-0">Pengumuman</h3>

                <p class="text-secondary">
                    Kelola informasi untuk calon santri dan santri
                    Pondok Pesantren Sunan Gringsing.
                </p>

            </div>

        </div>

        <div class="app-content">

            <div class="container-fluid">

                <!-- PESAN -->
                <?php if ($pesan != ""): ?>

                    <div class="alert alert-success alert-dismissible fade show">

                        <i class="bi bi-check-circle me-2"></i>
                        <?= e($pesan) ?>

                        <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>

                    </div>

                <?php endif; ?>

                <?php if ($error != ""): ?>

                    <div class="alert alert-danger alert-dismissible fade show">

                        <i class="bi bi-exclamation-circle me-2"></i>
                        <?= e($error) ?>

                        <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>

                    </div>

                <?php endif; ?>

                <!-- STATISTIK PENGUMUMAN -->
                <div class="row mb-3">

                    <div class="col-md-4 mb-3">

                        <div class="small-box admin-stat stat-dark">

                            <div class="inner">
                                <h3><?= $total_pengumuman ?></h3>
                                <p>Total Pengumuman</p>
                            </div>

                            <div class="small-box-icon">
                                <i class="bi bi-megaphone"></i>
                            </div>

                        </div>

                    </div>

                    <div class="col-md-4 mb-3">

                        <div class="small-box admin-stat stat-green">

                            <div class="inner">
                                <h3><?= $total_publikasi ?></h3>
                                <p>Sudah Dipublikasi</p>
                            </div>

                            <div class="small-box-icon">
                                <i class="bi bi-check-circle"></i>
                            </div>

                        </div>

                    </div>

                    <div class="col-md-4 mb-3">

                        <div class="small-box admin-stat stat-light">

                            <div class="inner">
                                <h3><?= $total_draft ?></h3>
                                <p>Masih Draft</p>
                            </div>

                            <div class="small-box-icon">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>

                        </div>

                    </div>

                </div>

                <!-- FORM TAMBAH / EDIT -->
                <div class="card mb-4">

                    <div class="card-header">

                        <h3 class="card-title">
                            <i class="bi bi-megaphone me-1"></i>

                            <?= $edit ? "Edit Pengumuman" : "Tambah Pengumuman" ?>
                        </h3>

                    </div>

                    <div class="card-body">

                        <form method="POST">

                            <input type="hidden"
                                name="csrf_token"
                                value="<?= e($_SESSION["csrf_token"]) ?>">

                            <input type="hidden"
                                name="aksi"
                                value="simpan">

                            <input type="hidden"
                                name="id"
                                value="<?= (int) ($edit["id"] ?? 0) ?>">

                            <div class="mb-3">

                                <label class="form-label">
                                    Judul Pengumuman
                                </label>

                                <input type="text"
                                    name="judul"
                                    class="form-control"
                                    value="<?= e($edit["judul"] ?? "") ?>"
                                    placeholder="Masukkan judul pengumuman"
                                    required>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Isi Pengumuman
                                </label>

                                <textarea name="isi"
                                    class="form-control"
                                    rows="5"
                                    placeholder="Tuliskan isi pengumuman..."
                                    required><?= e($edit["isi"] ?? "") ?></textarea>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Status Pengumuman
                                </label>

                                <select name="status"
                                    class="form-select"
                                    required>

                                    <option value="Draft"
                                        <?= (($edit["status"] ?? "") == "Draft") ? "selected" : "" ?>>
                                        Draft
                                    </option>

                                    <option value="Publikasi"
                                        <?= (($edit["status"] ?? "") == "Publikasi") ? "selected" : "" ?>>
                                        Publikasi
                                    </option>

                                </select>

                            </div>

                            <button type="submit" class="btn btn-success">

                                <i class="bi bi-save me-1"></i>

                                <?= $edit ? "Simpan Perubahan" : "Tambah Pengumuman" ?>

                            </button>

                            <?php if ($edit): ?>

                                <a href="pengumuman.php"
                                    class="btn btn-secondary">

                                    <i class="bi bi-x-circle me-1"></i>
                                    Batal

                                </a>

                            <?php endif; ?>

                        </form>

                    </div>

                </div>

                <!-- DAFTAR PENGUMUMAN -->
                <div class="card">

                    <div class="card-header">

                        <h3 class="card-title">
                            <i class="bi bi-list-ul me-1"></i>
                            Daftar Pengumuman
                        </h3>

                        <div class="card-tools">

                            <span class="badge text-bg-success">
                                <?= $total_pengumuman ?> Pengumuman
                            </span>

                        </div>

                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped table-hover align-middle">

                                <thead>

                                    <tr>
                                        <th>No.</th>
                                        <th>Judul Pengumuman</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th width="180">Aksi</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <?php if (empty($data_pengumuman)): ?>

                                        <tr>

                                            <td colspan="5" class="text-center py-4">

                                                <i class="bi bi-inbox fs-2 text-secondary"></i>

                                                <p class="mb-0 mt-2">
                                                    Belum ada pengumuman.
                                                </p>

                                            </td>

                                        </tr>

                                    <?php else: ?>

                                        <?php $no = 1; ?>

                                        <?php foreach ($data_pengumuman as $p): ?>

                                            <tr>

                                                <td><?= $no++ ?></td>

                                                <td>
                                                    <strong><?= e($p["judul"]) ?></strong>
                                                </td>

                                                <td>
                                                    <?= e(date(
                                                        "d-m-Y H:i",
                                                        strtotime($p["tanggal_publikasi"])
                                                    )) ?>
                                                </td>

                                                <td>

                                                    <?php if ($p["status"] == "Publikasi"): ?>

                                                        <span class="badge text-bg-success">
                                                            Publikasi
                                                        </span>

                                                    <?php else: ?>

                                                        <span class="badge text-bg-secondary">
                                                            Draft
                                                        </span>

                                                    <?php endif; ?>

                                                </td>

                                                <td>

                                                    <div class="d-flex gap-1">

                                                        <a href="pengumuman.php?edit=<?= (int) $p["id"] ?>"
                                                            class="btn btn-warning btn-sm">

                                                            <i class="bi bi-pencil-square"></i>
                                                            Edit

                                                        </a>

                                                        <form method="POST"
                                                            onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">

                                                            <input type="hidden"
                                                                name="csrf_token"
                                                                value="<?= e($_SESSION["csrf_token"]) ?>">

                                                            <input type="hidden"
                                                                name="aksi"
                                                                value="hapus">

                                                            <input type="hidden"
                                                                name="id"
                                                                value="<?= (int) $p["id"] ?>">

                                                            <button type="submit"
                                                                class="btn btn-danger btn-sm">

                                                                <i class="bi bi-trash"></i>
                                                                Hapus

                                                            </button>

                                                        </form>

                                                    </div>

                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </main>
    
<?php
include "../includes/admin_footer.php";
?>