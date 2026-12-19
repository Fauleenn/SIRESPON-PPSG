<?php
require_once "../config/database.php";

$db = new Database();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "user") {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

// Ambil data pendaftaran
$data = $db->get("pendaftaran", [
    "user_id" => $user_id
]);

if (!$data) {
    header("Location: pendaftaran.php");
    exit;
}

// Halaman ini hanya bisa digunakan jika perlu perbaikan
if ($data["status_pendaftaran"] != "Perlu Perbaikan") {
    header("Location: status_pendaftaran.php");
    exit;
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $error = "Permintaan tidak valid.";
    } else {

        $nim = trim($_POST["nim"] ?? "");
        $perguruan_tinggi = trim($_POST["perguruan_tinggi"] ?? "");
        $fakultas = trim($_POST["fakultas"] ?? "");
        $prodi = trim($_POST["prodi"] ?? "");
        $semester = (int) ($_POST["semester"] ?? 0);

        $jenis_santri = $_POST["jenis_santri"] ?? "";
        $jenis_kelamin = $_POST["jenis_kelamin"] ?? "";
        $tempat_lahir = trim($_POST["tempat_lahir"] ?? "");
        $tanggal_lahir = $_POST["tanggal_lahir"] ?? "";

        $alamat = trim($_POST["alamat"] ?? "");
        $kecamatan = trim($_POST["kecamatan"] ?? "");
        $kabupaten_kota = trim($_POST["kabupaten_kota"] ?? "");
        $provinsi = trim($_POST["provinsi"] ?? "");
        $kode_pos = trim($_POST["kode_pos"] ?? "");

        $nama_ayah = trim($_POST["nama_ayah"] ?? "");
        $nama_ibu = trim($_POST["nama_ibu"] ?? "");
        $no_wa_orang_tua = trim($_POST["no_wa_orang_tua"] ?? "");

        if (
            $nim == "" ||
            $perguruan_tinggi == "" ||
            $fakultas == "" ||
            $prodi == "" ||
            $semester < 1 ||
            $semester > 14 ||
            $tempat_lahir == "" ||
            $tanggal_lahir == "" ||
            $alamat == "" ||
            $kecamatan == "" ||
            $kabupaten_kota == "" ||
            $provinsi == "" ||
            $kode_pos == "" ||
            $nama_ayah == "" ||
            $nama_ibu == "" ||
            $no_wa_orang_tua == ""
        ) {
            $error = "Semua kolom wajib diisi.";
        } elseif (!in_array($jenis_santri, ["mukim", "kalong"])) {
            $error = "Jenis santri tidak valid.";
        } elseif (!in_array($jenis_kelamin, ["Laki-laki", "Perempuan"])) {
            $error = "Jenis kelamin tidak valid.";
        } elseif (!preg_match('/^\d{5,10}$/', $kode_pos)) {
            $error = "Kode pos harus terdiri dari 5 sampai 10 angka.";
        } elseif (
            !strtotime($tanggal_lahir) ||
            $tanggal_lahir > date("Y-m-d")
        ) {
            $error = "Tanggal lahir tidak valid.";
        } else {

            $data_baru = [
                "nim" => $nim,
                "perguruan_tinggi" => $perguruan_tinggi,
                "fakultas" => $fakultas,
                "prodi" => $prodi,
                "semester" => $semester,
                "jenis_santri" => $jenis_santri,
                "jenis_kelamin" => $jenis_kelamin,
                "tempat_lahir" => $tempat_lahir,
                "tanggal_lahir" => $tanggal_lahir,
                "alamat" => $alamat,
                "kecamatan" => $kecamatan,
                "kabupaten_kota" => $kabupaten_kota,
                "provinsi" => $provinsi,
                "kode_pos" => $kode_pos,
                "nama_ayah" => $nama_ayah,
                "nama_ibu" => $nama_ibu,
                "no_wa_orang_tua" => $no_wa_orang_tua,
                "status_pendaftaran" => "Menunggu Verifikasi",
                "catatan_admin" => null
            ];

            $hasil = $db->save(
                "pendaftaran",
                $data_baru,
                ["user_id" => $user_id]
            );

            if ($hasil) {
                header("Location: status_pendaftaran.php?perbaikan=berhasil");
                exit;
            } else {
                $error = "Data gagal diperbarui.";
            }
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $error != "") {
    $data = array_merge(
        $data,
        array_intersect_key($_POST, $data)
    );
}

// Gunakan data lama jika form belum berhasil disimpan
?>

<?php include "../includes/user_header.php"; ?>

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold">Perbaikan Data Pendaftaran</h4>
        <p class="text-muted mb-0">
            Silakan perbaiki data sesuai catatan dari admin.
        </p>
    </div>

    <div class="alert alert-warning">
        <strong>Catatan Admin:</strong>
        <p class="mb-0 mt-2">
            <?= nl2br(htmlspecialchars($data["catatan_admin"] ?? "-")) ?>
        </p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Data Pendidikan</h5>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim" class="form-control"
                            required value="<?= htmlspecialchars($data["nim"]) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Perguruan Tinggi</label>
                        <input type="text" name="perguruan_tinggi"
                            class="form-control" required
                            value="<?= htmlspecialchars($data["perguruan_tinggi"]) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fakultas</label>
                        <input type="text" name="fakultas" class="form-control"
                            required value="<?= htmlspecialchars($data["fakultas"]) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Program Studi</label>
                        <input type="text" name="prodi" class="form-control"
                            required value="<?= htmlspecialchars($data["prodi"]) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Semester</label>
                        <input type="number" name="semester" class="form-control"
                            min="1" max="14" required
                            value="<?= htmlspecialchars($data["semester"]) ?>">
                    </div>

                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Data Pribadi</h5>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Santri</label>
                        <select name="jenis_santri" class="form-select" required>
                            <option value="mukim"
                                <?= $data["jenis_santri"] == "mukim" ? "selected" : "" ?>>
                                Mukim
                            </option>

                            <option value="kalong"
                                <?= $data["jenis_santri"] == "kalong" ? "selected" : "" ?>>
                                Kalong
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="Laki-laki"
                                <?= $data["jenis_kelamin"] == "Laki-laki" ? "selected" : "" ?>>
                                Laki-laki
                            </option>
                            <option value="Perempuan"
                                <?= $data["jenis_kelamin"] == "Perempuan" ? "selected" : "" ?>>
                                Perempuan
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir"
                            class="form-control" required
                            value="<?= htmlspecialchars($data["tempat_lahir"]) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir"
                            class="form-control" required
                            value="<?= htmlspecialchars($data["tanggal_lahir"]) ?>">
                    </div>

                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Alamat</h5>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-12 mb-3">
                        <label class="form-label">Jalan / Dusun / RT / RW</label>
                        <textarea name="alamat" class="form-control"
                            rows="3" required><?= htmlspecialchars($data["alamat"]) ?></textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kecamatan</label>
                        <input type="text" name="kecamatan"
                            class="form-control" required
                            value="<?= htmlspecialchars($data["kecamatan"]) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kabupaten / Kota</label>
                        <input type="text" name="kabupaten_kota"
                            class="form-control" required
                            value="<?= htmlspecialchars($data["kabupaten_kota"]) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Provinsi</label>
                        <input type="text" name="provinsi"
                            class="form-control" required
                            value="<?= htmlspecialchars($data["provinsi"]) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Pos</label>
                        <input type="text" name="kode_pos"
                            class="form-control" required
                            value="<?= htmlspecialchars($data["kode_pos"]) ?>">
                    </div>

                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Data Orang Tua</h5>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Ayah</label>
                        <input type="text" name="nama_ayah"
                            class="form-control" required
                            value="<?= htmlspecialchars($data["nama_ayah"]) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Ibu</label>
                        <input type="text" name="nama_ibu"
                            class="form-control" required
                            value="<?= htmlspecialchars($data["nama_ibu"]) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor WhatsApp Orang Tua</label>
                        <input type="text" name="no_wa_orang_tua"
                            class="form-control" required
                            value="<?= htmlspecialchars($data["no_wa_orang_tua"]) ?>">
                    </div>

                </div>
            </div>
        </div>

        <div class="mb-4">
            <button type="submit" class="btn btn-primary">
                Kirim Perbaikan Data
            </button>

            <a href="status_pendaftaran.php" class="btn btn-secondary">
                Batal
            </a>
        </div>

    </form>

</div>

<?php include "../includes/user_footer.php"; ?>