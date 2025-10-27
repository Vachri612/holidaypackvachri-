<?php
$host = "localhost";
$user = "root";   // sesuaikan user MySQL kamu
$pass = "";       // sesuaikan password MySQL kamu
$db   = "paket_liburan";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
