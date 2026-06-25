<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host   = "sql300.infinityfree.com";
$user   = "if0_42269459";
$pass   = "12345g15";
$db     = "if0_42269459_parkirkampus";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}