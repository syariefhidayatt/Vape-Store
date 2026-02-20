<?php
session_start();
include "../koneksi.php";

// mengambil id barang yang akan diedit
$id = $_GET["id"];
// mengambil data barang yang ada pada database berdasarkan id
$query = "SELECT * FROM kategori WHERE id = $id";
// menyimpan data barang yang ada pada database ke dalam variabel data
$result = $conn->query($query);
$data = $result->fetch_assoc();

// memeriksa method yang digunakan pada form input
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // menyimpan data yang diinput pada form
    $nama_kategori = $_POST["nama_kategori"];

    // melakukan update data sesuai dengan id barang yang akan diedit
    $query = "UPDATE kategori SET nama_kategori='$nama_kategori' WHERE id=$id";
    // jika berhasil maka akan diarahkan ke halaman data_produk.php
    if ($conn->query($query)) {
        $_SESSION["message"] = "Data kategori berhasil diupdate!";
        $_SESSION["message_type"] = "success";
        header("Location: kategori_produk.php");
        exit();
    } else {
        echo "Gagal mengedit barang: " . $conn->error;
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
    <title>Edit Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/admin.css">
</head>

<body>
    <section class="form-editkat">
        <h1 class=" text-center mt-3">Edit Kategori</h1>
        <form method="POST" class="w-50">
            <label class="form-label">Nama Kategori:</label>
            <!-- mengambil data dari database dan menampilkannya pada form -->
            <input type="text" class="form-control" name="nama_kategori" value="<?php echo $data["nama_kategori"]; ?>"
                required><br>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="kategori_produk.php" class="btn btn-danger">Batal</a>
        </form>
    </section>
</body>

</html>