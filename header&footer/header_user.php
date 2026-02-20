<?php
include "koneksi.php";
// Ambil nama file halaman saat ini untuk halaman aktif
$current_page = basename($_SERVER['PHP_SELF']);

// Inisialisasi variabel untuk menampung hasil pencarian
$search = '';
// Mengambil nilai pencarian jika form disubmit
if(isset($_POST['submit'])) {
    $search = $_POST['search'];
}
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $count_sql = "SELECT COUNT(*) as total FROM cart WHERE username = ?";
    $count_stmt = $conn->prepare($count_sql);
    $count_stmt->bind_param("s", $username);
    $count_stmt->execute();
    $count_result = $count_stmt->get_result();
    $count_row = $count_result->fetch_assoc();

    // Simpan ke dalam session
    $_SESSION['cart_count'] = $count_row['total'];

}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&family=Source+Code+Pro:ital,wght@0,200..900;1,200..900&display=swap"
        rel="stylesheet">
    <!-- End of fonts -->

    <title>Middle Vape</title>

    <!-- Link Logo Social -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <!-- End of link Logo Social -->

    <!-- Link to Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- End of Link Bootstrap CSS -->

</head>

<body>
    <nav class="navbar navbar-expand-md bg-body-tertiary sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php"><img src="../logo/logo1.png" alt="Middle Vape Logo"
                    height="50"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbarOffcanvasLg"
                aria-controls="navbarOffcanvasLg" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="offcanvas offcanvas-start" tabindex="-1" id="navbarOffcanvasLg"
                aria-labelledby="navbarOffcanvasLgLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Middle Vape</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav justify-content-start flex-grow-0">
                        <!-- Manipulasi link navbar user-->
                        <li class="nav-item">
                            <!-- untuk mendeteksi halaman aktif -->
                            <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>"
                                href="index.php">
                                <!-- untuk memanipulasi link navbar -->
                                <?php echo isset($navUser) ? $navUser : ''; ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <!-- untuk mendeteksi halaman aktif -->
                            <a class="nav-link <?php echo ($current_page == 'produk.php') ? 'active' : ''; ?>"
                                href="produk.php">
                                <!-- untuk memanipulasi link navbar -->
                                <?php echo isset($navProduk) ? $navProduk : ''; ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <!-- untuk mendeteksi halaman aktif -->
                            <a class="nav-link <?php echo ($current_page == 'kategori.php') ? 'active' : ''; ?>"
                                href="#Kategori">
                                <!-- untuk memanipulasi link navbar -->
                                <?php echo isset($navKat) ? $navKat : ''; ?>
                            </a>
                        </li>
                        <!-- End Manipulasi link navbar user-->
                    </ul>
                    <div class="d-flex justify-content-center w-50 me-5 ms-5 ">
                        <?php if ($current_page == 'data_produk.php' || $current_page == 'kategori_produk.php' || $current_page == 'index.php' || $current_page == 'produk.php' || $current_page == 'kategori.php' || $current_page == 'detail.php' ) : ?>
                        <!-- jika halaman aktif data produk atau kategori produk maka akan menampilkan form pencarian -->
                        <form method="post" action="" class="d-flex w-100 me-5" role="search">
                            <!-- untuk menampilkan nilai dari variabel search input  -->
                            <input class="form-control me-2 " type="search" name="search"
                                placeholder="Cari id/Nama Barang" aria-label="Search"
                                value="<?php echo htmlspecialchars($search); ?>">
                            <button type="submit" class="btn btn-outline-dark" name="submit"><i
                                    class="fas fa-search"></i></button>
                        </form>
                    </div>
                    <ul class="navbar-nav justify-content-end flex-grow-1">
                        <div class="d-flex gap-3">
                            <a href="keranjang.php" class="nav-link btn btn-success d-flex align-items-center gap-2">
                                <i class="bi bi-cart-fill" style="width: 15px; font-size: 20px;"></i>
                                <?php
                                if (isset($_SESSION['cart_count'])) {
                                    echo "<span class='cart-count'> " . $_SESSION['cart_count']. "</span>";
                                }
                                
                                ?>
                            </a>
                        </div>
                    </ul>
                    <?php if ($current_page == 'index.php') : ?>
                    <ul class="navbar-nav justify-content-end flex-grow-0">
                        <li class="nav-item">
                            <?php if(isset($_SESSION['username'])) : ?>
                            <a href="profil.php" class="nav-link btn btn-info d-flex align-items-center gap-2">
                                <?php echo isset($navProfil) ? $navProfil : 'Profil'; ?>
                                <i class="bi bi-person-circle ms-0" style="width: 15px; font-size: 20px;"></i>
                            </a>
                            <?php else : ?>
                            <a href="../register.php" class="nav-link btn btn-info d-flex align-items-center gap-2">
                                <?php echo isset($navRegist) ? $navRegist : ''; ?>
                                <i class="bi bi-person-circle ms-0" style="width: 15px; font-size: 20px;"></i>
                            </a>
                            <?php endif; ?>
                        </li>
                    </ul>
                    </ul>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
    </nav>


    <!-- Link to Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous">
    </script>
    <!-- End of Link to Bootstrap JS -->
</body>

</html>