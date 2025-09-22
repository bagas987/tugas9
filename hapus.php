<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';

$key = "id_produk"; // ganti "id" kalau tabel Anda pakainya id

if (!isset($_GET[$key])) {
    die("ID Produk tidak ditemukan.");
}

$id = intval($_GET[$key]);
$sql = "DELETE FROM produk WHERE $key=$id";

if (mysqli_query($koneksi, $sql)) {
    header("Location: index.php");
    exit();
} else {
    echo "Error: " . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>