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

// Query dasar data pendaftar
$sql = "
    SELECT
        p.*,
        u.nama_lengkap,
        u.email,
        u.telepon
    FROM pendaftaran p
    JOIN users u ON p.user_id = u.id
";

// Jika admin melakukan pencarian
if ($kata_cari !== "") {

    $sql .= "
        WHERE
            u.nama_lengkap LIKE ?
            OR u.email LIKE ?
            OR p.nim LIKE ?
            OR p.perguruan_tinggi LIKE ?
            OR p.jenis_santri LIKE ?
            OR p.status_pendaftaran LIKE ?
    ";

    $keyword = "%" . $kata_cari . "%";

    $data_pendaftar = $db->sql($sql . "
        ORDER BY p.tanggal_daftar DESC
    ", [
        $keyword,
        $keyword,
        $keyword,
        $keyword,
        $keyword,
        $keyword
    ]);

} else {

    $data_pendaftar = $db->sql($sql . "
        ORDER BY p.tanggal_daftar DESC
    ");
}

// Menghitung jumlah hasil pencarian
$total_pendaftar = count($data_pendaftar);


// Mengamankan output
function e($data)
{
    return htmlspecialchars($data ?? "", ENT_QUOTES, "UTF-8");
}
?>

<?php
include "../includes/admin_header.php";
?>

    <!-- KONTEN UTAMA -->
    <main class="app-main">

        <div class="app-content-header">

            <div class="container-fluid">

                <h3 class="mb-0">Data Pendaftar</h3>

                <p class="text-secondary">
                    Daftar calon santri Pondok Pesantren Sunan Gringsing.
                </p>

            </div>

        </div>

        <div class="app-content">

            <div class="container-fluid">

                <!-- DAFTAR PENDAFTAR -->
                <div class="card">

                    <div class="card-header">

                        <h3 class="card-title">
                            <i class="bi bi-person-lines-fill"></i>
                            Daftar Calon Santri
                        </h3>

                    </div>

                    <div class="card-body">

                    <!-- FORM PENCARIAN -->
                    <form method="GET" action="pendaftar.php" class="mb-3">

                        <div class="row g-2">

                            <div class="col-md-6">

                                <div class="input-group">

                                    <span class="input-group-text bg-light">
                                        <i class="bi bi-search"></i>
                                    </span>

                                    <input type="text"
                                        name="cari"
                                        class="form-control"
                                        placeholder="Cari nama, NIM, email..."
                                        value="<?= e($kata_cari) ?>"
                                        autocomplete="off">

                                    <button type="submit" class="btn btn-success">
                                        Cari
                                    </button>

                                    <?php if ($kata_cari !== ""): ?>

                                        <a href="pendaftar.php" class="btn btn-secondary">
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

                            Menampilkan <?= $total_pendaftar ?> hasil untuk pencarian
                            "<strong><?= e($kata_cari) ?></strong>".

                        <?php else: ?>

                            Menampilkan seluruh data pendaftar.

                        <?php endif; ?>

                    </div>

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped align-middle">

                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Lengkap</th>
                                        <th>NIM</th>
                                        <th>Perguruan Tinggi</th>
                                        <th>Jenis Santri</th>
                                        <th>Tanggal Daftar</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php if (count($data_pendaftar) > 0): ?>

                                        <?php $no = 1; ?>

                                        <?php foreach ($data_pendaftar as $p): ?>

                                            <tr>

                                                <td><?= $no++ ?></td>

                                                <td>
                                                    <?= e($p["nama_lengkap"]) ?>
                                                </td>

                                                <td>
                                                    <?= e($p["nim"]) ?>
                                                </td>

                                                <td>
                                                    <?= e($p["perguruan_tinggi"]) ?>
                                                </td>

                                                <td>
                                                    <?= e(ucfirst($p["jenis_santri"])) ?>
                                                </td>

                                                <td>
                                                    <?= !empty($p["tanggal_daftar"])
                                                        ? date("d-m-Y", strtotime($p["tanggal_daftar"]))
                                                        : "-" ?>
                                                </td>

                                                <td>

                                                    <?php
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
                                                    ?>

                                                    <span class="badge text-bg-<?= $warna ?>">
                                                        <?= e($status) ?>
                                                    </span>

                                                </td>

                                                <td>
                                                    <a href="detail_pendaftar.php?id=<?= (int) $p["id"] ?>"
                                                        class="btn btn-primary btn-sm">

                                                        <i class="bi bi-eye"></i>
                                                        Detail

                                                    </a>
                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    <?php else: ?>

                                    <tr>
                                        <td colspan="8" class="text-center py-4">

                                            <i class="bi bi-inbox fs-2 text-secondary"></i>

                                            <p class="mb-0 mt-2">
                                                <?= $kata_cari !== ""
                                                    ? "Data pendaftar tidak ditemukan."
                                                    : "Belum ada data pendaftar." ?>
                                            </p>

                                            <small class="text-secondary">
                                                <?= $kata_cari !== ""
                                                    ? "Coba gunakan kata kunci pencarian lainnya."
                                                    : "Data akan muncul setelah calon santri melakukan pendaftaran." ?>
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

        </div>

    </main>

<?php
include "../includes/admin_footer.php";
?>