<?php
session_start();
include "../koneksi.php";

$id = $_GET["id"];
$query = "DELETE FROM kategori WHERE id = $id";
if ($conn->query($query)) {
    $_SESSION["message"] = "Data kategori berhasil dihapus!";
    $_SESSION["message_type"] = "success";
    header("Location: kategori_produk.php");
    exit();
} else {
    echo "Gagal menghapus barang: " . $conn->error;
}
?>