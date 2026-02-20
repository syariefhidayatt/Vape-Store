<!DOCTYPE html>
<html>

<head>
    <title>Keranjang Belanja</title>
    <link rel="stylesheet" href="assets/keranjang.css">
</head>

<body>
    <?php
        session_start();
        include "koneksi.php";
        $navUser = "Home";
        $navProduk = "Produk";
        $navRegist = "Login";
        if (!isset($_SESSION['username'])) {
            header("Location: login.php");
            exit();
        }
        $username = $_SESSION['username'];
        
        if (isset($_SESSION['username'])) {
            $count_sql = "SELECT COUNT(*) as total FROM cart WHERE username = ?";
            $count_stmt = $conn->prepare($count_sql);
            $count_stmt->bind_param("s", $username);
            $count_stmt->execute();
            $count_result = $count_stmt->get_result();
            $count_row = $count_result->fetch_assoc();
            $_SESSION['cart_count'] = $count_row['total'];
        }
        if(isset($_POST['update'])) {
            $produk_id = $_POST['produk_id'];
            $jumlah = $_POST['jumlah'];
            
            $update_sql = "UPDATE cart SET jumlah = ? WHERE produk_id = ? AND username = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("iis", $jumlah, $produk_id, $username);
            $update_stmt->execute();
            
            header("Location: keranjang.php");
            exit();
        }
        if(isset($_POST['hapus'])) {
            $produk_id = $_POST['produk_id'];
            
            $delete_sql = "DELETE FROM cart WHERE produk_id = ? AND username = ?";
            $delete_stmt = $conn->prepare($delete_sql);
            $delete_stmt->bind_param("is", $produk_id, $username);
            $delete_stmt->execute();
            
            header("Location: keranjang.php");
            exit();
        }
        include "header&footer/header_user.php";
    ?>
    <div class="container">
        <h2>Keranjang Belanja</h2>
        <?php
        $sql = "SELECT c.*, i.nama_barang, i.harga, i.gambar 
                FROM cart c
                JOIN inventory i ON c.produk_id = i.produk_id 
                WHERE c.username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $total = 0;
            $total_items = 0;
            $cart_items = array();
            echo "<table border='1'>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>";
            while ($row = $result->fetch_assoc()) {
                $subtotal = $row['harga'] * $row['jumlah'];
                $total += $subtotal;
                $total_items += $row['jumlah'];
                $cart_items[] = array(
                    'produk_id' => $row['produk_id'],
                    'nama_barang' => $row['nama_barang'],
                    'harga' => $row['harga'],
                    'jumlah' => $row['jumlah'],
                    'subtotal' => $subtotal,
                    'gambar' => $row['gambar']
                );
                
                echo "<tr>
                        <td><img src='images/".$row['gambar']."' width='100'></td>
                        <td>".$row['nama_barang']."</td>
                        <td>Rp ".number_format($row['harga'], 0, ',', '.')."</td>
                        <td>
                            <form method='post' action='' style='display:inline;'>
                                <input type='hidden' name='produk_id' value='".$row['produk_id']."'>
                                <input type='number' name='jumlah' value='".$row['jumlah']."' min='1'>
                                <button type='submit' name='update'>Update</button>
                            </form>
                        </td>
                        <td>Rp ".number_format($subtotal, 0, ',', '.')."</td>
                        <td>
                            <form method='post' action='' style='display:inline;'>
                                <input type='hidden' name='produk_id' value='".$row['produk_id']."'>
                                <button type='submit' name='hapus' onclick='return confirm(\"Apakah Anda yakin ingin menghapus item ini?\")'>Hapus</button>
                            </form>
                        </td>
                    </tr>";
            }
            echo "<tr>
                    <td colspan='3' align='right'><strong>Total Items:</strong></td>
                    <td><strong>".$total_items." items</strong></td>
                    <td colspan='2'><strong>Rp ".number_format($total, 0, ',', '.')."</strong></td>
                </tr>
                </table>
                <br>
                <form method='post' action='checkout.php'>
                    <input type='hidden' name='total' value='".$total."'>
                    <button type='submit'>Checkout</button>
                </form>";
            
            $_SESSION['cart_items'] = $cart_items;
            $_SESSION['total_biaya'] = $total;
            $_SESSION['total_items'] = $total_items;
            
            $update_total_sql = "UPDATE cart SET total = ? WHERE username = ?";
            $update_total_stmt = $conn->prepare($update_total_sql);
            $update_total_stmt->bind_param("ds", $total, $username);
            $update_total_stmt->execute();
        } else {
            echo "<p>Keranjang belanja Anda kosong</p>";
        }
        ?>
    </div>
</body>

</html>