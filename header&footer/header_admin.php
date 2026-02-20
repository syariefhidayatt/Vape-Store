<?php
// Ambil nama file halaman saat ini untuk halaman aktif
$current_page = basename($_SERVER['PHP_SELF']);

// Inisialisasi variabel untuk menampung hasil pencarian
$search = '';
// Mengambil nilai pencarian jika form disubmit
if(isset($_POST['submit'])) {
    $search = $_POST['search'];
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

    <!-- Link to CSS -->
    <!-- <link rel="stylesheet" href="assets/style_produk.css"> -->
    <!-- End of Link CSS -->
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
                <div class="offcanvas-body justify-content-between">
                    <ul class="navbar-nav justify-content-start flex-grow-0">
                        <!-- Manipulasi link navbar admin-->
                        <li class="nav-item">
                            <!-- untuk mendeteksi halaman aktif -->
                            <a class="nav-link <?php echo ($current_page == 'admin.php') ? 'active' : ''; ?>"
                                href="admin.php">
                                <!-- untuk memanipulasi link navbar -->
                                <?php echo isset($navAdmin) ? $navAdmin : ''; ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <!-- untuk mendeteksi halaman aktif -->
                            <a class="nav-link <?php echo ($current_page == 'kategori_produk.php') ? 'active' : ''; ?>"
                                href="kategori_produk.php">
                                <!-- untuk memanipulasi link navbar -->
                                <?php echo isset($navKategori) ? $navKategori : ''; ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <!-- untuk mendeteksi halaman aktif -->
                            <a class="nav-link <?php echo ($current_page == 'data_produk.php') ? 'active' : ''; ?>"
                                href="data_produk.php">
                                <!-- untuk memanipulasi link navbar -->
                                <?php echo isset($navData) ? $navData : ''; ?>
                            </a>
                        </li>
                        <!-- End Manipulasi link navbar admin-->
                    </ul>
                    <div class="d-flex justify-content-center w-50 me-5 ms-5 ">
                        <?php if ($current_page == 'data_produk.php' || $current_page == 'kategori_produk.php' || $current_page == 'index.php' || $current_page == 'produk.php' || $current_page == 'kategori.php') : ?>
                        <!-- jika halaman aktif data produk atau kategori produk maka akan menampilkan form pencarian -->
                        <form method="post" action="" class="d-flex w-100 me-5 " role="search">
                            <!-- untuk menampilkan nilai dari variabel search input  -->
                            <input class="form-control me-2 " type="search" name="search"
                                placeholder="Cari id/Nama Barang" aria-label="Search"
                                value="<?php echo htmlspecialchars($search); ?>">
                            <button type="submit" class="btn btn-outline-dark" name="submit"><i
                                    class="fas fa-search"></i></button>
                        </form>
                    </div>
                    <?php endif; ?>
                    <ul class="navbar-nav justify-content-end flex-grow-1">
                        <li class="nav-item ">
                            <!-- untuk mendeteksi halaman aktif -->
                            <a class="nav-link" href="../Logout.php">
                                <!-- untuk memanipulasi link navbar -->
                                <?php echo isset($navLogout) ? $navLogout : ''; ?><i
                                    class="fas fa-sign-out-alt ms-1"></i>
                            </a>
                        </li>
                    </ul>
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