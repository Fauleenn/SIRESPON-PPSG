<?php
require_once "../config/database.php";

$db = new Database();

// Pastikan user sudah login
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "user") {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil pengumuman yang sudah dipublikasikan
$data_pengumuman = $db->sql(
    "SELECT p.*, u.nama_lengkap AS nama_admin
     FROM pengumuman p
     JOIN users u ON p.admin_id = u.id
     WHERE p.status = ?
     ORDER BY p.tanggal_publikasi DESC",
    ["Publikasi"]
);

include "../includes/user_header.php";
?>

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold">
            <i class="bi bi-megaphone-fill text-success me-2"></i>
            Pengumuman
        </h4>

        <p class="text-muted mb-0">
            Informasi resmi Pondok Pesantren Sunan Gringsing.
        </p>
    </div>

    <?php if (empty($data_pengumuman)): ?>

        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5">

                <i class="bi bi-bell-slash text-success"
                   style="font-size: 45px;"></i>

                <h5 class="fw-bold mt-3">
                    Belum Ada Pengumuman
                </h5>

                <p class="text-muted mb-0">
                    Saat ini belum ada pengumuman yang dipublikasikan.
                </p>

            </div>
        </div>

    <?php else: ?>

        <?php foreach ($data_pengumuman as $p): ?>

            <div class="card shadow-sm border-0 mb-3">

                <div class="card-body p-4">

                    <h5 class="fw-bold text-success mb-3">
                        <?= htmlspecialchars($p["judul"]) ?>
                    </h5>

                    <div class="d-flex flex-wrap gap-3 text-muted small mb-3">

                        <span>
                            <i class="bi bi-calendar-event me-1"></i>
                            <?= date("d-m-Y H:i", strtotime($p["tanggal_publikasi"])) ?>
                        </span>

                        <span>
                            <i class="bi bi-person me-1"></i>
                            <?= htmlspecialchars($p["nama_admin"]) ?>
                        </span>

                    </div>

                    <hr class="text-success opacity-25">

                    <div style="white-space: pre-line; line-height: 1.7;">
                        <?= htmlspecialchars($p["isi"]) ?>
                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

<?php include "../includes/user_footer.php"; ?>