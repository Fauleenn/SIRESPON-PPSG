<?php
require_once "../config/database.php";
require_once "../includes/psb.php";

$db = new Database();

// Pastikan user sudah login
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "user") {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

// Ambil status penerimaan santri baru
$psb_dibuka = psbDibuka($db);

// Ambil data pendaftaran
$data_pendaftaran = $db->get("pendaftaran", [
    "user_id" => $user_id
]);

// Ambil data santri
$data_santri = $db->get("data_santri", [
    "user_id" => $user_id
]);

$status = $data_pendaftaran["status_pendaftaran"] ?? "Belum Mendaftar";

// Tampilkan header dan navigasi
include "../includes/user_header.php";
?>

<div class="mb-4">

    <h3>
        Ahlan Wasahlan,
        <?= htmlspecialchars($_SESSION["nama_lengkap"]) ?>
    </h3>

    <p class="text-muted">
        Sistem Informasi Registrasi &amp; Penjadwalan Online
        Pondok Pesantren Sunan Gringsing.
    </p>

</div>

<div class="card shadow-sm border-0 mb-4">

    <div class="card-body p-4">

        <h5 class="mb-3">Status Pendaftaran</h5>

        <?php if ($status == "Belum Mendaftar"): ?>

            <span class="badge bg-secondary">
                Belum Mendaftar
            </span>

            <?php if ($psb_dibuka): ?>

                <div class="alert alert-success mt-3">

                    <i class="bi bi-check-circle-fill me-1"></i>

                    Penerimaan santri baru sedang dibuka.

                </div>

                <p class="mt-2">
                    Silakan lengkapi formulir pendaftaran terlebih dahulu.
                </p>

                <a href="pendaftaran.php" class="btn btn-primary">
                    Isi Formulir Pendaftaran
                </a>

            <?php else: ?>

                <div class="alert alert-warning mt-3 mb-0">

                    <h6 class="fw-bold">

                        <i class="bi bi-lock-fill me-1"></i>

                        Pendaftaran Ditutup

                    </h6>

                    <p class="mb-2">
                        Mohon maaf, Pondok Pesantren Sunan Gringsing
                        belum membuka penerimaan santri baru.
                    </p>

                    <p class="mb-0">
                        Silakan menunggu informasi pembukaan
                        pendaftaran selanjutnya.
                    </p>

                </div>

            <?php endif; ?>

        <?php elseif ($status == "Menunggu Verifikasi"): ?>

            <span class="badge bg-warning text-dark">
                Menunggu Verifikasi
            </span>

            <p class="mt-2 mb-0">
                Pendaftaran Anda sedang menunggu pemeriksaan admin.
            </p>

        <?php elseif ($status == "Diterima"): ?>

            <span class="badge bg-success">
                Diterima
            </span>

            <p class="mt-2 mb-0">
                Selamat! Pendaftaran Anda telah diterima.
            </p>

            <?php if ($data_santri): ?>

                <p class="mt-2 mb-0">

                    Nomor Induk Santri:

                    <strong>
                        <?= htmlspecialchars($data_santri["nomor_induk_santri"]) ?>
                    </strong>

                </p>

            <?php endif; ?>

        <?php elseif ($status == "Ditolak"): ?>

            <span class="badge bg-danger">
                Ditolak
            </span>

            <p class="mt-2 mb-0">
                Pendaftaran Anda belum dapat diterima.
                Silakan periksa catatan admin.
            </p>

        <?php elseif ($status == "Perlu Perbaikan"): ?>

            <span class="badge bg-warning text-dark">
                Perlu Perbaikan
            </span>

            <p class="mt-2 mb-0">
                Silakan periksa catatan admin dan perbaiki data pendaftaran.
            </p>

        <?php endif; ?>

        <?php if ($data_pendaftaran): ?>

            <div class="mt-3">

                <a href="status_pendaftaran.php"
                    class="btn btn-outline-primary btn-sm">

                    Lihat Detail Status

                </a>

            </div>

        <?php endif; ?>

    </div>

</div>

<h5 class="mb-3">Menu Utama</h5>

<div class="row g-3">

    <!-- Jadwal Kegiatan -->
    <div class="col-md-6 col-lg-3">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <h5>Jadwal Kegiatan</h5>

                <p class="text-muted">
                    Lihat jadwal kegiatan pengajian.
                </p>

                <a href="jadwal.php"
                    class="btn btn-primary btn-sm">

                    Lihat Jadwal

                </a>

            </div>

        </div>

    </div>

    <!-- Absensi -->
    <div class="col-md-6 col-lg-3">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <h5>Absensi</h5>

                <p class="text-muted">
                    Lihat rekap dan riwayat kehadiran pengajian.
                </p>

                <a href="absensi.php"
                    class="btn btn-primary btn-sm">

                    Lihat Absensi

                </a>

            </div>

        </div>

    </div>

    <!-- Pengumuman -->
    <div class="col-md-6 col-lg-3">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <h5>Pengumuman</h5>

                <p class="text-muted">
                    Lihat informasi terbaru dari pondok pesantren.
                </p>

                <a href="pengumuman.php"
                    class="btn btn-primary btn-sm">

                    Lihat Pengumuman

                </a>

            </div>

        </div>

    </div>

    <!-- Pendaftaran -->
    <div class="col-md-6 col-lg-3">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <h5>Pendaftaran</h5>

                <p class="text-muted">
                    Isi dan periksa data pendaftaran Anda.
                </p>

                <?php if ($data_pendaftaran): ?>

                    <a href="status_pendaftaran.php"
                        class="btn btn-primary btn-sm">

                        Lihat Status

                    </a>

                <?php elseif ($psb_dibuka): ?>

                    <a href="pendaftaran.php"
                        class="btn btn-primary btn-sm">

                        Isi Formulir

                    </a>

                <?php else: ?>

                    <button type="button"
                        class="btn btn-secondary btn-sm"
                        disabled>

                        <i class="bi bi-lock-fill me-1"></i>

                        Pendaftaran Ditutup

                    </button>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>

<?php include "../includes/user_footer.php"; ?>