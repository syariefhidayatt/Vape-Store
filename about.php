<?php
include "koneksi.php";
$navUser = "Home";
$navProduk = "Produk";
$navKat = "Kategori";
include "header&footer/header_user.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="/assets/about.css">
</head>

<body>
    <div class="about-container">
        <div class="about-header">
            <h1>Welcome to Middle Vapestore</h1>
            <p>Menyediakan Segala Jenis Kebutuhan Vape Kalian</p>
        </div>

        <div class="about-content">
            <div class="about-card">
                <i class="fas fa-award"></i>
                <h3>Premium Quality</h3>
                <p>Kami hanya menawarkan produk vaping dengan kualitas terbaik dari produsen tepercaya. Kepuasan Anda
                    dan keamanan adalah prioritas utama kami.</p>
                <p></p>
            </div>

            <div class="about-card">
                <i class="fas fa-users"></i>
                <h3>Expert Staff</h3>
                <p>Tim kami yang berpengetahuan luas selalu siap membantu Anda dalam menemukan produk yang sempurna dan
                    menjawab setiap pertanyaan yang mungkin Anda miliki.</p>
            </div>

            <div class="about-card">
                <i class="fas fa-box-open"></i>
                <h3>Wide Selection</h3>
                <p>Dari perangkat hingga cairan elektronik, kami menyediakan rangkaian produk yang lengkap untuk
                    memenuhi semua kebutuhan vaping Anda.
                </p>
            </div>
        </div>

        <div class="store-info">
            <h2>Visit Our Store</h2>
            <p>Rasakan produk kami secara langsung dan dapatkan saran ahli dari staf kami yang ramah.</p>

            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Jalan Raya Bogor No. 6</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <span>081292981227</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>middle@vapestore.com</span>
                </div>
            </div>
        </div>
    </div>
    <?php
    include "header&footer/footer.php";
    ?>
</body>

</html>