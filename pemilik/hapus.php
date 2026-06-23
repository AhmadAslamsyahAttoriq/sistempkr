<?php
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login/index.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);
mysqli_query($conn, "DELETE FROM pemilik WHERE id_pemilik=$id");
$_SESSION['msg'] = "Data pemilik berhasil dihapus.";
header("Location: index.php");
exit;
