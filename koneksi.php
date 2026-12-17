<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "bank_sampah";

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}

$koneksi->set_charset("utf8mb4");
