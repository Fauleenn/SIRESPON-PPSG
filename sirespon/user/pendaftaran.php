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
$pesan = "";

// Periksa apakah user sudah pernah mendaftar
$cek_pendaftaran = $db->get("pendaftaran", [
    "user_id" => $user_id
]);

if ($cek_pendaftaran) {
    header("Location: status_pendaftaran.php");
    exit;
}

// Periksa status penerimaan santri baru
$psb_dibuka = psbDibuka($db);

// Jika penerimaan ditutup
if (!$psb_dibuka) {

    include "../includes/user_header.php";
    ?>

    <div class="card shadow-sm">
        <div class="card-body text-center py-5">

            <i class="bi bi-lock-fill text-warning"
                style="font-size: 60px;"></i>

            <h3 class="fw-bold mt-3">
                Pendaftaran Ditutup
            </h3>

            <p class="text-muted">
                Mohon maaf, Pondok Pesantren Sunan Gringsing
                belum membuka penerimaan santri baru.
            </p>

            <p class="text-muted">
                Silakan menunggu informasi pembukaan
                pendaftaran selanjutnya.
            </p>

            <a href="index.php" class="btn btn-success mt-2">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Dashboard
            </a>

        </div>
    </div>

    <?php
    include "../includes/user_footer.php";
    exit;
}

// Fungsi mengamankan output
function e($nilai)
{
    return htmlspecialchars($nilai ?? "", ENT_QUOTES, "UTF-8");
}

// Ambil data akun
$user = $db->get("users", ["id" => $user_id]);

// Proses formulir
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $data = [
        "user_id" => $user_id,
        "nim" => trim($_POST["nim"] ?? ""),
        "perguruan_tinggi" => trim($_POST["perguruan_tinggi"] ?? ""),
        "fakultas" => trim($_POST["fakultas"] ?? ""),
        "prodi" => trim($_POST["prodi"] ?? ""),
        "semester" => trim($_POST["semester"] ?? ""),
        "jenis_santri" => $_POST["jenis_santri"] ?? "",
        "jenis_kelamin" => $_POST["jenis_kelamin"] ?? "",
        "tempat_lahir" => trim($_POST["tempat_lahir"] ?? ""),
        "tanggal_lahir" => $_POST["tanggal_lahir"] ?? "",
        "alamat" => trim($_POST["alamat"] ?? ""),
        "kecamatan" => trim($_POST["kecamatan"] ?? ""),
        "kabupaten_kota" => trim($_POST["kabupaten_kota"] ?? ""),
        "provinsi" => trim($_POST["provinsi"] ?? ""),
        "kode_pos" => trim($_POST["kode_pos"] ?? ""),
        "nama_ayah" => trim($_POST["nama_ayah"] ?? ""),
        "nama_ibu" => trim($_POST["nama_ibu"] ?? ""),
        "no_wa_orang_tua" => trim($_POST["no_wa_orang_tua"] ?? ""),
        "status_pendaftaran" => "Menunggu Verifikasi"
    ];

    // Validasi kolom wajib
    $kolom_wajib = [
        "nim", "perguruan_tinggi", "fakultas", "prodi",
        "semester", "jenis_santri", "jenis_kelamin",
        "tempat_lahir", "tanggal_lahir", "alamat",
        "kecamatan", "kabupaten_kota", "provinsi",
        "kode_pos", "nama_ayah", "nama_ibu",
        "no_wa_orang_tua"
    ];

    $valid = true;

    foreach ($kolom_wajib as $kolom) {
        if ($data[$kolom] === "") {
            $valid = false;
            break;
        }
    }

    // Validasi pilihan
    if (
        !in_array($data["jenis_santri"], ["mukim", "kalong"]) ||
        !in_array($data["jenis_kelamin"], ["Laki-laki", "Perempuan"]) ||
        !ctype_digit($data["semester"]) ||
        (int) $data["semester"] < 1 ||
        (int) $data["semester"] > 14
    ) {
        $valid = false;
    }

    // Validasi tanggal lahir
    $tanggal = DateTime::createFromFormat(
        "Y-m-d",
        $data["tanggal_lahir"]
    );

    if (
        !$tanggal ||
        $tanggal->format("Y-m-d") !== $data["tanggal_lahir"] ||
        $data["tanggal_lahir"] > date("Y-m-d")
    ) {
        $valid = false;
    }

    // Validasi kode pos
    if (!preg_match("/^[0-9]{5,10}$/", $data["kode_pos"])) {
        $valid = false;
    }

    if (!$valid) {

        $pesan = "Periksa kembali formulir. Pastikan semua data sudah benar.";

    } else {

        $simpan = $db->insert("pendaftaran", $data);

        if ($simpan) {
            header("Location: status_pendaftaran.php");
            exit;
        } else {
            $pesan = "Pendaftaran gagal disimpan. Silakan coba kembali.";
        }
    }
}
?>

<?php include "../includes/user_header.php"; ?>

<!-- Profil Pondok Pesantren -->
<div class="pendaftaran-profile">

    <div class="d-flex align-items-center gap-3">

        <img src="../assets/img/logo_ponpes.jpeg"
            alt="Logo Pondok Pesantren Sunan Gringsing">

        <div>

            <h4>Pondok Pesantren Sunan Gringsing</h4>

            <p class="small mb-1">
                Sistem Informasi REgiStrasi &amp; Penjadwalan ONline
            </p>

            <p class="small">
                <i class="bi bi-geo-alt-fill me-1"></i>
                Desa Gemuruh, Padamara, Purbalingga
            </p>

        </div>

    </div>

</div>

<!-- Judul halaman -->
<div class="mb-4">

    <h3 class="fw-bold" style="color: #11643d;">
        Formulir Pendaftaran Santri
    </h3>

    <p class="text-muted">
        Silakan lengkapi seluruh informasi berikut dengan benar.
    </p>

</div>

<!-- Formulir -->
<div class="pendaftaran-card">

    <div class="pendaftaran-card-header">

        <h5 class="fw-bold mb-1" style="color: #11643d;">
            <i class="bi bi-person-lines-fill me-2"></i>
            Data Calon Santri
        </h5>

        <small class="text-secondary">
            Kolom bertanda * wajib diisi.
        </small>

    </div>

    <div class="pendaftaran-card-body">

        <?php if ($pesan != ""): ?>

            <div class="alert alert-danger">
                <?= e($pesan) ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <!-- A. Data Pendidikan -->
            <h5 class="form-section-title">
                <i class="bi bi-mortarboard-fill"></i>
                A. Data Pendidikan
            </h5>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">NIM *</label>

                    <input type="text" name="nim"
                        class="form-control" required
                        value="<?= e($_POST["nim"] ?? "") ?>">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Perguruan Tinggi *</label>

                    <input type="text" name="perguruan_tinggi"
                        class="form-control" required
                        value="<?= e($_POST["perguruan_tinggi"] ?? "") ?>">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Fakultas *</label>

                    <input type="text" name="fakultas"
                        class="form-control" required
                        value="<?= e($_POST["fakultas"] ?? "") ?>">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Program Studi *</label>

                    <input type="text" name="prodi"
                        class="form-control" required
                        value="<?= e($_POST["prodi"] ?? "") ?>">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Semester *</label>

                    <select name="semester" class="form-select" required>

                        <option value="">Pilih Semester</option>

                        <?php for ($i = 1; $i <= 14; $i++): ?>

                            <option value="<?= $i ?>"
                                <?= (($_POST["semester"] ?? "") == $i) ? "selected" : "" ?>>
                                Semester <?= $i ?>
                            </option>

                        <?php endfor; ?>

                    </select>

                </div>

            </div>

            <!-- B. Data Pribadi -->
            <h5 class="form-section-title">
                <i class="bi bi-person-fill"></i>
                B. Data Pribadi
            </h5>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">Jenis Santri *</label>

                    <select name="jenis_santri" class="form-select" required>

                        <option value="">Pilih Jenis Santri</option>

                        <option value="mukim"
                            <?= (($_POST["jenis_santri"] ?? "") == "mukim") ? "selected" : "" ?>>
                            Mukim
                        </option>

                        <option value="kalong"
                            <?= (($_POST["jenis_santri"] ?? "") == "kalong") ? "selected" : "" ?>>
                            Kalong
                        </option>

                    </select>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Jenis Kelamin *</label>

                    <select name="jenis_kelamin" class="form-select" required>

                        <option value="">Pilih Jenis Kelamin</option>

                        <option value="Laki-laki"
                            <?= (($_POST["jenis_kelamin"] ?? "") == "Laki-laki") ? "selected" : "" ?>>
                            Laki-laki
                        </option>

                        <option value="Perempuan"
                            <?= (($_POST["jenis_kelamin"] ?? "") == "Perempuan") ? "selected" : "" ?>>
                            Perempuan
                        </option>

                    </select>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Tempat Lahir *</label>

                    <input type="text" name="tempat_lahir"
                        class="form-control" required
                        value="<?= e($_POST["tempat_lahir"] ?? "") ?>">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Tanggal Lahir *</label>

                    <input type="date" name="tanggal_lahir"
                        class="form-control" required
                        value="<?= e($_POST["tanggal_lahir"] ?? "") ?>">

                </div>

                <div class="col-12 mb-3">

                    <label class="form-label">
                        Alamat Jalan / Dusun / RT/RW *
                    </label>

                    <textarea name="alamat" class="form-control"
                        rows="2" required
                        placeholder="Nama jalan, dusun, RT/RW..."><?= e($_POST["alamat"] ?? "") ?></textarea>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Kecamatan *</label>

                    <input type="text" name="kecamatan"
                        class="form-control" required
                        placeholder="Nama kecamatan"
                        value="<?= e($_POST["kecamatan"] ?? "") ?>">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Kabupaten / Kota *</label>

                    <input type="text" name="kabupaten_kota"
                        class="form-control" required
                        placeholder="Nama kabupaten atau kota"
                        value="<?= e($_POST["kabupaten_kota"] ?? "") ?>">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Provinsi *</label>

                    <input type="text" name="provinsi"
                        class="form-control" required
                        placeholder="Nama provinsi"
                        value="<?= e($_POST["provinsi"] ?? "") ?>">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Kode Pos *</label>

                    <input type="text" name="kode_pos"
                        class="form-control" required
                        maxlength="10"
                        placeholder="Contoh: 533xx"
                        value="<?= e($_POST["kode_pos"] ?? "") ?>">

                </div>

            </div>

            <!-- C. Data Orang Tua -->
            <h5 class="form-section-title">
                <i class="bi bi-people-fill"></i>
                C. Data Orang Tua
            </h5>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">Nama Ayah *</label>

                    <input type="text" name="nama_ayah"
                        class="form-control" required
                        value="<?= e($_POST["nama_ayah"] ?? "") ?>">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Nama Ibu *</label>

                    <input type="text" name="nama_ibu"
                        class="form-control" required
                        value="<?= e($_POST["nama_ibu"] ?? "") ?>">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Nomor WhatsApp Orang Tua *
                    </label>

                    <input type="text" name="no_wa_orang_tua"
                        class="form-control" required
                        value="<?= e($_POST["no_wa_orang_tua"] ?? "") ?>">

                </div>

            </div>

            <div class="d-flex justify-content-end">

                <button type="submit" class="btn btn-primary">
                    Kirim Pendaftaran
                </button>

            </div>

        </form>

    </div>

</div>

<?php include "../includes/user_footer.php"; ?>