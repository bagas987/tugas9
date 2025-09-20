<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';
$id_produk = $_GET['id'];
$sql = "DELETE FROM produk WHERE id_produk = $id_produk";
if (mysqli_query($koneksi, $sql)) {
    header("Location: index.php");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
}
mysqli_close($koneksi);
?>