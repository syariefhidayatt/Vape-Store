<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
if (isset($_SESSION['cart_items']) && !empty($_SESSION['cart_items'])) {
    foreach ($_SESSION['cart_items'] as $item) {
        $nama_barang = $item['nama_barang'];
        $jumlah = $item['jumlah'];
        $harga = $item['harga'];
        $subtotal = $harga * $jumlah;
        
        echo "<div class='mb-3'>";
        echo "Nama Barang: " . $nama_barang . "<br>";
        echo "Jumlah: " . $jumlah . "<br>";
        echo "Harga: Rp " . number_format($harga, 0, ',', '.') . "<br>";
        echo "Subtotal: Rp " . number_format($subtotal, 0, ',', '.') . "<br>";
        echo "</div>";
    }
    
    if (isset($_SESSION['total_biaya'])) {

        $total_biaya = $_SESSION['total_biaya'];
        echo "<div class='mb-3'><strong>Total Pembayaran: Rp " . number_format($total_biaya, 0, ',', '.') . "</strong></div>";
    }
} else {

    echo "<div class='alert alert-warning'>Keranjang belanja kosong</div>";
}
// Load file koneksi.php
include "koneksi.php";
// Validasi input
if (!isset($_POST['nama']) || !isset($_POST['telp']) || !isset($_POST['email']) || !isset($_POST['alamat'])) {
    echo "Data form tidak lengkap";
    exit();
}
$nama = htmlspecialchars($_POST['nama']);
$telp = htmlspecialchars($_POST['telp']);
$email = htmlspecialchars($_POST['email']);
$alamat = htmlspecialchars($_POST['alamat']);
$order_id = uniqid('');
$username = $_SESSION['username'];
$total = $_SESSION['total_biaya'];
// Gunakan prepared statement untuk insert
$stmt = $conn->prepare("INSERT INTO klien (nama, alamat, total, order_id, email, telp) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssdsss", $nama, $alamat, $total, $order_id, $email, $telp);
if (!$stmt->execute()) {
    echo "Error saat menyimpan data klien: " . $stmt->error;
    exit();
}
// Ambil data dari tabel `cart`
$sql = "SELECT c.produk_id, c.jumlah, i.stock 
        FROM cart c
        JOIN inventory i ON c.produk_id = i.produk_id 
        WHERE c.username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
// Begin transaction
$conn->begin_transaction();
try {
    while ($row = $result->fetch_assoc()) {
        $produk_id = $row['produk_id'];
        $jumlah_dibeli = $row['jumlah'];
        $stok_sekarang = $row['stock'];

        // Periksa apakah stok cukup
        if ($stok_sekarang >= $jumlah_dibeli) {
            // Kurangi stok di tabel `inventory`
            $stok_baru = $stok_sekarang - $jumlah_dibeli;
            $update_stok_sql = "UPDATE inventory SET stock = ? WHERE produk_id = ?";
            $update_stok_stmt = $conn->prepare($update_stok_sql);
            $update_stok_stmt->bind_param("ii", $stok_baru, $produk_id);
            $update_stok_stmt->execute();
        } else {
            throw new Exception("Stok untuk produk ID $produk_id tidak mencukupi.");
        }
    }
    // Hapus data dari `cart` setelah stok dikurangi
    $delete_cart_sql = "DELETE FROM cart WHERE username = ?";
    $delete_cart_stmt = $conn->prepare($delete_cart_sql);
    $delete_cart_stmt->bind_param("s", $username);
    $delete_cart_stmt->execute();
    // Commit transaction
    $conn->commit();
    // Unset cart session
    // unset($_SESSION['cart_items']);
    // unset($_SESSION['total_biaya']);
    header("location:./midtrans/examples/snap/checkout-process-simple-version.php?order_id=" . $order_id);
    exit();
} catch (Exception $e) {
    // Rollback transaction jika ada error
    $conn->rollback();
    echo "Error: " . $e->getMessage();
    exit();
}
?>