<?php
session_start();
include "../koneksi.php";

// memeriksa method yang digunakan pada form input
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_barang = $_POST["nama_barang"];
    $stock = $_POST["stock"];
    $harga = $_POST["harga"];
    $tanggal_masuk = $_POST["tanggal_masuk"];
    $kategori_id = $_POST['kategori_id'];
    $deskripsi = $_POST['deskripsi'];
    // Mulai transaksi
    $conn->begin_transaction();
    try {
        // Proses upload gambar pertama untuk tabel inventory
        $target_dir = "../uploads/";
        $gambar_inventory = "";
        
        if(isset($_FILES["gambar"]["tmp_name"][0])) {
            $tmp_name = $_FILES["gambar"]["tmp_name"][0];
            $gambar_name = basename($_FILES["gambar"]["name"][0]);
            $target_file = $target_dir . $gambar_name;
            
            if (move_uploaded_file($tmp_name, $target_file)) {
                $gambar_inventory = $target_file;
            } else {
                throw new Exception("Gagal mengunggah gambar utama");
            }
        }
        // Simpan data produk ke tabel inventory
        $query = "INSERT INTO inventory (nama_barang, stock, harga, tanggal_masuk, kategori_id, deskripsi, gambar) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sisssss", $nama_barang, $stock, $harga, $tanggal_masuk, $kategori_id, $deskripsi, $gambar_inventory);
        if ($stmt->execute()) {
            // Ambil ID produk yang baru disimpan
            $produk_id = $stmt->insert_id;
            // Proses upload gambar tambahan
            foreach ($_FILES["gambar"]["tmp_name"] as $key => $tmp_name) {
                // Skip gambar pertama karena sudah digunakan di inventory
                if($key === 0) continue;
                
                $gambar_name = basename($_FILES["gambar"]["name"][$key]);
                $target_file = $target_dir . $gambar_name;
                if (move_uploaded_file($tmp_name, $target_file)) {
                    // Simpan data gambar ke tabel image
                    $gambar_query = "INSERT INTO image (produk_id, file_path) VALUES (?, ?)";
                    $gambar_stmt = $conn->prepare($gambar_query);
                    $gambar_stmt->bind_param("is", $produk_id, $target_file);
                    $gambar_stmt->execute();
                } else {
                    throw new Exception("Gagal mengunggah gambar: $gambar_name");
                }
            }
            // Commit transaksi jika semua berhasil
            $conn->commit();
            // Setel pesan notifikasi dalam session
            $_SESSION["message"] = "Data produk berhasil ditambahkan!";
            $_SESSION["message_type"] = "success";
            header("Location: data_produk.php");
            exit();
        } else {
            throw new Exception("Gagal menambah produk: " . $stmt->error);
        }
    } catch (Exception $e) {
        // Rollback transaksi jika terjadi kesalahan
        $conn->rollback();
        echo "Error: " . $e->getMessage();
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
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/admin.css">
</head>

<body>
    <section class="form-tambah">
        <h1 class=" text-center mt-3">Tambah Produk</h1>
        <form method="POST" class="w-50 " enctype="multipart/form-data">
            <label class="form-label">Nama Produk:</label>
            <input type="text" class="form-control" name="nama_barang" required><br>
            <label>stock:</label>
            <input type="number" class="form-control" name="stock" required><br>
            <label>Harga:</label>
            <input type="text" class="form-control" name="harga" required><br>
            <label>Tanggal Masuk:</label>
            <input type="date" class="form-control" name="tanggal_masuk" required><br>
            <label>Kategori:</label>
            <select class="form-control" name="kategori_id" required>
                <?php
                    // Ambil semua kategori dari database
                    $kategori_query = "SELECT * FROM kategori";
                    $kategori_result = $conn->query($kategori_query);
                    while ($kategori = $kategori_result->fetch_assoc()) {
                        echo "<option value='" .
                        $kategori["id"] .
                        "'>" .
                        $kategori["nama_kategori"] .
                        "</option>";
                    }
                    ?>
            </select><br>
            <label>Deskripsi Produk:</label>
            <textarea class="form-control" name="deskripsi" rows="5" required></textarea><br>
            <label>Gambar:</label>
            <input type="file" class="form-control" name="gambar[]" multiple required><br>
            <button type="submit" class="btn btn-success mt-2">Simpan</button>
            <a href="data_produk.php" class="btn btn-danger mt-2">Batal</a>
        </form>
    </section>

</body>

</html>