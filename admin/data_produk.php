<?php
// memulai session
session_start();
// memanggil file koneksi.php untuk melakukan koneksi ke database
include "../koneksi.php";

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

// cek apakah user sudah sesuai dengan levelnya jika tidak maka redirect ke halaman login
if ($_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit();
}

// Menampilkan notifikasi setelah berhasil menambahkan produk
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $message_type = $_SESSION['message_type'];
    echo "<div class='alert alert-$message_type alert-dismissible fade show' role='alert'>
            $message
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>
        <script>
            setTimeout(function() {
                document.querySelector('.alert').remove();
            }, 2000);
        </script>";
    // Hapus pesan setelah ditampilkan
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}

// Membuat query untuk mengambil data dari semua tabel inventory dan nama_kategori dari tabel kategori
$query = "SELECT i.*, k.nama_kategori FROM inventory i JOIN kategori k ON i.kategori_id = k.id";
// menjalankan query sql dan mengembalikan hasilnya lalu disimpan dalam variabel result
$result = $conn->query($query);

// Inisialisasi variabel untuk menampung hasil pencarian
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Cek apakah form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil input pencarian
    $search = $_POST["search"];
}

// Inisialisasi query SQL
$sql = "SELECT * FROM inventory WHERE 1=1"; // Ambil semua data

// Jika ada input pencarian, tambahkan kondisi pada query
if (!empty($search)) {
    // Pastikan untuk menggunakan prepared statement dengan parameter yang benar
    $sql .= " AND (produk_id = ? OR nama_barang LIKE ?)";
}

// Persiapkan statement
$stmt = $conn->prepare($sql);

// Jika ada input pencarian, bind parameter
if (!empty($search)) {
    $searchTerm = "%" . $search . "%"; // Wildcard untuk pencarian nama barang

    // Jika pencarian berisi id, kita dapat bind keduanya
    $stmt->bind_param("ss", $search, $searchTerm);
}

// Eksekusi statement
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Gudang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <h1 class="m-2">Data Produk di Gudang</h1>
    <button onclick="document.location='tambah_produk.php'" class="btn btn-warning ms-2 mb-2">Tambah Produk</button>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr class="text-center">
                    <th>id</th>
                    <th>Nama Produk</th>
                    <th>Stock</th>
                    <th>Harga</th>
                    <th>Tanggal Masuk</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr class="text-center align-middle">
                    <td><?php echo htmlspecialchars($row["produk_id"]); ?></td>
                    <td><?php echo strtoupper($row["nama_barang"],); ?></td>
                    <td><?php echo htmlspecialchars($row["stock"]); ?></td>
                    <td><?php echo "Rp " .number_format($row["harga"], 0, ",", "."); ?></td>
                    <td><?php echo date('d-M-Y', strtotime($row["tanggal_masuk"])); ?></td>
                    <td><img src="<?php echo $row["gambar"]; ?>" class="img-fluid" style="max-width: 100px;"
                            alt="Produk"></td>
                    <td>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <button onclick="document.location='edit_produk.php?id=<?php echo $row['produk_id']; ?>'"
                                class="btn btn-success">Edit</button>
                            <button onclick="document.location='hapus_produk.php?id=<?php echo $row['produk_id']; ?>'"
                                class="btn btn-danger">Hapus</button>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">Tidak ada hasil ditemukan.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
    // Tutup statement dan koneksi
    $stmt->close();
    $conn->close();
    ?>
</body>

</html>