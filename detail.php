<?php
session_start();
include 'koneksi.php';
$navUser = "Home";
$navProduk = "Produk";
$navProfil = "Profil";
if(isset($_GET['id'])) {
    $produk_id = $_GET['id'];
    $sql = "SELECT i.*, k.nama_kategori 
            FROM inventory i 
            JOIN kategori k ON i.kategori_id = k.id 
            WHERE i.produk_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $produk_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    // Ambil semua gambar terkait produk dari tabel image
    $sql_images = "SELECT file_path FROM image WHERE produk_id = ?";
    $stmt_images = $conn->prepare($sql_images);
    $stmt_images->bind_param("i", $produk_id);
    $stmt_images->execute();
    $result_images = $stmt_images->get_result();
    $images = [];
    while ($row = $result_images->fetch_assoc()) {
        $images[] = $row['file_path'];
    }
} else {
    header("Location: produk.php");
    exit();
}



include 'header&footer/header_user.php';   

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $product['nama_barang']; ?> - Detail Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/detail.css">
</head>

<body>
    <div class="container mt-4">
        <div class="row">
            <!-- Gambar Produk -->
            <div class="col-md-4">
                <div class="card sticky-image">
                    <div id="carouselExampleIndicators" class="carousel slide">
                        <div class="carousel-indicators">
                            <?php 
                            $allImages = $images;
                            if ($product['gambar']) {
                                array_unshift($allImages, $product['gambar']);
                            }
                            foreach ($allImages as $index => $image): ?>
                            <button type="button" data-bs-target="#carouselExampleIndicators"
                                data-bs-slide-to="<?php echo $index; ?>"
                                class="<?php echo $index === 0 ? 'active' : ''; ?>"
                                aria-label="Slide <?php echo $index + 1; ?>"></button>
                            <?php endforeach; ?>
                        </div>
                        <div class="carousel-inner">
                            <?php foreach ($allImages as $index => $image): ?>
                            <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                <img src="<?php echo $image; ?>" class="d-block w-100"
                                    alt="<?php echo $product['nama_barang']; ?>"
                                    style="object-fit: cover; height: 400px;">
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
            <!-- Detail Produk -->
            <div class="col-md-4">
                <h2 class="mb-3"><?php echo strtoupper($product['nama_barang']); ?></h2>
                <h3 class="mb-4">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></h3>
                <div class=" mb-3">
                    <div class="border-top">
                        <h5 class="">Detail</h5>
                        <div class="row mb-2">
                            <div class="col-md-4">Kategori</div>
                            <div class="col-md-8"><?php echo strtoupper($product['nama_kategori']); ?></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-4">Stok</div>
                            <div class="col-md-8"><?php echo $product['stock']; ?> unit</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-4">Kondisi</div>
                            <div class="col-md-8">Baru</div>
                        </div>
                    </div>
                </div>
                <div class=" mb-3">
                    <div class="border-top">
                        <h5 class="">Deskripsi Produk</h5>
                        <p class=""><?php echo $product['deskripsi'] ?? 'Tidak ada deskripsi'; ?></p>
                    </div>
                </div>
            </div>
            <!-- Form Pembelian -->
            <div class="col-md-4">
                <form action="tambah_keranjang.php" method="POST">
                    <input type="hidden" name="nama_barang" value="<?php echo $product['nama_barang']; ?>">
                    <input type="hidden" name="harga" value="<?php echo $product['harga']; ?>">
                    <input type="hidden" name="produk_id" value="<?php echo $product['produk_id']; ?>">
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Jumlah</label>
                        <input type="number" class="form-control" id="quantity" name="jumlah" value="1" min="1"
                            max="<?php echo $product['stock']; ?>" oninput="updateTotal()">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Total Harga</label>
                        <h4 id="totalPrice">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></h4>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                        </button>
                        <button type="submit" name="buy_now" class="btn btn-success btn-lg" formaction="beli.php">
                            <i class="bi bi-wallet2"></i> Beli Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function changeImage(src) {
        document.getElementById('mainImage').src = src;
        // Update active thumbnail
        const thumbnails = document.getElementsByClassName('thumbnail');
        for (let thumb of thumbnails) {
            thumb.classList.remove('active');
            if (thumb.src === src) {
                thumb.classList.add('active');
            }
        }
    }

    function updateTotal() {
        const quantity = document.getElementById('quantity').value;
        const price = <?php echo $product['harga']; ?>;
        const total = quantity * price;
        document.getElementById('totalPrice').innerHTML = 'Rp ' + total.toLocaleString('id-ID');
    }
    </script>
</body>

</html>