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
    
    if ($result->num_rows > 0) {
        $produk = $result->fetch_assoc();
        $harga = $produk['harga'];
        $stock = $produk['stock'];
        $total = $harga * $jumlah;
        
        if ($stock < $jumlah) {


            echo "<script>alert('Stock tidak mencukupi! ');</script>";
            echo "<script>window.location.href='" . $_SERVER['HTTP_REFERER'] . "';</script>";
            exit();
        }
        
        // Cek apakah produk sudah ada di keranjang
        $sql_cart = "SELECT * FROM cart WHERE username = ? AND produk_id = ?";
        $stmt_cart = $conn->prepare($sql_cart);
        $stmt_cart->bind_param("si", $username, $produk_id);
        $stmt_cart->execute();
        $cart_result = $stmt_cart->get_result();
        
        if ($cart_result->num_rows > 0) {
            $cart_item = $cart_result->fetch_assoc();
            $new_jumlah = $cart_item['jumlah'] + $jumlah;
            
            if ($stock < $new_jumlah) {


                echo "<script>alert('Stock tidak mencukupi! ');</script>";
                echo "<script>window.location.href='" . $_SERVER['HTTP_REFERER'] . "';</script>";
                exit();
            }
            
            // Update jumlah jika produk sudah ada


            $sql_update = "UPDATE cart SET jumlah = jumlah + ?, total = total + ? WHERE username = ? AND produk_id = ?";
            $stmt_update = $conn->prepare($sql_update);


            $stmt_update->bind_param("idsi", $jumlah, $total, $username, $produk_id);
            $stmt_update->execute();
        } else {
            // Tambah produk baru ke keranjang


            $sql_insert = "INSERT INTO cart (username, produk_id, jumlah, total) VALUES (?, ?, ?, ?)";
            $stmt_insert = $conn->prepare($sql_insert);


            $stmt_insert->bind_param("siid", $username, $produk_id, $jumlah, $total);
            $stmt_insert->execute();
        }

        echo "<script>alert('Produk berhasil ditambahkan ke keranjang!');</script>";
        echo "<script>window.location.href='" . $_SERVER['HTTP_REFERER'] . "';</script>";
    } else {

        echo "<script>alert('Produk tidak ditemukan!');</script>";
        echo "<script>window.location.href='" . $_SERVER['HTTP_REFERER'] . "';</script>";
    }
}

exit();
?>