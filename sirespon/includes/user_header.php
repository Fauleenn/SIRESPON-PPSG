<?php
$halaman_aktif = basename($_SERVER["PHP_SELF"]);
$nama_user = $_SESSION["nama_lengkap"] ?? "Pengguna";

// Judul halaman otomatis
$daftar_judul = [
    "index.php" => "Dashboard User",
    "pendaftaran.php" => "Formulir Pendaftaran",
    "perbaiki_pendaftaran.php" => "Perbaikan Pendaftaran",
    "status_pendaftaran.php" => "Status Pendaftaran",
    "pengumuman.php" => "Pengumuman",
    "jadwal.php" => "Jadwal Kegiatan",
    "absensi.php" => "Absensi Santri",
    "profil.php" => "Profil"
];

$judul_halaman = $daftar_judul[$halaman_aktif] ?? "Halaman User";

// Menentukan menu aktif
if ($halaman_aktif == "pendaftaran.php") {
    $menu_aktif = "index";
} elseif ($halaman_aktif == "perbaiki_pendaftaran.php") {
    $menu_aktif = "status_pendaftaran";
} else {
    $menu_aktif = str_replace(".php", "", $halaman_aktif);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($judul_halaman) ?> | SIRESPON</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/tema.css">

    <style>
        body {
            background-color: #f4faf6;
            margin: 0;
        }

        /* Sidebar desktop */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #0b3825;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px 15px;
            color: white;
            z-index: 1030;
        }

        .sidebar .brand {
            font-size: 22px;
            font-weight: bold;
            padding: 10px 12px 25px;
            display: block;
            color: white;
            text-decoration: none;
        }

        .sidebar .menu-link {
            display: block;
            color: #d1fae5;
            text-decoration: none;
            padding: 11px 14px;
            margin-bottom: 5px;
            border-radius: 7px;
        }

        .sidebar .menu-link:hover,
        .sidebar .menu-link.active {
            background-color: white;
            color: #198754;
        }

        /* Area utama */
        .main-area {
            margin-left: 250px;
            min-height: 100vh;
        }

        /* Navbar */
        .top-navbar {
            background-color: white;
            min-height: 65px;
            padding: 12px 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        /* Tombol hamburger */
        .sidebar-toggle-btn {
            width: 40px;
            height: 40px;
            border: none;
            background: transparent;
            border-radius: 5px;
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 5px;
            cursor: pointer;
        }

        .sidebar-toggle-btn:hover {
            background-color: #eeeeee;
        }

        .sidebar-toggle-btn span {
            width: 23px;
            height: 2px;
            background-color: #333;
            border-radius: 2px;
        }

        /* Konten */
        .content-area {
            padding: 25px;
        }

        /* Sidebar HP */
        .sidebar-mobile {
            --bs-offcanvas-width: 250px;
            background-color: #0b3825;
            width: 250px !important;
            max-width: 75vw;
        }

        .sidebar-mobile .menu-link {
            display: block;
            color: #d1fae5;
            text-decoration: none;
            padding: 11px 14px;
            margin-bottom: 5px;
            border-radius: 7px;
        }

        .sidebar-mobile .menu-link:hover,
        .sidebar-mobile .menu-link.active {
            background-color: white;
            color: #198754;
        }

        /* Tablet dan HP */
        @media (max-width: 991.98px) {
            .sidebar-toggle-btn {
                display: inline-flex;
            }

            .sidebar-desktop {
                display: none;
            }

            .main-area {
                margin-left: 0;
            }

            .content-area {
                padding: 20px;
            }
        }

        @media (max-width: 575.98px) {
            .top-navbar {
                padding: 10px 12px;
            }

            .content-area {
                padding: 15px 12px;
            }

            .nama-user {
                font-size: 12px;
            }
        }

        /* Posisi tombol logout */
        .sidebar-desktop {
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar-mobile .offcanvas-body {
            display: flex;
            flex-direction: column;
        }

        .sidebar-logout {
            margin-top: auto;
            padding-top: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .sidebar-logout a {
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 25px;
            padding: 10px;
            border-radius: 7px;
            text-decoration: none;
            transition: 0.2s;
        }

        .sidebar-logout a:hover {
            background-color: rgba(255, 255, 255, 0.15);
            color: #ffffff;
        }

        @media (max-width: 991.98px) {
            .sidebar-desktop {
                display: none;
            }
        }

        .top-navbar .dropdown-menu .dropdown-logout,
        .top-navbar .dropdown-menu .dropdown-logout i,
        .top-navbar .dropdown-menu .dropdown-logout span {
            color: #dc3545 !important;
            visibility: visible !important;
            opacity: 1 !important;
        }

        .top-navbar .dropdown-menu .dropdown-logout:hover {
            background-color: #fce8e8;
        }

        .sidebar .menu-link i,
        .sidebar-mobile .menu-link i {
            display: inline-block;
            width: 20px;
            font-size: 16px;
            text-align: center;
        }
    </style>
</head>

<body>

<!-- Sidebar desktop -->
<aside class="sidebar sidebar-desktop">
    <a href="index.php" class="brand d-flex align-items-center gap-2">
        <img src="../assets/img/logo_ponpes.jpeg"
            alt="Logo Pondok"
            style="width: 45px; height: 45px; object-fit: contain;">

        <div>
            <span class="d-block">SIRESPON</span>
            <small style="font-size: 11px; font-weight: normal;">
                PONPES SUNAN GRINGSING
            </small>
        </div>
    </a>

    <div class="small text-uppercase text-white-50 mb-2 px-3">
        Menu Utama
    </div>

    <a href="index.php"
    class="menu-link <?= $menu_aktif == 'index' ? 'active' : '' ?>">
        <i class="bi bi-speedometer2 me-2"></i>
        Dashboard
    </a>

    <a href="jadwal.php"
    class="menu-link <?= $menu_aktif == 'jadwal' ? 'active' : '' ?>">
        <i class="bi bi-calendar-week me-2"></i>
        Jadwal Kegiatan
    </a>

    <a href="absensi.php"
    class="menu-link <?= $menu_aktif == 'absensi' ? 'active' : '' ?>">
        <i class="bi bi-clipboard-check me-2"></i>
        Absensi
    </a>

    <a href="pengumuman.php"
    class="menu-link <?= $menu_aktif == 'pengumuman' ? 'active' : '' ?>">
        <i class="bi bi-megaphone me-2"></i>
        Pengumuman
    </a>

    <a href="status_pendaftaran.php"
    class="menu-link <?= $menu_aktif == 'status_pendaftaran' ? 'active' : '' ?>">
        <i class="bi bi-file-earmark-check me-2"></i>
        Status Pendaftaran
    </a>

    <div class="sidebar-logout">
        <a href="../auth/logout.php"
        title="Logout"
        aria-label="Logout"
        onclick="return confirm('Yakin ingin keluar?')">

            <i class="bi bi-box-arrow-right"></i>

        </a>
    </div>
</aside>

<!-- Sidebar tablet dan HP -->
<div class="offcanvas offcanvas-start sidebar-mobile text-white"
     tabindex="-1"
     id="sidebarMobile">

    <div class="offcanvas-header">
        <div class="d-flex align-items-center gap-2">
            <img src="../assets/img/logo_ponpes.jpeg"
                alt="Logo Pondok"
                style="width: 40px; height: 40px; object-fit: contain;">

            <h5 class="offcanvas-title fw-bold mb-0">SIRESPON PPSG</h5>
        </div>

        <button type="button"
                class="btn-close btn-close-white"
                data-bs-dismiss="offcanvas"
                aria-label="Tutup">
        </button>
    </div>

    <div class="offcanvas-body">

        <div class="small text-uppercase text-white-50 mb-2">
            Menu Utama
        </div>

        <a href="index.php"
        class="menu-link <?= $menu_aktif == 'index' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2 me-2"></i>
            Dashboard
        </a>

        <a href="jadwal.php"
        class="menu-link <?= $menu_aktif == 'jadwal' ? 'active' : '' ?>">
            <i class="bi bi-calendar-week me-2"></i>
            Jadwal Kegiatan
        </a>

        <a href="absensi.php"
        class="menu-link <?= $menu_aktif == 'absensi' ? 'active' : '' ?>">
            <i class="bi bi-clipboard-check me-2"></i>
            Absensi
        </a>

        <a href="pengumuman.php"
        class="menu-link <?= $menu_aktif == 'pengumuman' ? 'active' : '' ?>">
            <i class="bi bi-megaphone me-2"></i>
            Pengumuman
        </a>

        <a href="status_pendaftaran.php"
        class="menu-link <?= $menu_aktif == 'status_pendaftaran' ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-check me-2"></i>
            Status Pendaftaran
        </a>

        <div class="sidebar-logout">

            <a href="../auth/logout.php"
            title="Logout"
            aria-label="Logout"
            onclick="return confirm('Yakin ingin keluar?')">

                <i class="bi bi-box-arrow-right"></i>

            </a>

        </div>

    </div>
</div>

<!-- Area utama -->
<div class="main-area">

    <!-- Navbar -->
    <nav class="top-navbar d-flex justify-content-between align-items-center">

        <div class="d-flex align-items-center gap-3">

            <button type="button"
                    class="sidebar-toggle-btn"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#sidebarMobile"
                    aria-label="Buka menu">

                <span></span>
                <span></span>
                <span></span>

            </button>

            <span class="fw-semibold">
                <?= htmlspecialchars($judul_halaman) ?>
            </span>

        </div>

        
<div class="dropdown">

    <button type="button"
        class="btn d-flex align-items-center gap-2 dropdown-toggle border-0"
        data-bs-toggle="dropdown"
        aria-expanded="false">

        <div class="text-end nama-user d-none d-sm-block">
            <span class="text-muted">Ahlan Wasahlan, </span>
            <strong><?= htmlspecialchars($nama_user) ?></strong>
        </div>

        <i class="bi bi-person-circle text-success fs-3"></i>

    </button>

    <ul class="dropdown-menu dropdown-menu-end shadow-sm">

        <li class="px-3 py-2 text-center">

            <i class="bi bi-person-circle text-success fs-1"></i>

            <div class="fw-bold mt-2">
                <?= htmlspecialchars($nama_user) ?>
            </div>

            <small class="text-muted">
                Pengguna SIRESPON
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
            class="dropdown-item dropdown-logout"
            onclick="return confirm('Yakin ingin keluar?')">

                <i class="bi bi-box-arrow-right me-2"></i>
                <span>Logout</span>

            </a>
        </li>

    </ul>

</div>


    </nav>

    <!-- Konten halaman -->
    <main class="content-area">