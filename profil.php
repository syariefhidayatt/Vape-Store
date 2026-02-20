<?php
// memulai session
session_start();
// memanggil koneksi database
include "koneksi.php";

$navUser = "Home";
$navProduk = "Produk";
$navKat = "Kategori";
// memanggil file header.php untuk menampilkan header
include "./header&footer/header_user.php";

// menyimpan data user yang sedang login
$username = $_SESSION["username"];
// mengambil data user dari database

$query = "SELECT * FROM user WHERE username='$username'";
// menjalankan query sql dan mengembalikan hasilnya lalu disimpan dalam variabel result
$result = $conn->query($query);
// mengambil satu baris data dari hasil query sql dan disimpan dalam variabel data
$data = $result->fetch_assoc();



// cek apakah user sudah login
if (!isset($_SESSION["username"])) {
    header("Location: ../login.php");
    exit();
}

// jika request method adalah post maka ambil data username,passwword dan role
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $email = $_POST["email"];
    $telp = $_POST["telp"];
    // mengakses variabel id dari data user yang sedang login
    $id = $data["id"];

    // cek jika semua field kosong
    if(empty($username) && empty($password) && empty($email) && empty($telp)) {
        echo "<script>alert('Tidak ada data yang diubah!');</script>";
    } else {
        // inisialisasi query awal
        $query = "UPDATE user SET ";
        $updates = array();
        // cek setiap field, tambahkan ke array updates jika tidak kosong
        if(!empty($username)) {
            $updates[] = "username='$username'";
        }
        if(!empty($password)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $updates[] = "password='$hashedPassword'";
        }
        if(!empty($email)) {
            $updates[] = "email='$email'";
        }
        if(!empty($telp)) {
            $updates[] = "telp='$telp'";
        }
        // gabungkan semua updates dengan koma
        $query .= implode(", ", $updates);

        $query .= " WHERE id=$id";
        // menjalankan query sql dan mengembalikan hasilnya
        if ($conn->query($query)) {
            // update session username jika username diubah
            if(!empty($username)) {
                $_SESSION["username"] = $username;
            }

            echo "<script>alert('Profile berhasil diupdate'); window.location='profil.php'; </script>";
            exit();
        } else {
            echo "<script>alert('Gagal update profile: " . $conn->error . "');</script>";
        }
    }
}?>
<!DOCTYPE html>
<html>

<head>

    <title>Profil User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/user.css">
</head>

<body>
    <section class="form-profile">
        <form method="POST" class="w-50 mt-3" enctype="multipart/form-data">
            <label for="Username">Username</label>

            <input type="text" class="form-control" name="username" placeholder="<?php echo $data['username']; ?>"><br>
            <label for="Password">Password</label>
            <input type="password" class="form-control" name="password" placeholder="Masukkan password baru"> <br>
            <label for="Email">Email</label>

            <input type="text" class="form-control" name="email" placeholder="<?php echo $data['email']; ?>"> <br>
            <label for="Telp">Telp</label>

            <input type="tel" class="form-control" name="telp" placeholder="<?php echo $data['telp']; ?>">
            <br>
            <button class="btn btn-success">Update</button>
        </form>
    </section>
</body>

</html>