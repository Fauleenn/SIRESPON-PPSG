<?php
require_once "../config/database.php";
require_once "../includes/psb.php";

// Pastikan user sudah login
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "user") {
    header("Location: ../auth/login.php");
    exit;
}

$db = new Database();

$user_id = $_SESSION["user_id"];

// Ambil status penerimaan santri baru
$psb_dibuka = psbDibuka($db);

// Ambil data pendaftaran
$data = $db->get("pendaftaran", [
    "user_id" => $user_id
]);

// Jika belum mendaftar
if (!$data) {

    if ($psb_dibuka) {
        header("Location: pendaftaran.php");
    } else {
        header("Location: index.php");
    }

    exit;
}

$status = $data["status_pendaftaran"];

// Ambil tautan grup WhatsApp
$data_whatsapp = $db->get("pengaturan", [
    "nama_pengaturan" => "link_grup_whatsapp"
]);

$link_whatsapp = $data_whatsapp["nilai_pengaturan"] ?? "";

// Pastikan tautan WhatsApp valid
$url_whatsapp = filter_var(
    $link_whatsapp,
    FILTER_VALIDATE_URL
);

$host_whatsapp = parse_url(
    $link_whatsapp,
    PHP_URL_HOST
);

$scheme_whatsapp = parse_url(
    $link_whatsapp,
    PHP_URL_SCHEME
);

$whatsapp_valid = (
    $url_whatsapp &&
    $scheme_whatsapp == "https" &&
    $host_whatsapp == "chat.whatsapp.com"
);

// Ambil nomor WhatsApp pembayaran SPP
$data_wa_spp = $db->get("pengaturan", [
    "nama_pengaturan" => "nomor_wa_spp"
]);

$nomor_wa_spp = trim(
    $data_wa_spp["nilai_pengaturan"] ?? ""
);

// Validasi nomor WhatsApp pembayaran
$wa_spp_valid = preg_match(
    "/^62[0-9]{8,13}$/",
    $nomor_wa_spp
) === 1;

// Tentukan warna dan keterangan status
if ($status == "Diterima") {

    $warna = "success";
    $keterangan = "Selamat! Pendaftaran Anda telah diterima.";

} elseif ($status == "Ditolak") {

    $warna = "danger";
    $keterangan = "Mohon maaf, pendaftaran Anda belum dapat diterima.";

} elseif ($status == "Perlu Perbaikan") {

    $warna = "warning";
    $keterangan = "Silakan perhatikan catatan admin dan lakukan perbaikan.";

} else {

    $warna = "secondary";
    $keterangan = "Pendaftaran Anda sedang menunggu proses verifikasi admin.";
}

// Fungsi mengamankan output
function e($nilai)
{
    return htmlspecialchars(
        $nilai ?? "",
        ENT_QUOTES,
        "UTF-8"
    );
}

// Ambil data akun
$user = $db->get("users", [
    "id" => $user_id
]);

// Pesan WhatsApp pembayaran SPP
$pesan_wa_spp = "Assalamu'alaikum Wr. Wb.\n\n"
    . "Perkenalkan, saya " . $user["nama_lengkap"] . ".\n"
    . "NIM: " . $data["nim"] . "\n\n"
    . "Saya telah diterima sebagai santri "
    . "Pondok Pesantren Sunan Gringsing melalui SIRESPON.\n\n"
    . "Saya ingin menanyakan informasi pembayaran SPP.\n\n"
    . "Terima kasih.\n"
    . "Wassalamu'alaikum Wr. Wb.";

// Buat tautan WhatsApp pembayaran
$link_wa_spp = "";

if ($wa_spp_valid) {

    $link_wa_spp = "https://wa.me/"
        . $nomor_wa_spp
        . "?text="
        . rawurlencode($pesan_wa_spp);
}

// Gunakan navigasi bersama
include "../includes/user_header.php";
?>

<!-- Judul halaman -->
<div class="mb-4">

    <h3 class="fw-bold">
        Status Pendaftaran
    </h3>

    <p class="text-muted">
        Informasi perkembangan pendaftaran calon santri.
    </p>

</div>

<!-- Pesan keberhasilan perbaikan -->
<?php if (isset($_GET["perbaikan"])): ?>

    <div class="alert alert-success alert-dismissible fade show">

        Perbaikan data berhasil dikirim.
        Silakan menunggu verifikasi admin.

        <button type="button"
            class="btn-close"
            data-bs-dismiss="alert">
        </button>

    </div>

<?php endif; ?>

<!-- Informasi pendaftaran -->
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-white py-3">

        <h5 class="mb-0 fw-semibold">
            Informasi Pendaftaran
        </h5>

    </div>

    <div class="card-body p-4">

        <!-- Identitas -->
        <h5 class="fw-bold">
            <?= e($user["nama_lengkap"]) ?>
        </h5>

        <p class="text-muted mb-3">
            NIM: <?= e($data["nim"]) ?>
        </p>

        <hr>

        <!-- Status -->
        <p class="mb-2">
            Status Pendaftaran:
        </p>

        <span class="badge bg-<?= e($warna) ?> fs-6">
            <?= e($status) ?>
        </span>

        <p class="mt-3 mb-3">
            <?= e($keterangan) ?>
        </p>

        <hr>

        <!-- Tanggal pendaftaran -->
        <div class="mb-3">

            <strong>
                Tanggal Pendaftaran:
            </strong>

            <p class="text-muted mb-0">
                <?= e($data["tanggal_daftar"]) ?>
            </p>

        </div>

        <!-- Catatan admin -->
        <div class="mb-3">

            <strong>
                Catatan Admin:
            </strong>

            <p class="text-muted mb-0">
                <?= nl2br(e($data["catatan_admin"] ?? "-")) ?>
            </p>

        </div>

        <!-- Tombol perbaikan -->
        <?php if ($status == "Perlu Perbaikan"): ?>

            <a href="perbaiki_pendaftaran.php"
                class="btn btn-warning mt-2">

                <i class="bi bi-pencil-square me-1"></i>

                Perbaiki Data

            </a>

        <?php endif; ?>

    </div>

</div>

<!-- Informasi khusus santri yang diterima -->
<?php if ($status == "Diterima"): ?>

    <!-- Informasi pembayaran SPP -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">

            <h5 class="mb-0 fw-semibold text-success">

                <i class="bi bi-wallet2 me-2"></i>

                Informasi Pembayaran SPP

            </h5>

        </div>

        <div class="card-body p-4">

            <div class="alert alert-success">

                <h6 class="fw-bold">

                    <i class="bi bi-check-circle-fill me-1"></i>

                    Selamat, Anda telah diterima!

                </h6>

                <p class="mb-0">
                    Silakan melakukan pembayaran SPP sesuai
                    ketentuan Pondok Pesantren Sunan Gringsing.
                </p>

            </div>

            <!-- Pembayaran langsung -->
            <div class="mb-4">

                <h6 class="fw-bold">

                    <i class="bi bi-building me-1"></i>

                    Pembayaran Langsung

                </h6>

                <p class="text-muted mb-0">
                    Anda dapat melakukan pembayaran SPP secara
                    langsung kepada pengurus Pondok Pesantren
                    Sunan Gringsing.
                </p>

            </div>

            <hr>

            <!-- Informasi pembayaran melalui WhatsApp -->
            <div>

                <h6 class="fw-bold">

                    <i class="bi bi-whatsapp me-1"></i>

                    Hubungi Pengurus

                </h6>

                <p class="text-muted">
                    Untuk informasi nominal SPP, tata cara pembayaran,
                    dan konfirmasi pembayaran, silakan menghubungi
                    pengurus pondok pesantren.
                </p>

                <?php if ($wa_spp_valid): ?>

                    <p class="mb-3">

                        Nomor WhatsApp:

                        <strong>
                            +<?= e($nomor_wa_spp) ?>
                        </strong>

                    </p>

                    <a href="<?= e($link_wa_spp) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-success">

                        <i class="bi bi-whatsapp me-1"></i>

                        Hubungi Pengurus

                    </a>

                <?php else: ?>

                    <div class="alert alert-warning mb-0">

                        <i class="bi bi-info-circle me-1"></i>

                        Nomor WhatsApp pembayaran SPP belum tersedia.
                        Silakan menghubungi pengurus secara langsung.

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

    <!-- Informasi grup WhatsApp santri -->
    <?php if ($whatsapp_valid): ?>

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">

                <h5 class="mb-0 fw-semibold text-success">

                    <i class="bi bi-whatsapp me-2"></i>

                    Grup WhatsApp Santri

                </h5>

            </div>

            <div class="card-body p-4">

                <p>
                    Silakan bergabung dengan grup WhatsApp
                    santri Pondok Pesantren Sunan Gringsing
                    untuk mendapatkan informasi lebih lanjut.
                </p>

                <a href="<?= e($link_whatsapp) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-success">

                    <i class="bi bi-whatsapp me-1"></i>

                    Gabung Grup WhatsApp

                </a>

            </div>

        </div>

    <?php endif; ?>

<?php endif; ?>

<?php include "../includes/user_footer.php"; ?>