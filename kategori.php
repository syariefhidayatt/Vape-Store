<?php
session_start();
include 'koneksi.php';
$navUser = "Home";
$navProduk = "Produk";
$navKat = "Kategori";
$navProfil = "Profil";
$sql =  "SELECT * FROM inventory";
$result = $conn->query($sql);
// Inisialisasi variabel untuk menampung hasil pencarian
$search = isset($_GET['search']) ? $_GET['search'] : '';
// Cek apakah form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil input pencarian
    $search = $_POST["search"];
    // Redirect ke produk.php dengan parameter pencarian
    header("Location: produk.php?search=" . urlencode($search));
    exit();
}
if(isset($_GET['kategori'])) {
    $kategori_id = $_GET['kategori'];
    $sql_produk = "SELECT i.*, k.nama_kategori 
                FROM inventory i 
                JOIN kategori k ON i.kategori_id = k.id 
                WHERE i.kategori_id = ?";
    $stmt = $conn->prepare($sql_produk);
    $stmt->bind_param("i", $kategori_id);
    $stmt->execute();
    $result_produk = $stmt->get_result();
    
    include "header&footer/header_user.php";
    
    if($result_produk->num_rows > 0):
?>
<!-- link bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<!-- link icon bootstrap -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="assets/kategori.css">
<div class="container-fluid mt-4">
    <h2 class="text-left mb-4 fw-bold">
        <?php echo strtoupper($result_produk->fetch_assoc()['nama_kategori']); ?></h2>
    <div class="row row-cols-1 row-cols-md-5 g-4 mt-0">
        <?php
            $result_produk->data_seek(0);
            while($produk = $result_produk->fetch_assoc()):
        ?>
        <div class="col">
            <div class="card">
                <div class="card-image-container">
                    <img src="<?php echo htmlspecialchars($produk['gambar']); ?>"
                        class="card-img-top w-100 h-100 object-fit-cover"
                        alt="<?php echo strtoupper($produk['nama_barang']); ?>">
                </div>
                <div class="card-body">
                    <h5 class="card-title text-truncate" style="max-height: 3rem; overflow: hidden;">
                        <?php echo strtoupper($produk['nama_barang']); ?></h5>
                    <p class=" card-text">Rp. <?php echo number_format($produk['harga'], 0, ',', '.'); ?></p>
                    <div class="d-flex gap-2">
                        <a href="detail.php?id=<?php echo $produk['produk_id']; ?>"
                            class="btn btn-primary flex-grow-1">Lihat Detail</a>
                        <form action="tambah_keranjang.php" method="POST">
                            <input type="hidden" name="produk_id" value="<?php echo $produk['produk_id']; ?>">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-cart-plus-fill"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
            endwhile;
        ?>
    </div>
</div>
<?php
    else:
?>
<div class="container mt-4">
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        Tidak ada produk yang tersedia untuk kategori ini.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"
            onclick="window.location.href='index.php'"></button>
    </div>
</div>
<?php
    endif;
}
?>