<?php
session_start();
include 'koneksi.php';
$navUser = "Home";
$navProduk = "Produk";
$navProfil = "Profil";
$sql =  "SELECT * FROM inventory";
$result = $conn->query($sql);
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
include 'header&footer/header_user.php';   
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
    <!-- link bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- link icon bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/produk.css">
</head>

<body>
    <div class="container-fluid mt-2">
        <div class=" row row-cols-1 row-cols-md-5 g-4 mt-0">
            <?php
                mysqli_data_seek($result, 0);
                if($result->num_rows > 0 ):
                    while($row = $result->fetch_assoc()):
                        $kategori_id = $row['kategori_id'];
                        $sql_kategori = "SELECT nama_kategori FROM kategori WHERE id = $kategori_id";
                        $result_kategori = $conn->query($sql_kategori);
                        $kategori = $result_kategori->fetch_assoc();
                ?>
            <div class="col">
                <div class="card">
                    <div class="card-image-container">
                        <img src="<?php echo $row["gambar"]; ?>" class="card-img-top w-100 h-100" alt="Product Image">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title text-truncate" style="max-height: 3rem; overflow: hidden;">
                            <?php echo strtoupper($row["nama_barang"]); ?></h5>
                        <p class="card-text"><small
                                class="text-body-secondary"><?php echo strtoupper($kategori["nama_kategori"]) ?>
                            </small></p>
                        <p class="card-text">Rp. <?php echo number_format($row["harga"], 0, ',', '.'); ?></p>
                        <div class="d-flex gap-2">
                            <a href="detail.php?id=<?php echo $row['produk_id']; ?>"
                                class="btn btn-primary flex-grow-1">Lihat Detail</a>
                            <form action="tambah_keranjang.php" method="POST">
                                <input type="hidden" name="produk_id" value="<?php echo $row['produk_id']; ?>">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-cart-plus-fill"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile;?>
            <?php else: ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Tidak ada data yang cocok.</strong> Periksa kembali kata kunci pencarian.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"
                    onclick="window.location.href='produk.php'"></button>
            </div>
        </div>
    </div> <?php endif;?>
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
</body>

</html>