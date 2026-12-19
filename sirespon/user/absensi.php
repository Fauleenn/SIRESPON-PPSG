<?php
require_once "../config/database.php";

$db = new Database();

// Pastikan user sudah login
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "user") {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

// Ambil data santri
$data_santri = $db->get("data_santri", [
    "user_id" => $user_id
]);

$riwayat = [];

$rekap = [
    "Hadir" => 0,
    "Izin" => 0,
    "Sakit" => 0,
    "Alfa" => 0
];

// Ambil riwayat absensi pribadi
if ($data_santri) {

    $riwayat = $db->sql("
        SELECT
            a.tanggal_absensi,
            j.nama_kegiatan,
            d.status_kehadiran,
            d.keterangan
        FROM detail_absensi d
        JOIN absensi a ON d.absensi_id = a.id
        JOIN jadwal_kegiatan j ON a.jadwal_id = j.id
        WHERE d.santri_id = ?
        ORDER BY a.tanggal_absensi DESC, j.jam_mulai ASC
    ", [$data_santri["id"]]);

    // Hitung rekap kehadiran
    foreach ($riwayat as $r) {
        $rekap[$r["status_kehadiran"]]++;
    }
}

$warna = [
    "Hadir" => "success",
    "Izin" => "warning",
    "Sakit" => "primary",
    "Alfa" => "danger"
];

$ikon = [
    "Hadir" => "bi-check-circle",
    "Izin" => "bi-file-earmark-text",
    "Sakit" => "bi-heart-pulse",
    "Alfa" => "bi-x-circle"
];

function e($nilai)
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, "UTF-8");
}

include "../includes/user_header.php";
?>

<h3 class="fw-bold mb-1">Absensi Santri</h3>

<p class="text-secondary mb-4">
    Lihat rekap dan riwayat kehadiran pengajian Kamu.
</p>

<?php if (!$data_santri): ?>

    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        Fitur absensi tersedia setelah pendaftaran Kamu diterima.
    </div>

<?php else: ?>

    <!-- REKAP KEHADIRAN -->
    <div class="row mb-3">

        <?php foreach ($rekap as $status => $jumlah): ?>

            <div class="col-6 col-lg-3 mb-3">

                <div class="card shadow-sm h-100">

                    <div class="card-body text-center">

                        <i class="bi <?= $ikon[$status] ?>
                                  text-<?= $warna[$status] ?> fs-2">
                        </i>

                        <h2 class="fw-bold mt-2
                                   text-<?= $warna[$status] ?>">

                            <?= $jumlah ?>

                        </h2>

                        <span class="text-secondary">
                            <?= $status ?>
                        </span>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <!-- RIWAYAT ABSENSI -->
    <div class="card shadow-sm">

        <div class="card-header">

            <h5 class="mb-0 fw-bold">
                <i class="bi bi-clipboard-check me-2"></i>
                Riwayat Absensi
            </h5>

        </div>

        <div class="card-body">

            <?php if (!$riwayat): ?>

                <div class="text-center py-4">

                    <i class="bi bi-clipboard-x
                              fs-1 text-secondary"></i>

                    <p class="text-muted mt-2 mb-0">
                        Belum ada riwayat absensi.
                    </p>

                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-bordered align-middle">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Jadwal Pengajian</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($riwayat as $i => $r): ?>

                                <tr>

                                    <td><?= $i + 1 ?></td>

                                    <td class="text-nowrap">
                                        <?= date("d-m-Y", strtotime($r["tanggal_absensi"])) ?>
                                    </td>

                                    <td>
                                        <?= e($r["nama_kegiatan"]) ?>
                                    </td>

                                    <td>
                                        <span class="badge rounded-pill
                                            bg-<?= $warna[$r["status_kehadiran"]] ?>
                                            <?= $r["status_kehadiran"] === "Izin" ? "text-dark" : "" ?>">

                                            <?= e($r["status_kehadiran"]) ?>

                                        </span>
                                    </td>

                                    <td>
                                        <?= e($r["keterangan"] ?: "-") ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </div>
<?php endif; ?>

<?php include "../includes/user_footer.php"; ?>