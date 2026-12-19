<?php
require_once "../config/database.php";

$db = new Database();

// Pastikan user sudah login
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "user") {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

// Ambil jenis santri
$data_pendaftaran = $db->get("pendaftaran", [
    "user_id" => $user_id
]);

$jenis_santri = strtolower($data_pendaftaran["jenis_santri"] ?? "");

// Tentukan jadwal yang ditampilkan
if ($jenis_santri == "mukim") {
    $sasaran = ["Semua", "Mukim"];
} elseif ($jenis_santri == "kalong") {
    $sasaran = ["Semua", "Kalong"];
} else {
    $sasaran = ["Semua"];
}

// Ambil jadwal aktif
$sql = "SELECT * FROM jadwal_kegiatan
        WHERE status = ?
        AND sasaran IN (" . implode(",", array_fill(0, count($sasaran), "?")) . ")
        ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu',
        'Kamis', 'Jumat', 'Sabtu', 'Minggu'), jam_mulai ASC";

$params = array_merge(["Aktif"], $sasaran);

$data_jadwal = $db->sql($sql, $params);

// Kelompokkan jadwal berdasarkan hari
$jadwal_per_hari = [];

foreach ($data_jadwal as $j) {
    $jadwal_per_hari[$j["hari"]][] = $j;
}

include "../includes/user_header.php";
?>

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold">
            <i class="bi bi-calendar-week text-success me-2"></i>
            Jadwal Kegiatan
        </h4>

        <p class="text-muted mb-2">
            Jadwal kegiatan Pondok Pesantren Sunan Gringsing.
        </p>

        <?php if ($jenis_santri != ""): ?>
            <span class="badge bg-success">
                <i class="bi bi-person-check me-1"></i>
                Jenis Santri:
                <?= htmlspecialchars(ucfirst($jenis_santri)) ?>
            </span>
        <?php endif; ?>
    </div>

    <?php if (empty($data_jadwal)): ?>

        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">

                <i class="bi bi-calendar-x text-success"
                   style="font-size: 45px;"></i>

                <h5 class="fw-bold mt-3">
                    Belum Ada Jadwal
                </h5>

                <p class="text-muted mb-0">
                    Saat ini belum ada jadwal kegiatan yang tersedia.
                </p>

            </div>
        </div>

    <?php else: ?>

        <?php foreach ($jadwal_per_hari as $hari => $daftar): ?>

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header text-white py-3"
                     style="background-color: #0b3825;">

                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-calendar-day me-2"></i>
                        <?= htmlspecialchars($hari) ?>
                    </h5>

                </div>

                <div class="card-body p-3 p-md-4">

                    <?php foreach ($daftar as $j): ?>

                        <div class="border rounded p-3 mb-3">

                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">

                                <h5 class="fw-bold mb-1">
                                    <?= htmlspecialchars($j["nama_kegiatan"]) ?>
                                </h5>

                                <span class="badge bg-success">
                                    <?= htmlspecialchars($j["sasaran"]) ?>
                                </span>

                            </div>

                            <p class="text-muted mb-3">
                                <i class="bi bi-person me-1"></i>
                                Pengajar:
                                <?= htmlspecialchars($j["nama_pengajar"]) ?>
                            </p>

                            <div class="mb-2">
                                <i class="bi bi-clock text-success me-2"></i>
                                <strong>Waktu:</strong>
                                <?= date("H:i", strtotime($j["jam_mulai"])) ?>
                                -
                                <?= date("H:i", strtotime($j["jam_selesai"])) ?>
                            </div>

                            <div class="mb-2">
                                <i class="bi bi-geo-alt text-success me-2"></i>
                                <strong>Lokasi:</strong>
                                <?= htmlspecialchars($j["lokasi"]) ?>
                            </div>

                            <?php if (!empty($j["deskripsi"])): ?>

                                <div class="mt-3">
                                    <i class="bi bi-info-circle text-success me-2"></i>
                                    <strong>Keterangan:</strong>

                                    <p class="mb-0 mt-1" style="white-space: pre-line;">
                                        <?= htmlspecialchars($j["deskripsi"]) ?>
                                    </p>
                                </div>

                            <?php endif; ?>

                        </div>

                    <?php endforeach; ?>

                </div>
            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

<?php include "../includes/user_footer.php"; ?>