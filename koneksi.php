<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$username = "xirpl2-7";
$password = "0091464864";
$database = "db_xirpl2-7_1";

$koneksi = mysqli_connect(hostname: $host, username: $username, password: $password, database: $database);

if (mysqli_connect_errno()) {
    die("Gagal terhubung ke mySQL: " . mysqli_connect_error());
}
?>
