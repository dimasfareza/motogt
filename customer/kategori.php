<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit;
}

$kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kategori - motoGT</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="dashboard">
    <div class="sidebar">
        <h2>motoGT</h2>
        <ul>
            <li><a href="produk.php">Produk</a></li>
            <li><a href="kategori.php" style="background-color: rgba(255,255,255,0.1); color: white;">Kategori</a></li>
            <li><a href="keranjang.php">Keranjang</a></li>
            <li><a href="pesanan.php">Pesanan Saya</a></li>
            <li class="logout"><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="admin-container">
            <h2 style="color: #0b1d3a; margin-bottom: 20px;">Kategori Produk</h2>
            
            <div class="produk-list" style="grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));">
                <?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
                    <a href="produk.php?kategori=<?= $k['kategori_id'] ?>" style="text-decoration: none; color: inherit;">
                        <div class="produk-card" style="text-align: center; padding: 40px 20px; background: white; border-radius: 10px; transition: 0.3s;">
                            <h3 style="font-size: 20px; color: #0b1d3a;"><?= $k['nama_kategori'] ?></h3>
                            <span style="font-size: 12px; color: #666;">Lihat Produk &rarr;</span>
                        </div>
                    </a>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>