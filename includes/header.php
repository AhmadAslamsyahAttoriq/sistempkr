<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Parkir Kampus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?= $base_url ?>assets/css/style.css">
</head>
<body>

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="fa-solid fa-square-parking"></i>
        </div>
        <span class="brand-name">Parkir</span>
    </div>
    <nav class="sidebar-nav">
        <a href="<?= $base_url ?>index.php" class="<?= $active_menu === 'dashboard' ? 'active' : '' ?>">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>
        <a href="<?= $base_url ?>pemilik/index.php" class="<?= $active_menu === 'pemilik' ? 'active' : '' ?>">
            <i class="fa-solid fa-users"></i> Pemilik
        </a>
        <a href="<?= $base_url ?>kendaraan/index.php" class="<?= $active_menu === 'kendaraan' ? 'active' : '' ?>">
            <i class="fa-solid fa-car"></i> Kendaraan
        </a>
        <a href="<?= $base_url ?>parkir/index.php" class="<?= $active_menu === 'parkir' ? 'active' : '' ?>">
            <i class="fa-solid fa-square-parking"></i> Parkir
        </a>
        <a href="<?= $base_url ?>laporan/index.php" class="<?= $active_menu === 'laporan' ? 'active' : '' ?>">
            <i class="fa-solid fa-file-lines"></i> Laporan
        </a>
        <hr class="sidebar-divider">
        <a href="<?= $base_url ?>login/logout.php" class="nav-logout">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </nav>
</div>

<!-- MAIN -->
<div class="main">
    <div class="topbar">
        <div class="topbar-title">
            <i class="<?= $page_icon ?? 'fa-solid fa-gauge-high' ?>"></i>
            <?= $page_title ?? 'Dashboard' ?>
        </div>
        <div class="topbar-user">
            <i class="fa-solid fa-circle-user"></i>
            <?= $_SESSION['username'] ?? 'Admin' ?>
        </div>
    </div>
    <div class="content">
