<?php
$host = 'localhost';
$user = 'root';
$password = ''; 
$database = 'db_personal'; 

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    // Catat kesalahan ke dalam log server
    error_log("Koneksi Gagal: " . mysqli_connect_error());

    // Tampilkan pesan umum kepada pengguna
    die("Tidak dapat terhubung ke database saat ini, silakan coba lagi nanti.");
}
?>