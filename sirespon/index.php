
<?php
require_once "config/database.php";

$db = new Database();

// Jika sudah login, arahkan ke dashboard sesuai role
if (isset($_SESSION["user_id"])) {
    if ($_SESSION["role"] == "admin") {
        header("Location: admin/index.php");
        exit;
    } elseif ($_SESSION["role"] == "user") {
        header("Location: user/index.php");
        exit;
    }
}

// Fungsi untuk mengamankan output
function e($data)
{
    return htmlspecialchars($data ?? "", ENT_QUOTES, "UTF-8");
}

// Ambil jadwal kegiatan yang aktif
$data_jadwal = $db->sql(
    "SELECT * FROM jadwal_kegiatan
     WHERE status = 'Aktif'
     ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu',
     'Kamis', 'Jumat', 'Sabtu', 'Minggu'), jam_mulai ASC
     LIMIT 6"
);

// Ambil pengumuman yang sudah dipublikasikan
$data_pengumuman = $db->sql(
    "SELECT * FROM pengumuman
     WHERE status = 'Publikasi'
     ORDER BY tanggal_publikasi DESC
     LIMIT 3"
);
?>

<?php
require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/includes/psb.php";

$db = new Database();
$psb_dibuka = psbDibuka($db);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Pondok Pesantren Sunan Gringsing | SIRESPON</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        :root {
            --hijau: #198754;
            --hijau-tua: #11643d;
            --hijau-gelap: #0b3825;
            --hijau-muda: #eaf7ef;
            --putih: #ffffff;
            --abu: #64748b;
        }

        body {
            font-family: Arial, sans-serif;
            color: #334155;
            background: #ffffff;
        }

        html {
            scroll-behavior: smooth;
        }

        .topbar {
            background: var(--hijau-gelap);
            color: #e2e8f0;
            font-size: 13px;
            padding: 9px 0;
        }

        .navbar {
            background: #ffffff;
            box-shadow: 0 3px 15px rgba(0,0,0,.06);
        }

        .navbar-brand {
            color: var(--hijau-tua) !important;
            font-weight: 800;
        }

        .brand-icon {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            background: var(--hijau);
            font-size: 23px;
        }

        .nav-link {
            color: #475569;
            font-weight: 600;
        }

        .nav-link:hover {
            color: var(--hijau);
        }

        .btn-hijau {
            background: var(--hijau);
            color: white;
            border: 1px solid var(--hijau);
            border-radius: 8px;
            padding: 11px 22px;
            font-weight: 600;
        }

        .btn-hijau:hover {
            background: var(--hijau-tua);
            border-color: var(--hijau-tua);
            color: white;
        }

        .btn-outline-hijau {
            border: 1px solid var(--hijau);
            color: var(--hijau);
            border-radius: 8px;
            padding: 11px 22px;
            font-weight: 600;
        }

        .btn-outline-hijau:hover {
            background: var(--hijau);
            color: white;
        }

        .hero {
            background:
                linear-gradient(120deg, rgba(7, 49, 31, .94), rgba(25, 135, 84, .82)),
                url('assets/img/pondok.jpg') center/cover no-repeat;
            color: white;
            padding: 110px 0;
        }

        .hero-label {
            display: inline-block;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 30px;
            padding: 8px 16px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 45px;
            font-weight: 800;
            line-height: 1.2;
        }

        .hero p {
            color: #e2e8f0;
            max-width: 650px;
            line-height: 1.8;
        }

        .section-label {
            color: var(--hijau);
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .section-title {
            color: #173b2b;
            font-weight: 800;
        }

        .section-desc {
            color: var(--abu);
            max-width: 650px;
            margin: auto;
        }

        .info-strip {
            margin-top: -35px;
            position: relative;
            z-index: 2;
        }

        .info-item {
            background: white;
            border-radius: 12px;
            padding: 22px 15px;
            height: 100%;
            box-shadow: 0 5px 25px rgba(0,0,0,.07);
            text-align: center;
        }

        .info-item i {
            color: var(--hijau);
            font-size: 28px;
        }

        .profile-box {
            background: var(--hijau-muda);
            border-radius: 18px;
            padding: 35px;
            height: 100%;
        }

        .profile-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: var(--hijau);
            color: white;
            font-size: 25px;
            margin-bottom: 18px;
        }

        .feature-card,
        .schedule-card,
        .announcement-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 25px;
            background: white;
            height: 100%;
            transition: .25s;
        }

        .feature-card:hover,
        .schedule-card:hover,
        .announcement-card:hover {
            transform: translateY(-4px);
            border-color: var(--hijau);
            box-shadow: 0 10px 25px rgba(25,135,84,.09);
        }

        .feature-icon {
            font-size: 32px;
            color: var(--hijau);
            margin-bottom: 15px;
        }

        .type-card {
            background: white;
            border: 1px solid #dcebe2;
            border-radius: 15px;
            padding: 30px;
            height: 100%;
        }

        .type-card i {
            font-size: 35px;
            color: var(--hijau);
        }

        .step-number {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--hijau);
            color: white;
            border-radius: 50%;
            font-size: 20px;
            font-weight: 700;
            margin: 0 auto 18px;
        }

        .schedule-day {
            display: inline-block;
            background: var(--hijau-muda);
            color: var(--hijau-tua);
            border-radius: 20px;
            padding: 5px 13px;
            font-size: 12px;
            font-weight: 700;
        }

        .cta {
            background: linear-gradient(120deg, var(--hijau-tua), var(--hijau));
            color: white;
            border-radius: 18px;
            padding: 55px 25px;
        }

        .footer {
            background: var(--hijau-gelap);
            color: #cbd5e1;
            font-size: 13px;
        }

        .footer h5 {
            color: white;
            font-weight: 700;
            font-size: 16px;
        }

        .footer a {
            color: #cbd5e1;
            text-decoration: none;
        }

        .footer a:hover {
            color: #86efac;
        }

        @media (max-width: 768px) {
            .hero {
                padding: 75px 0;
            }

            .hero h1 {
                font-size: 32px;
            }

            .profile-box {
                padding: 25px;
            }

            .info-strip {
                margin-top: 20px;
            }
        }
    </style>
</head>

<body>

<!-- Informasi Atas -->
<div class="topbar d-none d-lg-block">
    <div class="container d-flex justify-content-between">
        <div>
            <i class="bi bi-geo-alt-fill text-success"></i>
            Desa Gemuruh, Padamara, Purbalingga
        </div>

        <div>
            <i class="bi bi-moon-stars-fill text-success"></i>
            Pondok Pesantren Sunan Gringsing
        </div>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <img src="assets/img/logo_ponpes.jpeg"
                alt="Logo Pondok Pesantren Sunan Gringsing"
                style="width: 55px; height: 55px; object-fit: contain;">

            <div>
                <span class="d-block">PONPES SUNAN GRINGSING</span>
                <small class="d-block text-secondary" style="font-size: 11px;">
                    PURBALINGGA JAWA TENGAH
                </small>
            </div>
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">

                <li class="nav-item">
                    <a class="nav-link" href="#beranda">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#profil">Profil Pondok</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#layanan">Layanan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#jadwal">Kegiatan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#alur">Alur Pendaftaran</a>
                </li>

                <li class="nav-item ms-lg-2">
                    <a href="auth/login.php" class="btn btn-outline-hijau btn-sm">
                        Login
                    </a>
                </li>

                <li class="nav-item">
                    <?php if ($psb_dibuka): ?>

                        <a href="auth/register.php" class="btn btn-hijau btn-sm">
                            Daftar Sekarang
                        </a>

                    <?php else: ?>

                        <button type="button" class="btn btn-secondary btn-sm" disabled>
                            <i class="bi bi-lock me-1"></i>
                            Pendaftaran Ditutup
                        </button>

                    <?php endif; ?>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero" id="beranda">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">

                <span class="hero-label">
                    <i class="bi bi-moon-stars-fill me-2"></i>
                    Pondok Pesantren Sunan Gringsing
                </span>

                <h1 class="mb-4">
                    Membangun Generasi Berilmu dan Berakhlakul Karimah
                </h1>

                <p class="mb-4">
                    Ahlan Wasahlan di SIRESPON, Sistem Informasi
                    Registrasi Pondok Pesantren Sunan Gringsing.
                    Daftarkan diri Anda dan dapatkan informasi
                    pendaftaran serta kegiatan pesantren secara online.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <?php if ($psb_dibuka): ?>

                        <a href="auth/register.php" class="btn btn-light px-4 py-3 fw-bold">
                            Daftar Santri
                            <i class="bi bi-arrow-right ms-2"></i>
                        </a>

                    <?php else: ?>

                        <button type="button" class="btn btn-secondary px-4 py-3 fw-bold" disabled>
                            <i class="bi bi-lock me-2"></i>
                            Pendaftaran Ditutup
                        </button>

                    <?php endif; ?>

                    <a href="#profil" class="btn btn-outline-light px-4 py-3">
                        Mengenal Pondok
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Informasi Singkat -->
<section class="info-strip">
    <div class="container">
        <div class="row g-3">

            <div class="col-md-4">
                <div class="info-item">
                    <i class="bi bi-book"></i>
                    <h6 class="fw-bold mt-2 mb-1">Pendidikan Keislaman</h6>
                    <small class="text-secondary">Pembelajaran agama dan kitab</small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-item">
                    <i class="bi bi-people"></i>
                    <h6 class="fw-bold mt-2 mb-1">Pembinaan Santri</h6>
                    <small class="text-secondary">Pembentukan akhlak dan karakter</small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-item">
                    <i class="bi bi-laptop"></i>
                    <h6 class="fw-bold mt-2 mb-1">Pendaftaran Online</h6>
                    <small class="text-secondary">Pendaftaran melalui SIRESPON</small>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Profil Pondok -->
<section class="py-5 my-4" id="profil">
    <div class="container py-4">

        <div class="row align-items-center g-4">

            <div class="col-lg-5">
                <div class="profile-box">

                    <span class="section-label">Profil Pesantren</span>

                    <h2 class="section-title mt-2 mb-3">
                        Pondok Pesantren Sunan Gringsing
                    </h2>

                    <p>
                        Pondok Pesantren Sunan Gringsing merupakan
                        lembaga pendidikan Islam yang berpegang pada
                        tradisi Ahlussunnah wal Jama'ah.
                    </p>

                    <p class="mb-0">
                        Pesantren mengembangkan pendidikan keagamaan,
                        pembelajaran kitab, serta pembinaan akhlak
                        bagi para santri.
                    </p>

                </div>
            </div>

            <div class="col-lg-7">

                <span class="section-label">Mengenal Lebih Dekat</span>

                <h2 class="section-title mt-2 mb-3">
                    Sejarah dan Identitas Pondok
                </h2>

                <p>
                    Pondok Pesantren Sunan Gringsing didirikan dan
                    diasuh oleh Almaghfurlah Romo K.H. Drs. Muhammad
                    Rohidin, M.Si.
                </p>

                <p>
                    Saat ini, estafet kepengurusan dan kesinambungan
                    pesantren diteruskan oleh keluarga ndalem.
                </p>

                <p>
                    Pesantren berpegang pada tradisi keagamaan
                    Ahlussunnah wal Jama'ah (Aswaja) berhaluan
                    Nahdlatul Ulama (NU).
                </p>

                <div class="d-flex gap-3 mt-4">
                    <i class="bi bi-geo-alt-fill text-success fs-4"></i>
                    <div>
                        <strong>Alamat Pondok</strong>
                        <p class="text-secondary mb-0">
                            Jalan Raya Dusun III, Desa Gemuruh,
                            Kecamatan Padamara, Kabupaten Purbalingga,
                            Jawa Tengah 53372.
                        </p>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

<!-- Layanan -->
<section class="py-5 bg-light" id="layanan">
    <div class="container py-4">

        <div class="text-center mb-5">
            <span class="section-label">Layanan SIRESPON</span>
            <h2 class="section-title mt-2">Layanan Informasi Pesantren</h2>
            <p class="section-desc">
                SIRESPON membantu calon santri dan santri memperoleh
                informasi serta mengelola pendaftaran secara online.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <h5 class="fw-bold">Pendaftaran Online</h5>
                    <p class="text-secondary mb-0">
                        Calon santri dapat mengisi formulir pendaftaran
                        melalui sistem.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-clipboard-check"></i>
                    </div>
                    <h5 class="fw-bold">Status Pendaftaran</h5>
                    <p class="text-secondary mb-0">
                        Pantau proses verifikasi dan hasil pendaftaran
                        melalui akun masing-masing.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-megaphone"></i>
                    </div>
                    <h5 class="fw-bold">Pengumuman</h5>
                    <p class="text-secondary mb-0">
                        Dapatkan informasi dan pengumuman terbaru
                        dari pengurus pondok.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-calendar-week"></i>
                    </div>
                    <h5 class="fw-bold">Jadwal Kegiatan</h5>
                    <p class="text-secondary mb-0">
                        Lihat jadwal pengajian dan kegiatan
                        pesantren melalui sistem.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Jenis Santri -->
<section class="py-5" id="jenis-santri">
    <div class="container py-4">

        <div class="text-center mb-5">
            <span class="section-label">Penerimaan Santri</span>
            <h2 class="section-title mt-2">Jenis Santri</h2>
            <p class="section-desc">
                Pondok Pesantren Sunan Gringsing menerima santri
                dengan dua jenis pilihan.
            </p>
        </div>

        <div class="row g-4 justify-content-center">

            <div class="col-md-5">
                <div class="type-card">
                    <i class="bi bi-house-heart"></i>
                    <h4 class="fw-bold mt-3">Santri Mukim</h4>
                    <p class="text-secondary">
                        Santri yang tinggal dan menetap di lingkungan
                        pondok pesantren untuk mengikuti kegiatan
                        pendidikan dan pembinaan.
                    </p>
                </div>
            </div>

            <div class="col-md-5">
                <div class="type-card">
                    <i class="bi bi-building"></i>
                    <h4 class="fw-bold mt-3">Santri Kalong</h4>
                    <p class="text-secondary">
                        Santri yang mengikuti kegiatan pesantren
                        tanpa menetap atau tinggal di asrama pondok.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Jadwal Kegiatan -->
<section class="py-5 bg-light" id="jadwal">
    <div class="container py-4">

        <div class="text-center mb-5">
            <span class="section-label">Aktivitas Pesantren</span>
            <h2 class="section-title mt-2">Jadwal Kegiatan</h2>
            <p class="section-desc">
                Informasi jadwal pengajian dan kegiatan yang
                dikelola oleh pengurus pondok.
            </p>
        </div>

        <div class="row g-4">

            <?php if (!empty($data_jadwal)): ?>

                <?php foreach ($data_jadwal as $jadwal): ?>

                    <div class="col-md-6 col-lg-4">
                        <div class="schedule-card">

                            <span class="schedule-day">
                                <?= e($jadwal["hari"]) ?>
                            </span>

                            <h5 class="fw-bold mt-3">
                                <?= e($jadwal["nama_kegiatan"]) ?>
                            </h5>

                            <p class="text-secondary small mb-2">
                                <i class="bi bi-person text-success"></i>
                                <?= e($jadwal["nama_pengajar"]) ?>
                            </p>

                            <p class="text-secondary small mb-2">
                                <i class="bi bi-clock text-success"></i>
                                <?= e(substr($jadwal["jam_mulai"], 0, 5)) ?>
                                -
                                <?= e(substr($jadwal["jam_selesai"], 0, 5)) ?>
                            </p>

                            <p class="text-secondary small mb-0">
                                <i class="bi bi-geo-alt text-success"></i>
                                <?= e($jadwal["lokasi"]) ?>
                            </p>

                        </div>
                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12 text-center">
                    <div class="bg-white rounded-3 p-4 border">
                        <i class="bi bi-calendar-x fs-1 text-success"></i>
                        <p class="text-secondary mt-2 mb-0">
                            Belum ada jadwal kegiatan yang dipublikasikan.
                        </p>
                    </div>
                </div>

            <?php endif; ?>

        </div>
    </div>
</section>

<!-- Pengumuman -->
<section class="py-5" id="pengumuman">
    <div class="container py-4">

        <div class="text-center mb-5">
            <span class="section-label">Informasi Terbaru</span>
            <h2 class="section-title mt-2">Pengumuman Pesantren</h2>
            <p class="section-desc">
                Informasi terbaru dari pengurus Pondok Pesantren
                Sunan Gringsing.
            </p>
        </div>

        <div class="row g-4">

            <?php if (!empty($data_pengumuman)): ?>

                <?php foreach ($data_pengumuman as $pengumuman): ?>

                    <div class="col-md-4">
                        <div class="announcement-card">

                            <div class="feature-icon">
                                <i class="bi bi-megaphone"></i>
                            </div>

                            <h5 class="fw-bold">
                                <?= e($pengumuman["judul"]) ?>
                            </h5>

                            <p class="text-secondary small">
                                <?= e(date(
                                    "d-m-Y",
                                    strtotime($pengumuman["tanggal_publikasi"])
                                )) ?>
                            </p>

                            <p class="text-secondary">
                                <?= nl2br(e(mb_strimwidth(
                                    $pengumuman["isi"],
                                    0,
                                    150,
                                    "..."
                                ))) ?>
                            </p>

                        </div>
                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12 text-center">
                    <p class="text-secondary">
                        Belum ada pengumuman yang dipublikasikan.
                    </p>
                </div>

            <?php endif; ?>

        </div>
    </div>
</section>

<!-- Alur Pendaftaran -->
<section class="py-5 bg-light" id="alur">
    <div class="container py-4">

        <div class="text-center mb-5">
            <span class="section-label">Langkah Pendaftaran</span>
            <h2 class="section-title mt-2">Alur Pendaftaran Santri</h2>
            <p class="section-desc">
                Ikuti tahapan pendaftaran melalui SIRESPON.
            </p>
        </div>

        <div class="row g-4 text-center">

            <div class="col-md-3">
                <div class="p-4 bg-white rounded-4 h-100">
                    <div class="step-number">1</div>
                    <h5 class="fw-bold">Buat Akun</h5>
                    <p class="text-secondary small">
                        Daftarkan akun menggunakan nama, email,
                        nomor telepon, dan password.
                    </p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-4 bg-white rounded-4 h-100">
                    <div class="step-number">2</div>
                    <h5 class="fw-bold">Isi Formulir</h5>
                    <p class="text-secondary small">
                        Lengkapi formulir pendaftaran dengan
                        data yang benar.
                    </p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-4 bg-white rounded-4 h-100">
                    <div class="step-number">3</div>
                    <h5 class="fw-bold">Verifikasi</h5>
                    <p class="text-secondary small">
                        Pengurus memeriksa data pendaftaran
                        yang sudah dikirim.
                    </p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-4 bg-white rounded-4 h-100">
                    <div class="step-number">4</div>
                    <h5 class="fw-bold">Hasil Pendaftaran</h5>
                    <p class="text-secondary small">
                        Lihat hasil verifikasi melalui
                        dashboard akun Anda.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5">
    <div class="container">
        <div class="cta text-center">

            <h2 class="fw-bold mb-3">
                Bergabung Bersama Pondok Pesantren Sunan Gringsing
            </h2>

            <p class="mb-4">
                Mulai proses pendaftaran Anda melalui SIRESPON.
            </p>

            <?php if ($psb_dibuka): ?>

                <a href="auth/register.php" class="btn btn-light px-4 py-3 fw-bold">
                    Daftar Sekarang
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>

            <?php else: ?>

                <button type="button" class="btn btn-secondary px-4 py-3 fw-bold" disabled>
                    <i class="bi bi-lock me-2"></i>
                    Pendaftaran Ditutup
                </button>

            <?php endif; ?>

        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer pt-5 pb-3">
    <div class="container">

        <div class="row g-4">

            <div class="col-lg-5">
                <h5 class="d-flex align-items-center gap-2">
                    <img src="assets/img/logo_ponpes.jpeg"
                        alt="Logo Pondok Pesantren Sunan Gringsing"
                        style="width: 50px; height: 50px; object-fit: contain;">

                    Pondok Pesantren Sunan Gringsing
                </h5>

                <p class="mt-3">
                    Lembaga pendidikan Islam yang berpegang pada
                    tradisi Ahlussunnah wal Jama'ah dan pembinaan
                    akhlak santri di Desa Gemuruh, Padamara,
                    Kabupaten Purbalingga.
                </p>
            </div>

            <div class="col-md-6 col-lg-3">
                <h5>Navigasi</h5>

                <ul class="list-unstyled mt-3">
                    <li class="mb-2"><a href="#beranda">Beranda</a></li>
                    <li class="mb-2"><a href="#profil">Profil Pondok</a></li>
                    <li class="mb-2"><a href="#layanan">Layanan</a></li>
                    <li class="mb-2"><a href="#jadwal">Jadwal Kegiatan</a></li>
                    <li class="mb-2"><a href="#alur">Alur Pendaftaran</a></li>
                </ul>
            </div>

            <div class="col-md-6 col-lg-4">
                <h5>Kontak dan Lokasi</h5>

                <p class="d-flex align-items-start gap-2">
                    <i class="bi bi-geo-alt-fill text-success flex-shrink-0"></i>
                    <span><a href="https://maps.app.goo.gl/trJmepCYyPcezECj7?g_st=aw">
                        Jalan Raya Dusun III, Desa Gemuruh,
                        Kecamatan Padamara, Kabupaten Purbalingga,
                        Jawa Tengah 53372.</a>
                    </span>
                </p>

                <p>
                    <i class="bi bi-whatsapp text-success me-2"></i>
                    <a href="https://wa.me/6281226417133">
                    +62 812-2641-7133</a>
                </p>
            </div>

        </div>

        <hr class="border-secondary mt-2">

        <div class="text-center small">
            &copy; <?= date("Y") ?> SIRESPON.
            Pondok Pesantren Sunan Gringsing.
        </div>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>