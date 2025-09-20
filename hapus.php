<?php
include 'koneksi.php';

// Pastikan ada parameter id
if (!isset($_GET['id'])) {
    die("ID Produk tidak ditemukan.");
}

$id_produk = intval($_GET['id']); // amankan biar angka

$sql = "DELETE FROM produk WHERE id_produk = $id_produk";

if (mysqli_query($koneksi, $sql)) {
    header("Location: index.php");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>