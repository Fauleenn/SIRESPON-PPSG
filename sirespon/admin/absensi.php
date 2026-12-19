<?php
require_once "../config/database.php";

// Pemeriksaan login admin
if (
    !isset($_SESSION["user_id"], $_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {
    header("Location: ../auth/login.php");
    exit;
}

$db = new Database();

$admin_id = $_SESSION["user_id"];
$pesan = $_SESSION["pesan_absensi"] ?? "";
unset($_SESSION["pesan_absensi"]);

$error = "";

// Token keamanan
if (empty($_SESSION["csrf_absensi"])) {
    $_SESSION["csrf_absensi"] = bin2hex(random_bytes(32));
}

// Tanggal dan jadwal yang dipilih
$tanggal = $_POST["tanggal"] ?? $_GET["tanggal"] ?? date("Y-m-d");
$jadwal_id = (int) ($_POST["jadwal_id"] ?? $_GET["jadwal_id"] ?? 0);

// Validasi tanggal
$valid_tanggal = DateTime::createFromFormat("!Y-m-d", $tanggal);

if (!$valid_tanggal || $valid_tanggal->format("Y-m-d") !== $tanggal) {
    $tanggal = date("Y-m-d");
    $error = "Tanggal tidak valid.";
}

// Menentukan hari berdasarkan tanggal
$nama_hari = [
    "Monday" => "Senin",
    "Tuesday" => "Selasa",
    "Wednesday" => "Rabu",
    "Thursday" => "Kamis",
    "Friday" => "Jumat",
    "Saturday" => "Sabtu",
    "Sunday" => "Minggu"
];

$hari = $nama_hari[date("l", strtotime($tanggal))];

// Mengambil jadwal sesuai hari
$daftar_jadwal = $db->sql("
    SELECT * FROM jadwal_kegiatan
    WHERE hari = ? AND status = ?
    ORDER BY jam_mulai ASC
", [$hari, "Aktif"]);

$jadwal = null;
$daftar_santri = [];
$absensi_lama = null;

// Memeriksa jadwal yang dipilih
foreach ($daftar_jadwal as $j) {
    if ((int) $j["id"] === $jadwal_id) {
        $jadwal = $j;
        break;
    }
}

// Mengambil santri sesuai sasaran jadwal
if ($jadwal) {

    $query = "
        SELECT ds.id, ds.nomor_induk_santri,
               u.nama_lengkap, p.jenis_santri
        FROM data_santri ds
        JOIN users u ON ds.user_id = u.id
        JOIN pendaftaran p ON ds.pendaftaran_id = p.id
        WHERE ds.status_aktif = ?
    ";

    $parameter = ["Aktif"];

    if ($jadwal["sasaran"] !== "Semua") {
        $query .= " AND p.jenis_santri = ?";
        $parameter[] = strtolower($jadwal["sasaran"]);
    }

    $query .= " ORDER BY u.nama_lengkap ASC";

    $daftar_santri = $db->sql($query, $parameter);

    // Memeriksa absensi yang sudah tersedia
    $absensi_lama = $db->get("absensi", [
        "jadwal_id" => $jadwal_id,
        "tanggal_absensi" => $tanggal
    ]);
}

// Proses simpan absensi
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";
    $kehadiran = $_POST["kehadiran"] ?? [];
    $keterangan = $_POST["keterangan"] ?? [];

    $status_valid = ["Hadir", "Izin", "Sakit", "Alfa"];

    if (!hash_equals($_SESSION["csrf_absensi"], $token)) {

        $error = "Permintaan tidak valid.";

    } elseif ($error !== "") {

        // Pertahankan pesan kesalahan tanggal

    } elseif (!$jadwal) {

        $error = "Jadwal pengajian tidak valid.";

    } elseif ($tanggal > date("Y-m-d")) {

        $error = "Absensi tidak boleh menggunakan tanggal mendatang.";

    } elseif ($absensi_lama) {

        $error = "Absensi jadwal ini sudah tersedia.";

    } elseif (!$daftar_santri) {

        $error = "Tidak ada santri aktif pada jadwal ini.";

    } else {

        // Validasi status seluruh santri
        foreach ($daftar_santri as $s) {

            $id = $s["id"];

            if (!in_array($kehadiran[$id] ?? "", $status_valid, true)) {
                $error = "Status kehadiran seluruh santri wajib diisi.";
                break;
            }

            if (mb_strlen(trim($keterangan[$id] ?? "")) > 255) {
                $error = "Keterangan maksimal 255 karakter.";
                break;
            }
        }

        if ($error === "") {

            try {

                $db->beginTransaction();

                // Simpan absensi utama
                $db->insert("absensi", [
                    "admin_id" => $admin_id,
                    "jadwal_id" => $jadwal_id,
                    "tanggal_absensi" => $tanggal
                ]);

                $data_absensi = $db->get("absensi", [
                    "jadwal_id" => $jadwal_id,
                    "tanggal_absensi" => $tanggal
                ]);

                if (!$data_absensi) {
                    throw new Exception("Absensi gagal dibuat.");
                }

                // Simpan kehadiran setiap santri
                foreach ($daftar_santri as $s) {

                    $id = $s["id"];

                    $db->insert("detail_absensi", [
                        "absensi_id" => $data_absensi["id"],
                        "santri_id" => $id,
                        "status_kehadiran" => $kehadiran[$id],
                        "keterangan" => trim($keterangan[$id] ?? "")
                    ]);
                }

                $db->commit();

                $_SESSION["pesan_absensi"] =
                    "Absensi berhasil disimpan.";

                header("Location: absensi.php");
                exit;

            } catch (Throwable $e) {

                $db->rollback();

                $error = "Absensi gagal disimpan. Silakan coba kembali.";
            }
        }
    }
}

function e($nilai)
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, "UTF-8");
}
?>

<?php
include "../includes/admin_header.php";
?>

    <!-- KONTEN UTAMA -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">

                <h3 class="mb-0">Absensi Santri</h3>

                <p class="text-secondary">
                    Pencatatan kehadiran santri dalam kegiatan pengajian.
                </p>

            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <?php if ($pesan !== ""): ?>
                    <div class="alert alert-success">
                        <?= e($pesan) ?>
                    </div>
                <?php endif; ?>

                <?php if ($error !== ""): ?>
                    <div class="alert alert-danger">
                        <?= e($error) ?>
                    </div>
                <?php endif; ?>

                <!-- PILIH JADWAL -->
                <div class="card mb-3">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="bi bi-calendar-week me-2"></i>
                            Pilih Jadwal Pengajian
                        </h3>
                    </div>

                    <div class="card-body">

                        <form method="GET">

                            <div class="row align-items-end">

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">
                                        Tanggal Absensi
                                    </label>

                                    <input type="date"
                                        name="tanggal"
                                        class="form-control"
                                        value="<?= e($tanggal) ?>"
                                        max="<?= date("Y-m-d") ?>"
                                        onchange="this.form.jadwal_id.value=''; this.form.submit()"
                                        required>
                                </div>

                                <div class="col-md-2 mb-3">
                                    <label class="form-label">Hari</label>

                                    <input type="text"
                                        class="form-control"
                                        value="<?= e($hari) ?>"
                                        readonly>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">
                                        Jadwal Pengajian
                                    </label>

                                    <select name="jadwal_id"
                                            class="form-select"
                                            required>

                                        <option value="">
                                            Pilih Jadwal
                                        </option>

                                        <?php foreach ($daftar_jadwal as $j): ?>

                                            <option value="<?= $j["id"] ?>"
                                                <?= $jadwal_id == $j["id"] ? "selected" : "" ?>>

                                                <?= e($j["nama_kegiatan"]) ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>
                                </div>

                                <div class="col-md-2 mb-3">

                                    <button type="submit"
                                            class="btn btn-success w-100">

                                        <i class="bi bi-search"></i>
                                        Tampilkan

                                    </button>

                                </div>

                            </div>

                        </form>

                        <?php if (!$daftar_jadwal): ?>
                            <div class="alert alert-info mb-0">
                                Tidak ada jadwal pengajian aktif pada hari ini.
                            </div>
                        <?php endif; ?>

                    </div>

                </div>

                <!-- FORMULIR ABSENSI -->
                <?php if ($jadwal): ?>

                    <div class="card">

                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="bi bi-clipboard-check me-2"></i>
                                Daftar Kehadiran Santri
                            </h3>
                        </div>

                        <div class="card-body">

                            <h5><?= e($jadwal["nama_kegiatan"]) ?></h5>

                            <p class="text-muted">
                                <?= e($hari) ?>,
                                <?= date("d-m-Y", strtotime($tanggal)) ?>
                                |
                                Sasaran: <?= e($jadwal["sasaran"]) ?>
                            </p>

                            <?php if ($absensi_lama): ?>

                                <div class="alert alert-info">
                                    Absensi jadwal ini sudah dicatat.
                                </div>

                            <?php elseif (!$daftar_santri): ?>

                                <div class="alert alert-warning">
                                    Tidak ada santri aktif yang sesuai
                                    dengan jadwal ini.
                                </div>

                            <?php else: ?>

                                <form method="POST">

                                    <input type="hidden"
                                        name="csrf_token"
                                        value="<?= e($_SESSION["csrf_absensi"]) ?>">

                                    <input type="hidden"
                                        name="tanggal"
                                        value="<?= e($tanggal) ?>">

                                    <input type="hidden"
                                        name="jadwal_id"
                                        value="<?= $jadwal_id ?>">

                                    <div class="d-flex justify-content-between
                                                align-items-center flex-wrap gap-2 mb-3">

                                        <span>
                                            Total Santri:
                                            <strong>
                                                <?= count($daftar_santri) ?>
                                            </strong>
                                        </span>

                                        <button type="button"
                                                class="btn btn-outline-success"
                                                onclick="semuaHadir()">

                                            <i class="bi bi-check-all"></i>
                                            Tandai Semua Hadir

                                        </button>

                                    </div>

                                    <div class="table-responsive">

                                        <table class="table table-bordered align-middle">

                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>NIS</th>
                                                    <th>Nama Santri</th>
                                                    <th>Jenis Santri</th>
                                                    <th>Kehadiran</th>
                                                    <th>Keterangan</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                <?php foreach ($daftar_santri as $i => $s): ?>

                                                    <tr>

                                                        <td><?= $i + 1 ?></td>

                                                        <td>
                                                            <?= e($s["nomor_induk_santri"]) ?>
                                                        </td>

                                                        <td>
                                                            <?= e($s["nama_lengkap"]) ?>
                                                        </td>

                                                        <td>
                                                            <?= e(ucfirst($s["jenis_santri"])) ?>
                                                        </td>

                                                        <td style="min-width: 290px;">

                                                            <div class="d-flex flex-wrap gap-1">

                                                                <?php
                                                                $pilihan = [
                                                                    "Hadir" => "success",
                                                                    "Izin"  => "warning",
                                                                    "Sakit" => "primary",
                                                                    "Alfa"  => "danger"
                                                                ];
                                                                ?>

                                                                <?php foreach ($pilihan as $status => $warna): ?>

                                                                    <input type="radio"
                                                                        class="btn-check status-kehadiran"
                                                                        name="kehadiran[<?= $s["id"] ?>]"
                                                                        id="absen-<?= $s["id"] ?>-<?= $status ?>"
                                                                        value="<?= $status ?>"
                                                                        autocomplete="off"
                                                                        <?= ($_POST["kehadiran"][$s["id"]] ?? "") === $status ? "checked" : "" ?>
                                                                        required>

                                                                    <label class="btn btn-outline-<?= $warna ?> btn-sm rounded-pill tombol-absen"
                                                                        for="absen-<?= $s["id"] ?>-<?= $status ?>">

                                                                        <i class="bi bi-check-lg"></i>
                                                                        <?= $status ?>

                                                                    </label>

                                                                <?php endforeach; ?>

                                                            </div>

                                                        </td>

                                                        <td style="min-width: 180px;">

                                                            <input type="text"
                                                                name="keterangan[<?= $s["id"] ?>]"
                                                                class="form-control"
                                                                maxlength="255"
                                                                value="<?= e($_POST["keterangan"][$s["id"]] ?? "") ?>"
                                                                placeholder="Opsional">

                                                        </td>

                                                    </tr>

                                                <?php endforeach; ?>

                                            </tbody>

                                        </table>

                                    </div>

                                    <button type="submit"
                                            class="btn btn-success"
                                            onclick="return confirm('Simpan absensi santri?')">

                                        <i class="bi bi-save me-1"></i>
                                        Simpan Absensi

                                    </button>

                                </form>

                            <?php endif; ?>

                        </div>

                    </div>

                <?php endif; ?>

            </div>
        </div>

    </main>

<script>
function semuaHadir() {

    document.querySelectorAll(
        '.status-kehadiran[value="Hadir"]'
    ).forEach(function(radio) {
        radio.checked = true;
    });

}
</script>

<?php
include "../includes/admin_footer.php";
?>