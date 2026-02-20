<?php
session_start();
include "../koneksi.php";

$id = $_GET["id"];

// Ambil data gambar berdasarkan ID produk
$query = "SELECT gambar FROM inventory WHERE produk_id='$id'";
$result = $conn->query($query);
$row = $result->fetch_assoc();

// Jika data produk ditemukan
if ($row) {
    // Path gambar yang akan dihapus
    $gambar_path = $row["gambar"];

    // Hapus file gambar dari folder uploads jika file ada
    if (file_exists($gambar_path)) {
        unlink($gambar_path); // Menghapus file gambar
    }
}

$query = "DELETE FROM inventory WHERE produk_id = $id";
if ($conn->query($query)) {
    $_SESSION["message"] = "Data produk berhasil dihapus!";
        $_SESSION["message_type"] = "success";
        header("Location: data_produk.php");
        exit();
} else {
    echo "Gagal menghapus barang: " . $conn->error;
}

?>