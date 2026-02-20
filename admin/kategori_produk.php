<?php
// memulai session
session_start();

include '../koneksi.php';
// memanggil variabel navbarTitle untuk mengubah link navbar
$navKategori = "Kategori Produk";
// memanggil variabel navbarTitle untuk mengubah link navbar
$navData = "Data Produk";
// memanggil variabel navbarTitle untuk mengubah link navbar
$navAdmin = "Profile";
// memanggil variabel navbarLogout untuk mengubah link navbar
$navLogout = "Logout";
include '../header&footer/header_admin.php';

// cek apakah user sudah sesuai dengan levelnya jika tidak maka redirect ke halaman login
if ($_SESSION['role'] != 'admin') {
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


$query = "SELECT * FROM kategori";
$result = $conn->query($query);

// Inisialisasi variabel untuk menampung hasil pencarian
$search = '';

// Cek apakah form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil input pencarian
    $search = $_POST['search'];
}

// Inisialisasi query SQL
$sql = "SELECT * FROM kategori WHERE 1=1"; // Ambil semua data

// Jika ada input pencarian, tambahkan kondisi pada query
if (!empty($search)) {
    // Pastikan untuk menggunakan prepared statement dengan parameter yang benar
    $sql .= " AND (id = ? OR nama_kategori LIKE ?)";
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
    <h1 class="m-2">Data Kategori di Gudang</h1>
    <button onclick="document.location='tambah_kategori.php'" class="btn btn-warning ms-2 mb-2">Tambah Kategori</button>
    <table class="table">
        <thead>
            <tr class="text-center">
                <th>id</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <!-- memeriksa apakah ada data pada database untuk  ditampilkan -->
            <?php if ($result->num_rows > 0): ?>
            <!-- melakukan perulangan while untuk mengambil data dari setiap baris yang ada pada database -->
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr class="text-center align-middle ">
                <!-- menampilkan data dari setiap kolom yang ada pada database -->
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo strtoupper($row['nama_kategori']); ?></td>
                <td>
                    <!-- membuat button yang akan mengarahkan ke halaman edit.php dengan mengirimkan id barang yang akan diedit -->
                    <button onclick="document.location='edit_kategori.php?id=<?php echo $row['id']; ?>'"
                        class="btn btn-success me-1">Edit</button>
                    <button onclick="document.location='hapus_kategori.php?id=<?php echo $row['id']; ?>'"
                        class="btn btn-danger">Hapus</button>
                </td>
            </tr>
            <!-- menutup perulangan while -->
            <?php endwhile; ?>
            <?php else: ?>
            <tr>
                <td colspan="6" class="text-center">Tidak ada hasil ditemukan.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php
// Tutup statement dan koneksi
$stmt->close();
$conn->close();
?>
</body>

</html>