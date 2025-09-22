<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';

// kalau kolom Anda id_produk
$key = "id_produk"; 

if (!isset($_GET[$key])) {
    die("ID Produk tidak ditemukan.");
}

$id = intval($_GET[$key]);
$sql = "SELECT * FROM produk WHERE $key = $id";
$result = mysqli_query($koneksi, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Produk tidak ditemukan.");
}

$produk = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $harga = intval($_POST['harga']);
    $stok = intval($_POST['stok']);

    $update = "UPDATE produk SET nama_produk='$nama', harga=$harga, stok=$stok WHERE $key=$id";
    if (mysqli_query($koneksi, $update)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>