<?php
$nama = $_SESSION['username'] ?? 'User';
$role = $_SESSION['role'] ?? '-';

$inisial = strtoupper(substr($nama, 0, 1));
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>TIKIM Imigrasi Kendari</title>

    <link rel="stylesheet" href="../public/assets/css/style.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-top">
            <div class="logo-group">
                <img src="../public/assets/img/logoimig.png" class="logo">
                <span class="logo-text">TIKIM Imigrasi Kendari</span>
            </div>
        </div>

        <!-- MENU -->
        <ul class="menu-list">
            <a href="index.php" class="menu-item <?= $active_page == 'dashboard' ? 'active' : '' ?>">
                <i class="fa-solid fa-gauge icon"></i>
                <span class="text">Dashboard</span>
            </a>

            <a href="script.php" class="menu-item <?= $active_page == 'script' ? 'active' : '' ?>">
                <i class="fa-solid fa-file-lines icon"></i>
                <span class="text">Script</span>
            </a>

            <a href="kalender.php" class="menu-item <?= $active_page == 'kalender' ? 'active' : '' ?>">
                <i class="fa-solid fa-calendar-days icon"></i>
                <span class="text">Kalender Peristiwa</span>
            </a>

            <a href="agenda.php" class="menu-item <?= $active_page == 'agenda' ? 'active' : '' ?>">
                <i class="fa-solid fa-list-check icon"></i>
                <span class="text">Agenda</span>
            </a>
        </ul>


        <!-- USER -->
        <div class="sidebar-user">
            <div class="user-circle"><?= $inisial ?></div>
            <div class="user-info">
                <p><?= htmlspecialchars($nama) ?></p>
                <small><?= ucfirst($role) ?></small>
            </div>
            <a href="logout.php" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i>
            </a>
        </div>
    </div>

    <button class="sidebar-toggle floating-toggle" id="sidebarToggle">
        <i class="fa-solid fa-bars"></i>
    </button>

    <!-- MAIN -->
    <div class="main">

        <!-- NAVBAR -->
        <div class="navbar-modern">
            <div class="navbar-left"></div>

            <div class="navbar-right">
                <!-- SLOT KANAN NAVBAR -->
                <?= $navbarRight ?? '' ?>
            </div>
        </div>

        <!-- CONTENT START -->
        <div class="content">