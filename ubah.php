<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';
$id_produk = $_GET['id'];
$sql = "SELECT * FROM produk WHERE id_produk = $id_produk";
$result = mysqli_query($koneksi, $sql);
$produk = mysqli_fetch_assoc($result);
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_produk = $_POST['id_produk'];
    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $sql_update = "UPDATE produk SET nama_produk='$nama_produk', harga='$harga', stok='$stok' WHERE id_produk=$id_produk";
    if (mysqli_query($koneksi, $sql_update)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $sql_update . "<br>" . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ubah Produk</title>
    <style>
        body { font-family: Arial; background:#f8f9fa; padding:20px; }
        .container { max-width:400px; margin:auto; background:white; padding:20px; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1);}
        h2 { text-align:center; }
        input, button { width:100%; padding:10px; margin:8px 0; border:1px solid #ddd; border-radius:5px; }
        button { background:#ffc107; color:black; font-weight:bold; cursor:pointer; }
        a { display:block; text-align:center; margin-top:10px; text-decoration:none; color:#007bff; }
    </style>
</head>
<body>
    <div class="container">
        <h2>✏ Ubah Produk</h2>
        <form method="post">
            <input type="text" name="nama_produk" value="<?php echo $produk['nama_produk']; ?>" required>
            <input type="number" name="harga" value="<?php echo $produk['harga']; ?>" required>
            <input type="number" name="stok" value="<?php echo $produk['stok']; ?>" required>
            <button type="submit">Update</button>
        </form>
        <a href="index.php">⬅ Kembali</a>
    </div>
</body>
</html>
<?php mysqli_close($koneksi); ?>