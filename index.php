<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th {
            background: #007bff;
            color: white;
            padding: 10px;
        }
        td {
            padding: 8px;
            text-align: center;
        }
        tr:nth-child(even) {
            background: #f2f2f2;
        }
        a.btn {
            display: inline-block;
            padding: 6px 12px;
            margin: 2px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }
        .btn-add { background: #28a745; }
        .btn-edit { background: #ffc107; color: black; }
        .btn-del { background: #dc3545; }
    </style>
</head>
<body>
    <div class="container">
        <h2>📦 Daftar Produk</h2>
        <a href="tambah.php" class="btn btn-add">+ Tambah Produk</a>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM produk";
                $result = mysqli_query($koneksi, $sql);
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['id_produk'] . "</td>";
                        echo "<td>" . $row['nama_produk'] . "</td>";
                        echo "<td>Rp " . number_format($row['harga'],0,',','.') . "</td>";
                        echo "<td>" . $row['stok'] . "</td>";
                        echo "<td>
                                <a href='ubah.php?id=" . $row['id_produk'] . "' class='btn btn-edit'>✏ Ubah</a>
                                <a href='hapus.php?id=" . $row['id_produk'] . "' class='btn btn-del' onclick=\"return confirm('Yakin hapus produk ini?')\">🗑 Hapus</a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>Tidak ada produk.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php
mysqli_close($koneksi);
?>