<?php
include "config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login/index.php");
    exit;
}

$pemilik  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pemilik"));
$kendaraan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kendaraan"));
$parkir   = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM parkir"));

$base_url    = "";
$active_menu = "dashboard";
$page_title  = "Dashboard";
$page_icon   = "fa-solid fa-gauge-high";

include "includes/header.php";
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fa-solid fa-users"></i>
        </div>
        <div class="stat-info">
            <div class="stat-label">Total Pemilik</div>
            <div class="stat-value"><?= $pemilik ?></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fa-solid fa-car"></i>
        </div>
        <div class="stat-info">
            <div class="stat-label">Total Kendaraan</div>
            <div class="stat-value"><?= $kendaraan ?></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon amber">
            <i class="fa-solid fa-square-parking"></i>
        </div>
        <div class="stat-info">
            <div class="stat-label">Total Parkir</div>
            <div class="stat-value"><?= $parkir ?></div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
