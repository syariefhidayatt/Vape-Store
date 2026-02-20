<?php
session_start();
include "koneksi.php";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['produk_id'])) {
    if (!isset($_SESSION['username'])) {
        header("Location: login.php");
        exit();
    }
    $produk_id = $_POST['produk_id'];
    $jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 1;
    $username = $_SESSION['username'];
    
    // Cek apakah produk masih tersedia
    $sql_check = "SELECT * FROM inventory WHERE produk_id = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("i", $produk_id);
    $stmt_check->execute();
    $result = $stmt_check->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $stock = $row['stock'];
        $harga = $row['harga'];
        $total = $harga * $jumlah;
        
        if ($stock < $jumlah) {
            echo "<script>alert('Stock tidak mencukupi!');</script>";
            echo "<script>window.location.href='" . $_SERVER['HTTP_REFERER'] . "';</script>";
            exit();
        }
        // Kurangi stock di inventory
        $sql_update_stock = "UPDATE inventory SET stock = stock - ? WHERE produk_id = ?";
        $stmt_update_stock = $conn->prepare($sql_update_stock);
        $stmt_update_stock->bind_param("ii", $jumlah, $produk_id);
        $stmt_update_stock->execute();
        $cart_items[] = array(
            'produk_id' => $row['produk_id'],
            'nama_barang' => $row['nama_barang'],
            'harga' => $row['harga'],
            'jumlah' => $jumlah,
            'subtotal' => $total,
            'gambar' => $row['gambar']
        );
        
        $_SESSION['cart_items'] = $cart_items;
        $_SESSION['total_biaya'] = $total;
        $_SESSION['total_items'] = $jumlah;
        
        echo "<script>window.location.href='checkout.php';</script>";
    } else {
        echo "<script>alert('Produk tidak ditemukan!');</script>";
        echo "<script>window.location.href='" . $_SERVER['HTTP_REFERER'] . "';</script>";
    }
}
exit();
?>