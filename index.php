<?php
session_start();
include "koneksi.php";
$navUser = "Home";
$navProduk = "Produk";
$navKat = "Kategori";
$navProfil = "Profil";
$navRegist = "Login";
$sql = "SELECT * FROM inventory ORDER BY produk_id DESC LIMIT 15";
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
include "header&footer/header_user.php";
?>
<!doctype html>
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
    <link rel="stylesheet" href="assets/index.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="floating-whatsapp">
        <a href="https://wa.me/+6287825125172" target="_blank">
            <i class="bi bi-whatsapp"></i>
        </a>
    </div>
    <div class="container-fluid mt-2">
        <!-- carousel -->
        <div id="carouselExample" class="carousel slide">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="logo/1 (1).jpeg" class="d-block w-100 h-100 object-fit-cover" alt="Inventory Image">
                </div>
                <div class="carousel-item">
                    <img src="logo/1 (2).jpeg" class="d-block w-100 h-100 object-fit-cover" alt="Inventory Image">
                </div>
                <div class="carousel-item">
                    <img src="logo/1 (3).jpeg" class="d-block w-100 h-100 object-fit-cover" alt="Inventory Image">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>

        <!-- kategori -->
        <div id="Kategori" class="d-flex justify-content-between align-items-center mt-5">
            <h1>Kategori</h1>
        </div>

        <div class="row row-cols-2 row-cols-md-5 g-4 mt-0">
            <?php
                $sql_all_kategori = "SELECT * FROM kategori";
                $result_all_kategori = $conn->query($sql_all_kategori);
                if($result_all_kategori->num_rows > 0):
                    while($kategori = $result_all_kategori->fetch_assoc()):
            ?>
            <div class="col">
                <a href="kategori.php?kategori=<?php echo $kategori['id']; ?>" class="text-decoration-none text-dark">
                    <div id="kategori" class="card">
                        <div class="card-body text-center">
                            <h5 class="card-title"><?php echo strtoupper($kategori["nama_kategori"]); ?></h5>
                            <p class="card-text">
                                <?php
                                    $kategori_id = $kategori['id'];
                                    $sql_count = "SELECT COUNT(*) as total FROM inventory WHERE kategori_id = $kategori_id";
                                    $result_count = $conn->query($sql_count);
                                    $count = $result_count->fetch_assoc();
                                    echo $count['total'] . " Produk";
                                ?>
                            </p>
                        </div>
                    </div>
                </a>
            </div>
            <?php
                    endwhile;
                endif;
            ?>
        </div>
        <!-- end kategori -->

        <!-- product -->
        <div class="d-flex justify-content-between align-items-center mt-5">
            <h1>Produk Terbaru</h1>
            <div class="d-flex gap-3">
                <a href="produk.php" id="lainnya" class="btn btn-primary d-flex align-items-center gap-2">
                    Produk Lainnya
                    <i class="bi bi-arrow-right-circle-fill" style="font-size: 2.5vh;"></i>
                </a>
            </div>
        </div>
        <div id="carouselProducts" class="carousel slide">
            <div class="carousel-inner">
                <?php
                    mysqli_data_seek($result, 0);
                    if($result->num_rows > 0):
                        $counter = 0;
                        $itemsPerSlide = 5;
                        $active = true;
                        while($counter < $result->num_rows):
                ?>
                <div class="carousel-item <?php echo $active ? 'active' : ''; ?>">
                    <div
                        class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-4 mt-0 mx-2 mx-md-5">
                        <?php
                            for($i = 0; $i < $itemsPerSlide && $row = $result->fetch_assoc(); $i++):
                                $kategori_id = $row['kategori_id'];
                                $sql_kategori = "SELECT nama_kategori FROM kategori WHERE id = $kategori_id";
                                $result_kategori = $conn->query($sql_kategori);
                                $kategori = $result_kategori->fetch_assoc();
                        ?>
                        <div class="col">
                            <div class="card h-100">
                                <div class="card-image-container">
                                    <img src="<?php echo $row["gambar"]; ?>" class="card-img-top w-100 h-100"
                                        alt="Product Image">
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title text-truncate" style="max-height: 3rem; overflow: hidden;">
                                        <?php echo strtoupper($row["nama_barang"]); ?></h5>
                                    <p class="card-text"><small
                                            class="text-body-secondary"><?php echo strtoupper($kategori["nama_kategori"]) ?></small>
                                    </p>
                                    <p class="card-text">Rp.
                                        <?php echo number_format($row["harga"], 0, ',', '.'); ?>
                                    </p>
                                    <div class="d-flex gap-2">
                                        <a href="detail.php?id=<?php echo $row['produk_id']; ?>"
                                            class="btn btn-primary flex-grow-1">Lihat Detail</a>
                                        <form action="tambah_keranjang.php" method="POST">
                                            <input type="hidden" name="produk_id"
                                                value="<?php echo $row['produk_id']; ?>">
                                            <button type="submit" class="btn btn-success">
                                                <i class="bi bi-cart-plus-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                            endfor;
                            $counter += $itemsPerSlide;
                            $active = false;
                        ?>
                    </div>
                </div>
                <?php
                        endwhile;
                    endif;
                ?>
            </div>
            <button class="carousel-control-prev w-auto ms-2 ms-md-4" type="button" data-bs-target="#carouselProducts"
                data-bs-slide="prev">
                <span id="carousel-produk" class="carousel-control-prev-icon bg-dark rounded-circle w-5 h-5 me-0"
                    aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next w-auto me-2 me-md-4" type="button" data-bs-target="#carouselProducts"
                data-bs-slide="next">
                <span id="carousel-produk" class="carousel-control-next-icon bg-dark rounded-circle w-5 h-5 ms-0"
                    aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
        <!-- end product -->
    </div>
    <?php
    include "header&footer/footer.php";
    ?>
    <script>
    // Menjalankan SweetAlert saat halaman selesai dimuat
    document.addEventListener("DOMContentLoaded", function() {
        if (!sessionStorage.getItem('ageVerificationShown')) {
            Swal.fire({
                title: "Are you over 18?",
                text: "You must be 18 years of age or older to view page. Please verify your age to enter.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#7066e0",
                cancelButtonColor: "#ff2800",
                confirmButtonText: "I Am 18 Or Older!",
                cancelButtonText: "I Am Under 18!"
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Happy Shopping!",
                        icon: "success"
                    });
                    sessionStorage.setItem('ageVerificationShown', 'true');
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    window.location.href = "https://www.google.com";
                }
            });
        }
    });
    </script>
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