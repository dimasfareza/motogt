<?php
session_start();
include '../config/koneksi.php';

// 1. Cek Keamanan
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    echo "<script>alert('Silahkan login sebagai customer!');window.location='../login.php';</script>";
    exit;
}

// 2. Logika Pencarian & Filter
$where_clause = "WHERE stok > 0 AND status='aktif'";

if (isset($_GET['q'])) {
    $keyword = $_GET['q'];
    $where_clause .= " AND nama_produk LIKE '%$keyword%'";
}

if (isset($_GET['kategori'])) {
    $kat_id = $_GET['kategori'];
    $where_clause .= " AND kategori_id = '$kat_id'";
}

$query = "SELECT * FROM produk $where_clause ORDER BY produk_id DESC";
$produk = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belanja - motoGT</title>
    <link rel="stylesheet" href="../style.css"> 
</head>
<body>

<div class="dashboard">
    
    <div class="sidebar">
        <h2>motoGT</h2>
        <ul>
            <li><a href="produk.php" style="background-color: rgba(255,255,255,0.1); color: white;">Produk</a></li>
            <li><a href="kategori.php">Kategori</a></li>
            <li><a href="keranjang.php">Keranjang</a></li>
            <li><a href="pesanan.php">Pesanan Saya</a></li>
            <li class="logout"><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="admin-container" style="background-color: transparent; box-shadow: none;">
            
            <div class="content-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h2 style="color: #0b1d3a; margin: 0;">Etalase Produk</h2>
                
                <form method="GET" style="display: flex; gap: 10px;">
                    <input type="text" name="q" placeholder="Cari barang..." 
                           value="<?= isset($_GET['q']) ? $_GET['q'] : '' ?>"
                           style="padding: 10px 15px; border-radius: 20px; border: 1px solid #ccc; width: 250px; font-size: 14px;">
                    <button type="submit" class="btn-primary" style="margin:0; border-radius: 20px; padding: 0 20px;">Cari</button>
                </form>
            </div>

            <div class="produk-list" style="padding: 0; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));">
                
                <?php if(mysqli_num_rows($produk) > 0) {
                    while ($p = mysqli_fetch_assoc($produk)) { ?>
                    
                    <div class="produk-card">
                        <div class="card-image">
                            <img src="../uploads/<?= $p['gambar'] ?>" alt="<?= $p['nama_produk'] ?>">
                        </div>
                        
                        <h3><?= $p['nama_produk'] ?></h3>
                        <p class="harga">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
                        
                        <a href="../produk_detail.php?id=<?= $p['produk_id'] ?>" class="btn-detail">
                            Lihat Detail
                        </a>
                    </div>

                <?php } 
                } else { ?>
                    <p style="color: #666; grid-column: 1/-1; text-align: center;">Produk tidak ditemukan.</p>
                <?php } ?>

            </div>

        </div>
    </div>
</div>

</body>
</html>