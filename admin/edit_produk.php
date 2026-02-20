<?php
session_start();
include "../koneksi.php";
// mengambil id barang yang akan diedit
$id = $_GET["id"];
// mengambil data barang yang ada pada database berdasarkan id
$query = "SELECT * FROM inventory WHERE produk_id = $id";
// menyimpan data barang yang ada pada database ke dalam variabel data
$result = $conn->query($query);
$data = $result->fetch_assoc();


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
        $gambar_inventory = $data["gambar"]; // Gunakan gambar lama sebagai default
        
        if(isset($_FILES["gambar"]["tmp_name"][0]) && !empty($_FILES["gambar"]["tmp_name"][0])) {
            $tmp_name = $_FILES["gambar"]["tmp_name"][0];
            $gambar_name = basename($_FILES["gambar"]["name"][0]);
            $target_file = $target_dir . $gambar_name;
            
            if (move_uploaded_file($tmp_name, $target_file)) {
                $gambar_inventory = $target_file;
            } else {
                throw new Exception("Gagal mengunggah gambar utama");
            }
        }
        // Update data produk ke tabel inventory
        $query = "UPDATE inventory SET nama_barang=?, stock=?, harga=?, tanggal_masuk=?, kategori_id=?, deskripsi=?, gambar=? WHERE produk_id=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sisssssi", $nama_barang, $stock, $harga, $tanggal_masuk, $kategori_id, $deskripsi, $gambar_inventory, $id);
        if ($stmt->execute()) {
            // Proses upload gambar tambahan
            if(isset($_FILES["gambar"]["tmp_name"]) && count($_FILES["gambar"]["tmp_name"]) > 1) {
                // Hapus gambar lama dari tabel image
                $delete_query = "DELETE FROM image WHERE produk_id = ?";
                $delete_stmt = $conn->prepare($delete_query);
                $delete_stmt->bind_param("i", $id);
                $delete_stmt->execute();
                foreach ($_FILES["gambar"]["tmp_name"] as $key => $tmp_name) {
                    // Skip gambar pertama karena sudah digunakan di inventory
                    if($key === 0) continue;
                    
                    if(!empty($tmp_name)) {
                        $gambar_name = basename($_FILES["gambar"]["name"][$key]);
                        $target_file = $target_dir . $gambar_name;
                        if (move_uploaded_file($tmp_name, $target_file)) {
                            // Simpan data gambar ke tabel image
                            $gambar_query = "INSERT INTO image (produk_id, file_path) VALUES (?, ?)";
                            $gambar_stmt = $conn->prepare($gambar_query);
                            $gambar_stmt->bind_param("is", $id, $target_file);
                            $gambar_stmt->execute();
                        } else {
                            throw new Exception("Gagal mengunggah gambar: $gambar_name");
                        }
                    }
                }
            }
            // Commit transaksi jika semua berhasil
            $conn->commit();
            // Setel pesan notifikasi dalam session
            $_SESSION["message"] = "Data produk berhasil diupdate!";
            $_SESSION["message_type"] = "success";
            header("Location: data_produk.php");
            exit();
        } else {
            throw new Exception("Gagal mengupdate produk: " . $stmt->error);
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
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/admin.css">
</head>

<body>
    <section class="form-edit">
        <h1 class="text-center mt-2">Edit Produk</h1>
        <form method="POST" class="w-50" enctype="multipart/form-data">
            <label class="form-label">Nama Produk:</label>
            <input type="text" class="form-control" name="nama_barang" value="<?php echo $data["nama_barang"]; ?>"
                required><br>
            <label class="form-label">Stock:</label>
            <input type="number" class="form-control" name="stock" value="<?php echo $data["stock"]; ?>" required><br>
            <label class="form-label">Harga:</label>
            <input type="text" class="form-control" name="harga" value="<?php echo $data["harga"]; ?>" required><br>
            <label class="form-label">Tanggal Masuk:</label>
            <input type="date" class="form-control" name="tanggal_masuk" value="<?php echo $data["tanggal_masuk"]; ?>"
                required><br>
            <label>Kategori:</label>
            <select class="form-control" name="kategori_id" required>
                <?php
                    // Ambil semua kategori dari database
                    $kategori_query = "SELECT * FROM kategori";
                    $kategori_result = $conn->query($kategori_query);
                    while ($kategori = $kategori_result->fetch_assoc()) {
                        $selected = ($kategori["id"] == $data["kategori_id"]) ? "selected" : "";
                        echo "<option value='" . $kategori["id"] . "' " . $selected . ">" . $kategori["nama_kategori"] . "</option>";
                    }
                ?>
            </select><br> <label>Deskripsi Produk:</label>
            <textarea class="form-control" name="deskripsi" rows="5" wrap="hard"
                required><?php echo $data["deskripsi"]; ?></textarea><br>
            <label>Gambar:</label>

            <input type="file" class="form-control" name="gambar[]" multiple><br>
            <img src="<?php echo $data["gambar"]; ?>" width="100"><br>
            <button type="submit" class="btn btn-success mt-3 align-content-end">Update</button>
            <a href="data_produk.php" class="btn btn-danger mt-3 align-content-end">Batal</a>
        </form>
    </section>
</body>

</html>