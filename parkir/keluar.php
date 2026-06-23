<?php
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login/index.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$jam_keluar = date('H:i:s');
mysqli_query($conn, "UPDATE parkir SET jam_keluar='$jam_keluar', status='Keluar' WHERE id_parkir=$id");
$_SESSION['msg'] = "Kendaraan berhasil dicatat keluar pada $jam_keluar.";
header("Location: index.php");
exit;
