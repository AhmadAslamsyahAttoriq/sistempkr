<?php
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login/index.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);
mysqli_query($conn, "DELETE FROM kendaraan WHERE id_kendaraan=$id");
$_SESSION['msg'] = "Data kendaraan berhasil dihapus.";
header("Location: index.php");
exit;
