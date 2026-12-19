<?php
$halaman_aktif = basename($_SERVER["PHP_SELF"]);

$daftar_judul = [
    "index.php" => "Dashboard Admin",
    "pendaftar.php" => "Data Pendaftar",
    "detail_pendaftar.php" => "Detail Pendaftar",
    "verifikasi_pendaftar.php" => "Verifikasi Pendaftar",
    "santri.php" => "Data Santri",
    "jadwal.php" => "Jadwal Pengajian",
    "absensi.php" => "Absensi Santri",
    "pengumuman.php" => "Pengumuman",
    "profil.php" => "Profil Admin"
];

$judul_halaman = $daftar_judul[$halaman_aktif] ?? "Admin";

$nama_admin = htmlspecialchars(
    $_SESSION["nama_lengkap"] ?? "Admin",
    ENT_QUOTES,
    "UTF-8"
);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= $judul_halaman ?> | SIRESPON</title>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <!-- OverlayScrollbars -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css">

    <!-- AdminLTE 4 -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/admin-lte@4.10.5/dist/css/adminlte.min.css">

    <!-- CSS SIRESPON -->
    <link rel="stylesheet"
        href="../assets/css/tema.css?v=<?= filemtime(__DIR__ . '/../assets/css/tema.css') ?>">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- NAVBAR -->
    <nav class="app-header navbar navbar-expand bg-body">

        <div class="container-fluid">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link"
                        data-lte-toggle="sidebar"
                        href="#">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">

                <li class="nav-item dropdown">

                    <a href="#"
                        class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">

                        <span class="d-none d-sm-inline">
                            Ahlan Wasahlan,
                            <strong><?= $nama_admin ?></strong>
                        </span>

                        <i class="bi bi-person-circle text-success fs-3"></i>

                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">

                        <li class="px-3 py-3 text-center">

                            <i class="bi bi-person-circle text-success fs-1"></i>

                            <div class="fw-bold mt-2">
                                <?= $nama_admin ?>
                            </div>

                            <small class="text-muted">
                                Administrator SIRESPON
                            </small>

                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <a href="profil.php" class="dropdown-item">
                                <i class="bi bi-person me-2"></i>
                                Profil Saya
                            </a>
                        </li>

                        <li>
                            <a href="../auth/logout.php"
                                class="dropdown-item text-danger"
                                onclick="return confirm('Yakin ingin keluar?')">

                                <i class="bi bi-box-arrow-right me-2"></i>
                                Logout

                            </a>
                        </li>

                    </ul>

                </li>

            </ul>

        </div>

    </nav>

    <!-- SIDEBAR -->
    <aside class="app-sidebar bg-dark shadow"
        data-bs-theme="dark">

        <div class="sidebar-brand">

            <a href="index.php" class="brand-link">

                <img src="../assets/img/logo_ponpes.jpeg"
                    alt="Logo Pondok Pesantren">

                <span class="brand-text fw-bold">
                    <span class="d-block">SIRESPON</span>
                    <small style="font-size: 14px; font-weight: normal;">
                        PPSG
                    </small>
                </span>

            </a>

        </div>

        <div class="sidebar-wrapper">

            <nav class="mt-2">

                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview">

                    <li class="nav-item">
                        <a href="index.php"
                            class="nav-link <?= $halaman_aktif == 'index.php' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">
                        MENU UTAMA
                    </li>

                    <li class="nav-item">
                        <a href="pendaftar.php"
                            class="nav-link <?= in_array($halaman_aktif, ['pendaftar.php', 'detail_pendaftar.php', 'verifikasi_pendaftar.php']) ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-person-plus"></i>
                            <p>Data Pendaftar</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="santri.php"
                            class="nav-link <?= $halaman_aktif == 'santri.php' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Data Santri</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="jadwal.php"
                            class="nav-link <?= $halaman_aktif == 'jadwal.php' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-calendar-week"></i>
                            <p>Jadwal Pengajian</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="absensi.php"
                            class="nav-link <?= $halaman_aktif == 'absensi.php' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-clipboard-check"></i>
                            <p>Absensi Santri</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="pengumuman.php"
                            class="nav-link <?= $halaman_aktif == 'pengumuman.php' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-megaphone"></i>
                            <p>Pengumuman</p>
                        </a>
                    </li>

                </ul>

            </nav>

        </div>

        <div class="admin-sidebar-logout">

            <a href="../auth/logout.php"
                title="Logout"
                aria-label="Logout"
                onclick="return confirm('Yakin ingin keluar?')">

                <i class="bi bi-box-arrow-right"></i>

            </a>

        </div>

    </aside>