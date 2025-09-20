<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $sql = "INSERT INTO produk (nama_produk, harga, stok) VALUES ('$nama_produk', '$harga', '$stok')";
    if (mysqli_query($koneksi, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <style>
        body { font-family: Arial; background: #f8f9fa; padding: 20px; }
        .container { max-width: 400px; margin:auto; background:white; padding:20px; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1);}
        h2 { text-align:center; color:#333; }
        input, button { width:100%; padding:10px; margin:8px 0; border:1px solid #ddd; border-radius:5px; }
        button { background:#28a745; color:white; font-weight:bold; cursor:pointer; }
        a { display:block; text-align:center; margin-top:10px; text-decoration:none; color:#007bff; }
    </style>
</head>
<body>
    <div class="container">
        <h2>➕ Tambah Produk</h2>
        <form method="post">
            <input type="text" name="nama_produk" placeholder="Nama Produk" required>
            <input type="number" name="harga" placeholder="Harga" required>
            <input type="number" name="stok" placeholder="Stok" required>
            <button type="submit">Simpan</button>
        </form>
        <a href="index.php">⬅ Kembali</a>
    </div>
</body>
</html>
<?php mysqli_close($koneksi); ?>