<?php
session_start();
include 'config/koneksi.php';

$where_clause = "WHERE stok > 0 AND status='aktif'";

if (isset($_GET['q'])) {
    $keyword = $_GET['q'];
    $where_clause .= " AND nama_produk LIKE '%$keyword%'";
}

$query = "SELECT * FROM produk $where_clause ORDER BY produk_id DESC";
$produk = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>motoGT - Katalog</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topbar">
  <h2><a href="index.php" style="color:white; text-decoration:none;">motoGT</a></h2>

  <form method="GET" action="index.php" class="search-bar">
    <input type="text" name="q" placeholder="Cari produk..." value="<?= isset($_GET['q']) ? $_GET['q'] : '' ?>">
  </form>

  <div class="auth-buttons">
    <?php if (isset($_SESSION['role'])) { ?>
        
        <?php if ($_SESSION['role'] == 'admin') { ?>
            <a href="admin/dashboard.php" style="background-color: #f59e0b;">Admin Panel</a>
        <?php } ?>
        
        <a href="logout.php" style="background-color: #ef4444;">Logout</a>
        
    <?php } else { ?>
        <a href="login.php">Login</a>
    <?php } ?>
  </div>
</header>

<div class="produk-list">
  
  <?php 
  // Cek produk ditemukan
  if(mysqli_num_rows($produk) > 0) {
      while ($p = mysqli_fetch_assoc($produk)) { 
  ?>
    
    <div class="produk-card">
      
      <div class="card-image">
        <img src="uploads/<?= $p['gambar'] ?>" alt="<?= $p['nama_produk'] ?>">
      </div>

      <h3><?= $p['nama_produk'] ?></h3>
      <p class="harga">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>

      <a href="produk_detail.php?id=<?= $p['produk_id'] ?>" class="btn-detail">
        Lihat Detail
      </a>

    </div>

  <?php 
      }
  } else { 
  ?>
      <p style="grid-column: 1/-1; text-align: center; font-size: 18px; color: #666; margin-top: 50px;">
          Produk tidak ditemukan.
      </p>
  <?php } ?>

</div>

</body>
</html>