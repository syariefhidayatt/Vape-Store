<?php
session_start();
include "../koneksi.php";


// memeriksa method yang digunakan pada form input
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // menyimpan data yang diinput pada form
    $nama_kategori = $_POST["nama_kategori"];

    // menambahkan data produk kedalam database
    $query = "INSERT INTO kategori (nama_kategori) VALUES ('$nama_kategori')";
    // jika berhasil maka akan diarahkan ke halaman kategori_produk.php
    if ($conn->query($query)) {
        $_SESSION["message"] = "Data kategori berhasil ditambahkan!";
        $_SESSION["message_type"] = "success";
        header("Location: kategori_produk.php");
        exit();
    } else {
        echo "Gagal menambah barang: " . $conn->error;
    }
}
// memanggil variabel navbarTitle untuk mengubah link navbar
$navKategori = "Kategori Produk";
// memanggil variabel navbarTitle untuk mengubah link navbar
$navData = "Data Produk";
// memanggil variabel navbarTitle untuk mengubah link navbar
$navAdmin = "Profile";
// memanggil variabel navbarLogout untuk mengubah link navbar
$navLogout = "Logout";
// memanggil file header.php untuk menampilkan header
include "../header&footer/header_admin.php";
?>

<!DOCTYPE html>
<html>

<head>
    <title>Tambah Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/admin.css">
</head>

<body>
    <section class="form-tambahkat">
        <h1 class=" text-center mt-3">Tambah Kategori</h1>
        <form method="POST" class="m-auto w-50">
            <label class="form-label">Nama Kategori:</label>
            <input type="text" class="form-control" name="nama_kategori" required><br>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="kategori_produk.php" class="btn btn-danger">Batal</a>
        </form>
    </section>
</body>

</html>