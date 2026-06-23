<?php
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../login/index.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);
mysqli_query($conn, "DELETE FROM parkir WHERE id_parkir=$id");
$_SESSION['msg'] = "Data parkir berhasil dihapus.";
header("Location: index.php");
exit;
