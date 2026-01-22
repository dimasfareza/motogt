<?php
session_start();
include '../config/koneksi.php';

// Cek Login Customer
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// --- LOGIKA HAPUS ITEM (Sesuai kolom keranjang_id) ---
if (isset($_GET['hapus'])) {
    $id_keranjang = $_GET['hapus'];
    // Hapus berdasarkan keranjang_id
    mysqli_query($koneksi, "DELETE FROM keranjang WHERE keranjang_id='$id_keranjang' AND user_id='$user_id'");
    echo "<script>alert('Barang dihapus dari keranjang!');window.location='keranjang.php';</script>";
}

// --- LOGIKA UPDATE QTY (Sesuai kolom keranjang_id) ---
if (isset($_POST['update'])) {
    $id_k = $_POST['keranjang_id']; // Tangkap ID
    $qty  = $_POST['qty'];
    
    if($qty > 0) {
        mysqli_query($koneksi, "UPDATE keranjang SET qty='$qty' WHERE keranjang_id='$id_k'");
    }
}

// --- AMBIL DATA KERANJANG JOIN PRODUK ---
// Kita ambil nama produk dan gambar dari tabel 'produk' agar selalu update
// Harga kita ambil dari tabel produk (p.harga) untuk memastikan harga terbaru saat checkout
$query = "SELECT k.*, p.nama_produk, p.gambar, p.harga AS harga_satuan 
          FROM keranjang k 
          JOIN produk p ON k.produk_id = p.produk_id 
          WHERE k.user_id = '$user_id' 
          ORDER BY k.created_at DESC";

$keranjang = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang - motoGT</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="dashboard">
    <div class="sidebar">
        <h2>motoGT</h2>
        <ul>
            <li><a href="produk.php">Produk</a></li>
            <li><a href="kategori.php">Kategori</a></li>
            <li><a href="keranjang.php" style="background-color: rgba(255,255,255,0.1); color: white;">Keranjang</a></li>
            <li><a href="pesanan.php">Pesanan Saya</a></li>
            <li class="logout"><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="admin-container">
            <h2 style="margin-bottom: 20px; color: #0b1d3a;">Keranjang Belanja</h2>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah (Qty)</th>
                        <th>Subtotal</th>
                        <th>Edit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $grand_total = 0;
                    if(mysqli_num_rows($keranjang) > 0) {
                        while ($row = mysqli_fetch_assoc($keranjang)) { 
                            $subtotal = $row['harga_satuan'] * $row['qty'];
                            $grand_total += $subtotal;
                    ?>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <img src="../uploads/<?= $row['gambar'] ?>" width="50" style="border-radius: 5px; object-fit: cover;">
                                <span><?= $row['nama_produk'] ?></span>
                            </div>
                        </td>
                        <td>Rp <?= number_format($row['harga_satuan'], 0, ',', '.') ?></td>
                        <td>
                            <form method="POST" style="display: flex; align-items: center; gap: 5px;">
                                <input type="hidden" name="keranjang_id" value="<?= $row['keranjang_id'] ?>">
                                <input type="number" name="qty" value="<?= $row['qty'] ?>" min="1" 
                                       style="width: 60px; padding: 5px; border-radius: 5px; border:1px solid #ccc; text-align: center;">
                                <button type="submit" name="update" class="btn-primary" style="padding: 5px 10px; font-size: 12px;">Update</button>
                            </form>
                        </td>
                        <td style="font-weight: bold; color: #1e40af;">
                            Rp <?= number_format($subtotal, 0, ',', '.') ?>
                        </td>
                        <td>
                            <a href="keranjang.php?hapus=<?= $row['keranjang_id'] ?>" 
                               class="btn-danger" 
                               onclick="return confirm('Yakin ingin menghapus barang ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } 
                    } else { ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding: 30px; color: #666;">
                                Keranjang masih kosong. <br>
                                <a href="produk.php" style="color: #1e40af; font-weight: bold;">Mulai Belanja</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <?php if($grand_total > 0): ?>
            <div style="margin-top: 30px; text-align: right; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                <h3 style="margin-bottom: 10px;">Total Bayar: <span style="color: #1e40af; font-size: 28px;">Rp <?= number_format($grand_total, 0, ',', '.') ?></span></h3>
                
                <a href="checkout.php" class="btn-primary" style="padding: 12px 30px; font-size: 16px;">Checkout Sekarang &rarr;</a>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>
</body>
</html>