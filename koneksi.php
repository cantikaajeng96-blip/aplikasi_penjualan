
<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "aplikasi_penjualan";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

echo "Koneksi Database Berhasil!";
?>
