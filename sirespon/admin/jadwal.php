<?php
require_once "../config/database.php";

$db = new Database();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: ../auth/login.php");
    exit;
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$pesan = "";
$error = "";
$edit = null;

// Proses form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $error = "Permintaan tidak valid.";
    } else {

        $aksi = $_POST["aksi"] ?? "";

        if ($aksi == "simpan") {

            $id = (int) ($_POST["id"] ?? 0);

            $nama_kegiatan = trim($_POST["nama_kegiatan"] ?? "");
            $nama_pengajar = trim($_POST["nama_pengajar"] ?? "");
            $deskripsi = trim($_POST["deskripsi"] ?? "");
            $hari = $_POST["hari"] ?? "";
            $jam_mulai = $_POST["jam_mulai"] ?? "";
            $jam_selesai = $_POST["jam_selesai"] ?? "";
            $lokasi = trim($_POST["lokasi"] ?? "");
            $sasaran = $_POST["sasaran"] ?? "";
            $status = $_POST["status"] ?? "";

            $daftar_hari = [
                "Senin", "Selasa", "Rabu", "Kamis",
                "Jumat", "Sabtu", "Minggu"
            ];

            if (
                $nama_kegiatan == "" ||
                $nama_pengajar == "" ||
                $lokasi == "" ||
                !in_array($hari, $daftar_hari) ||
                !in_array($sasaran, ["Semua", "Mukim", "Kalong"]) ||
                !in_array($status, ["Aktif", "Nonaktif"])
            ) {
                $error = "Mohon lengkapi data dengan benar.";
            } elseif (
                !preg_match('/^\d{2}:\d{2}$/', $jam_mulai) ||
                !preg_match('/^\d{2}:\d{2}$/', $jam_selesai) ||
                $jam_mulai >= $jam_selesai
            ) {
                $error = "Jam kegiatan tidak valid.";
            } else {

                $data = [
                    "nama_kegiatan" => $nama_kegiatan,
                    "nama_pengajar" => $nama_pengajar,
                    "deskripsi" => $deskripsi,
                    "hari" => $hari,
                    "jam_mulai" => $jam_mulai,
                    "jam_selesai" => $jam_selesai,
                    "lokasi" => $lokasi,
                    "sasaran" => $sasaran,
                    "status" => $status
                ];

                if ($id > 0) {

                    $hasil = $db->save(
                        "jadwal_kegiatan",
                        $data,
                        [
                            "id" => $id,
                            "admin_id" => $_SESSION["user_id"]
                        ]
                    );

                } else {

                    $data["admin_id"] = $_SESSION["user_id"];
                    $hasil = $db->insert("jadwal_kegiatan", $data);
                }

                if ($hasil) {
                    header("Location: jadwal.php?berhasil=1");
                    exit;
                } else {
                    $error = "Data jadwal gagal disimpan.";
                }
            }
        }

        elseif ($aksi == "hapus") {

            $id = (int) ($_POST["id"] ?? 0);

            $hasil = $db->del("jadwal_kegiatan", [
                "id" => $id,
                "admin_id" => $_SESSION["user_id"]
            ]);

            if ($hasil) {
                header("Location: jadwal.php?dihapus=1");
                exit;
            } else {
                $error = "Jadwal gagal dihapus.";
            }
        }
    }
}

if (isset($_GET["berhasil"])) {
    $pesan = "Jadwal berhasil disimpan.";
}

if (isset($_GET["dihapus"])) {
    $pesan = "Jadwal berhasil dihapus.";
}

// Ambil data jadwal
$data_jadwal = $db->sql(
    "SELECT * FROM jadwal_kegiatan
     ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu',
     'Kamis', 'Jumat', 'Sabtu', 'Minggu'), jam_mulai ASC"
);

// Ambil data yang akan diedit
if (isset($_GET["edit"])) {

    $id_edit = (int) $_GET["edit"];

    $hasil_edit = $db->sql(
        "SELECT * FROM jadwal_kegiatan
         WHERE id = ? AND admin_id = ?",
        [$id_edit, $_SESSION["user_id"]]
    );

    if (!empty($hasil_edit)) {
        $edit = $hasil_edit[0];
    }
}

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

                <h3 class="mb-0">Jadwal Kegiatan</h3>

                <p class="text-secondary">
                    Kelola jadwal kegiatan Pondok Pesantren Sunan Gringsing.
                </p>

            </div>

        </div>

        <div class="app-content">

            <div class="container-fluid">

                <!-- PESAN -->
                <?php if ($pesan): ?>

                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle me-2"></i>
                        <?= e($pesan) ?>

                        <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>
                    </div>

                <?php endif; ?>

                <?php if ($error): ?>

                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        <?= e($error) ?>

                        <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>
                    </div>

                <?php endif; ?>

                <!-- DAFTAR JADWAL -->
                <div class="card mb-4">

                    <div class="card-header">

                        <h3 class="card-title">
                            <i class="bi bi-calendar-week me-1"></i>
                            Daftar Jadwal Kegiatan
                        </h3>

                        <div class="card-tools">

                            <span class="badge text-bg-success">
                                <?= count($data_jadwal) ?> Jadwal
                            </span>

                        </div>

                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped table-hover align-middle">

                                <thead>

                                    <tr>
                                        <th>No.</th>
                                        <th>Kegiatan</th>
                                        <th>Pengajar</th>
                                        <th>Hari</th>
                                        <th>Waktu</th>
                                        <th>Lokasi</th>
                                        <th>Sasaran</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <?php if (empty($data_jadwal)): ?>

                                        <tr>
                                            <td colspan="9" class="text-center py-4">

                                                <i class="bi bi-calendar-x fs-2 text-secondary"></i>

                                                <p class="mb-0 mt-2">
                                                    Belum ada jadwal kegiatan.
                                                </p>

                                            </td>
                                        </tr>

                                    <?php else: ?>

                                        <?php $no = 1; ?>

                                        <?php foreach ($data_jadwal as $j): ?>

                                            <tr>

                                                <td><?= $no++ ?></td>

                                                <td>
                                                    <strong><?= e($j["nama_kegiatan"]) ?></strong>
                                                </td>

                                                <td><?= e($j["nama_pengajar"]) ?></td>

                                                <td><?= e($j["hari"]) ?></td>

                                                <td>
                                                    <?= date("H:i", strtotime($j["jam_mulai"])) ?>
                                                    -
                                                    <?= date("H:i", strtotime($j["jam_selesai"])) ?>
                                                </td>

                                                <td><?= e($j["lokasi"]) ?></td>

                                                <td>

                                                    <?php if ($j["sasaran"] == "Semua"): ?>

                                                        <span class="badge text-bg-primary">
                                                            Semua
                                                        </span>

                                                    <?php elseif ($j["sasaran"] == "Mukim"): ?>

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

                                                    <?php if ($j["status"] == "Aktif"): ?>

                                                        <span class="badge text-bg-success">
                                                            Aktif
                                                        </span>

                                                    <?php else: ?>

                                                        <span class="badge text-bg-secondary">
                                                            Nonaktif
                                                        </span>

                                                    <?php endif; ?>

                                                </td>

                                                <td>

                                                    <div class="d-flex gap-1">

                                                        <a href="jadwal.php?edit=<?= (int) $j["id"] ?>#form-jadwal"
                                                            class="btn btn-warning btn-sm">

                                                            <i class="bi bi-pencil-square"></i>
                                                            Edit

                                                        </a>

                                                        <form method="POST"
                                                            onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">

                                                            <input type="hidden"
                                                                name="csrf_token"
                                                                value="<?= e($_SESSION["csrf_token"]) ?>">

                                                            <input type="hidden"
                                                                name="aksi"
                                                                value="hapus">

                                                            <input type="hidden"
                                                                name="id"
                                                                value="<?= (int) $j["id"] ?>">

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
<!-- FORM TAMBAH / EDIT -->
                <div class="card mb-4" id="form-jadwal">

                    <div class="card-header">

                        <h3 class="card-title">
                            <i class="bi bi-calendar-plus me-1"></i>

                            <?= $edit ? "Edit Jadwal Kegiatan" : "Tambah Jadwal Kegiatan" ?>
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

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Nama Kegiatan
                                    </label>

                                    <input type="text"
                                        name="nama_kegiatan"
                                        class="form-control"
                                        required
                                        value="<?= e($edit["nama_kegiatan"] ?? "") ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Nama Pengajar
                                    </label>

                                    <input type="text"
                                        name="nama_pengajar"
                                        class="form-control"
                                        required
                                        value="<?= e($edit["nama_pengajar"] ?? "") ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Hari
                                    </label>

                                    <select name="hari"
                                        class="form-select"
                                        required>

                                        <option value="">Pilih Hari</option>

                                        <?php
                                        $hari_list = [
                                            "Senin", "Selasa", "Rabu", "Kamis",
                                            "Jumat", "Sabtu", "Minggu"
                                        ];
                                        ?>

                                        <?php foreach ($hari_list as $h): ?>

                                            <option value="<?= e($h) ?>"
                                                <?= (($edit["hari"] ?? "") == $h) ? "selected" : "" ?>>
                                                <?= e($h) ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>

                                <div class="col-md-3 mb-3">

                                    <label class="form-label">
                                        Jam Mulai
                                    </label>

                                    <input type="time"
                                        name="jam_mulai"
                                        class="form-control"
                                        required
                                        value="<?= e($edit["jam_mulai"] ?? "") ?>">

                                </div>

                                <div class="col-md-3 mb-3">

                                    <label class="form-label">
                                        Jam Selesai
                                    </label>

                                    <input type="time"
                                        name="jam_selesai"
                                        class="form-control"
                                        required
                                        value="<?= e($edit["jam_selesai"] ?? "") ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Lokasi
                                    </label>

                                    <input type="text"
                                        name="lokasi"
                                        class="form-control"
                                        required
                                        value="<?= e($edit["lokasi"] ?? "") ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Sasaran Peserta
                                    </label>

                                    <select name="sasaran"
                                        class="form-select"
                                        required>

                                        <option value="Semua"
                                            <?= (($edit["sasaran"] ?? "") == "Semua") ? "selected" : "" ?>>
                                            Semua
                                        </option>

                                        <option value="Mukim"
                                            <?= (($edit["sasaran"] ?? "") == "Mukim") ? "selected" : "" ?>>
                                            Mukim
                                        </option>

                                        <option value="Kalong"
                                            <?= (($edit["sasaran"] ?? "") == "Kalong") ? "selected" : "" ?>>
                                            Kalong
                                        </option>

                                    </select>

                                </div>

                                <div class="col-12 mb-3">

                                    <label class="form-label">
                                        Deskripsi
                                    </label>

                                    <textarea name="deskripsi"
                                        class="form-control"
                                        rows="3"><?= e($edit["deskripsi"] ?? "") ?></textarea>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Status
                                    </label>

                                    <select name="status"
                                        class="form-select"
                                        required>

                                        <option value="Aktif"
                                            <?= (($edit["status"] ?? "Aktif") == "Aktif") ? "selected" : "" ?>>
                                            Aktif
                                        </option>

                                        <option value="Nonaktif"
                                            <?= (($edit["status"] ?? "") == "Nonaktif") ? "selected" : "" ?>>
                                            Nonaktif
                                        </option>

                                    </select>

                                </div>

                            </div>

                            <button type="submit" class="btn btn-success">

                                <i class="bi bi-save me-1"></i>

                                <?= $edit ? "Simpan Perubahan" : "Tambah Jadwal" ?>

                            </button>

                            <?php if ($edit): ?>

                                <a href="jadwal.php"
                                    class="btn btn-secondary">

                                    <i class="bi bi-x-circle me-1"></i>
                                    Batal

                                </a>

                            <?php endif; ?>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </main>

<?php
include "../includes/admin_footer.php";
?>