<?php
session_start();
// Koneksi ke database
include "koneksi.php";

// Tangkap data dari form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = "user"; // Set role otomatis menjadi user
    $email = trim($_POST['email']);
    $telp = trim($_POST['telp']);
    $alamat = trim($_POST['alamat']);

    // Validasi sederhana
    if (!empty($username) && !empty($password) && !empty($email)) {
        // Cek apakah username sudah ada
        $check_sql = "SELECT username FROM user WHERE username = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $username);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        
        if ($result->num_rows > 0) {
            $_SESSION["message"] = "Username sudah digunakan!";
            $_SESSION["message_type"] = "danger";
            header("Location: register.php");
            exit();
        }
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        // Masukkan data ke database
        $sql = "INSERT INTO user (username, password, role, email, telp, alamat) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $username, $hashed_password, $role, $email, $telp, $alamat);
        if ($stmt->execute()) {
            $_SESSION["message"] = "Registrasi berhasil!";
            $_SESSION["message_type"] = "success";
            header("Location: register.php");
            exit();
        } else {
            $_SESSION["message"] = "Terjadi kesalahan saat registrasi!";
            $_SESSION["message_type"] = "danger";
            header("Location: register.php");
            exit();
        }
        $stmt->close();
    } else {
        $_SESSION["message"] = "Harap isi semua field yang wajib diisi!";
        $_SESSION["message_type"] = "danger";
        header("Location: register.php");
        exit();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/w.css">
</head>

<body>

</body>

</html>