<?php
// memulai session untuk menyimpan data sesi pengguna
session_start();
// memanggil file koneksi
include "koneksi.php";

// memeriksa koneksi ke database
if ($conn->connect_error) {
    die("Koneksi Gagal: " . $conn->connect_error);
}

// memeriksa tombol login telah ditekan
if (isset($_POST["login"])) {
    // mengambil data dari form login
    $username = $_POST["username"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    // mencari data pengguna dari database
    $sql = "SELECT * FROM user WHERE username='$username'";
    $result = $conn->query($sql);

    // memastikan bahwa hanya ada satu baris yang cocok dengan kriteria pencarian
    if ($result->num_rows == 1) {
        // mengambil data pengguna sebagai array asosiatif
        $user = $result->fetch_assoc();
        // verifikasi password
        if (password_verify($_POST["password"], $user["password"])) {
            // menyimpan data pengguna ke dalam session
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];

            // jika role pengguna adalah admin, arahkan ke halaman admin
            if ($user["role"] == "admin") {
                header("Location: admin/admin.php");
                // jikaa role pengguna adalah user, arahkan ke halaman user
            } elseif ($user["role"] == "user") {
                header("Location: index.php");
            }
            
        } else {
            echo "<script>alert('Username atau Password salah!'); window.location='login.php';</script>";
        }
    } else {
        echo "<script>alert('User tidak ditemukan!'); window.location='login.php';</script>";
    }
}
?>