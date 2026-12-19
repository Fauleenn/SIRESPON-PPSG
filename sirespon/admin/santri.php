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

// Mengambil kata kunci pencarian
$kata_cari = trim($_GET["cari"] ?? "");

// Query dasar data santri
$sql = "
    SELECT
        s.*,
        u.nama_lengkap,
        u.email,
        p.nim,
        p.perguruan_tinggi,
        p.jenis_santri
    FROM data_santri s
    JOIN users u ON s.user_id = u.id
    JOIN pendaftaran p ON s.pendaftaran_id = p.id
";

// Jika admin melakukan pencarian
if ($kata_cari !== "") {

    $sql .= "
        WHERE
            u.nama_lengkap LIKE ?
            OR s.nomor_induk_santri LIKE ?
            OR u.email LIKE ?
            OR p.nim LIKE ?
            OR p.perguruan_tinggi LIKE ?
            OR p.jenis_santri LIKE ?
    ";

    $keyword = "%" . $kata_cari . "%";

    $data_santri = $db->sql($sql . "
        ORDER BY s.tanggal_diterima DESC
    ", [
        $keyword,
        $keyword,
        $keyword,
        $keyword,
        $keyword,
        $keyword
    ]);

} else {

    $data_santri = $db->sql($sql . "
        ORDER BY s.tanggal_diterima DESC
    ");
}

// Menghitung seluruh data santri
$total_semua_santri = count($db->sql("
    SELECT id FROM data_santri
"));

// Menghitung jumlah hasil pencarian
$total_santri = count($data_santri);

// Menghitung santri aktif
$total_aktif = count($db->sql("
    SELECT id FROM data_santri
    WHERE status_aktif = ?
", ["Aktif"]));

// Menghitung santri nonaktif
$total_nonaktif = count($db->sql("
    SELECT id FROM data_santri
    WHERE status_aktif = ?
", ["Nonaktif"]));

// Menghitung santri aktif
$total_aktif = 0;

foreach ($data_santri as $s) {
    if ($s["status_aktif"] == "Aktif") {
        $total_aktif++;
    }
}

// Menghitung santri nonaktif
$total_nonaktif = $total_santri - $total_aktif;

// Fungsi mengamankan output
function e($nilai)
{
    return htmlspecialchars($nilai ?? "", ENT_QUOTES, "UTF-8");
}
?>

<?php
include "../includes/admin_header.php";
?>

    <!-- KONTEN UTAMA -->
    <main class="app-main">

        <div class="app-content-header">

            <div class="container-fluid">

                <h3 class="mb-0">Data Santri</h3>

                <p class="text-secondary">
                    Daftar santri Pondok Pesantren Sunan Gringsing.
                </p>

            </div>

        </div>

        <div class="app-content">

            <div class="container-fluid">

                <!-- STATISTIK SANTRI -->
                <div class="row mb-3">

                    <div class="col-md-4 mb-3">

                        <div class="small-box admin-stat stat-dark">

                            <div class="inner">
                                <h3><?= $total_santri ?></h3>
                                <p>Total Santri</p>
                            </div>

                            <div class="small-box-icon">
                                <i class="bi bi-people"></i>
                            </div>

                        </div>

                    </div>

                    <div class="col-md-4 mb-3">

                        <div class="small-box admin-stat stat-green">

                            <div class="inner">
                                <h3><?= $total_aktif ?></h3>
                                <p>Santri Aktif</p>
                            </div>

                            <div class="small-box-icon">
                                <i class="bi bi-person-check"></i>
                            </div>

                        </div>

                    </div>

                    <div class="col-md-4 mb-3">

                        <div class="small-box admin-stat stat-light">

                            <div class="inner">
                                <h3><?= $total_nonaktif ?></h3>
                                <p>Santri Nonaktif</p>
                            </div>

                            <div class="small-box-icon">
                                <i class="bi bi-person-dash"></i>
                            </div>

                        </div>

                    </div>

                </div>

                <!-- TABEL DATA SANTRI -->
                <div class="card">

                    <div class="card-header">

                        <h3 class="card-title">
                            <i class="bi bi-people"></i>
                            Daftar Santri
                        </h3>

                        <div class="card-tools">
                            <span class="badge text-bg-success">
                                <?= $total_semua_santri ?> Santri
                            </span>
                        </div>

                    </div>

                    <div class="card-body">

    <!-- FORM PENCARIAN -->
    <form method="GET" action="santri.php" class="mb-3">

        <div class="row g-2">

            <div class="col-md-6">

                <div class="input-group">

                    <span class="input-group-text bg-light">
                        <i class="bi bi-search"></i>
                    </span>

                    <input type="text"
                        name="cari"
                        class="form-control"
                        placeholder="Cari nama, nomor induk, NIM, email..."
                        value="<?= e($kata_cari) ?>"
                        autocomplete="off">

                    <button type="submit" class="btn btn-success">
                        Cari
                    </button>

                    <?php if ($kata_cari !== ""): ?>

                        <a href="santri.php" class="btn btn-secondary">
                            Reset
                        </a>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </form>

    <!-- INFORMASI HASIL PENCARIAN -->
    <div class="mb-3 text-secondary">

        <?php if ($kata_cari !== ""): ?>

            Menampilkan <?= $total_santri ?> hasil untuk pencarian
            "<strong><?= e($kata_cari) ?></strong>".

        <?php else: ?>

            Menampilkan seluruh data santri.

        <?php endif; ?>

    </div>

    <!-- TABEL DATA SANTRI -->
    <div class="table-responsive">

        <table class="table table-bordered table-striped table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nomor Induk Santri</th>
                                    <th>Nama Lengkap</th>
                                    <th>Email</th>
                                    <th>NIM</th>
                                    <th>Perguruan Tinggi</th>
                                    <th>Jenis Santri</th>
                                    <th>Tanggal Diterima</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if ($total_santri > 0): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($data_santri as $s): ?>

                                        <tr>

                                            <td><?= $no++ ?></td>

                                            <td>
                                                <span class="fw-semibold">
                                                    <?= e($s["nomor_induk_santri"]) ?>
                                                </span>
                                            </td>

                                            <td>
                                                <?= e($s["nama_lengkap"]) ?>
                                            </td>

                                            <td>
                                                <?= e($s["email"]) ?>
                                            </td>

                                            <td>
                                                <?= e($s["nim"]) ?>
                                            </td>

                                            <td>
                                                <?= e($s["perguruan_tinggi"]) ?>
                                            </td>

                                            <td>
                                                <?php if ($s["jenis_santri"] == "mukim"): ?>
                                                    <span class="badge text-bg-success">
                                                        Mukim
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge text-bg-info">
                                                        Kalong
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <?= !empty($s["tanggal_diterima"])
                                                    ? e(date("d-m-Y", strtotime($s["tanggal_diterima"])))
                                                    : "-" ?>
                                            </td>

                                            <td>

                                                <?php if ($s["status_aktif"] == "Aktif"): ?>

                                                    <span class="badge text-bg-success">
                                                        Aktif
                                                    </span>

                                                <?php else: ?>

                                                    <span class="badge text-bg-secondary">
                                                        Nonaktif
                                                    </span>

                                                <?php endif; ?>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="9" class="text-center py-4">

                                            <i class="bi bi-inbox fs-2 text-secondary"></i>

                                            <p class="mb-0 mt-2">
                                                <?= $kata_cari !== ""
                                                    ? "Data santri tidak ditemukan."
                                                    : "Belum ada data santri." ?>
                                            </p>

                                            <small class="text-secondary">
                                                <?= $kata_cari !== ""
                                                    ? "Coba gunakan kata kunci pencarian lainnya."
                                                    : "Data santri akan muncul setelah pendaftaran calon santri diterima." ?>
                                            </small>

                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </main>

<?php
include "../includes/admin_footer.php";
?>