<?php
session_start();
include 'config/koneksi.php';

// Cek ID Produk
if (!isset($_GET['id'])) { header("Location: index.php"); exit; }
$id = $_GET['id'];

// Ambil data produk
$query = mysqli_query($koneksi, "SELECT produk.*, kategori.nama_kategori FROM produk JOIN kategori ON produk.kategori_id = kategori.kategori_id WHERE produk.produk_id = '$id'");
$p = mysqli_fetch_assoc($query);

if (!$p) { echo "<script>alert('Produk tidak ditemukan!');window.location='index.php';</script>"; exit; }

// Logika Link Kembali
$link_kembali = (isset($_SESSION['role']) && $_SESSION['role'] == 'customer') ? 'customer/produk.php' : 'index.php';
$is_logged_in = isset($_SESSION['role']) ? 'true' : 'false';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $p['nama_produk'] ?> - Detail</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topbar">
  <h2><a href="index.php" style="color:white; text-decoration:none;">motoGT</a></h2>
  <div class="auth-buttons">
    <?php if (isset($_SESSION['role'])) { ?>
        <a href="logout.php" style="background-color: #ef4444;">Logout</a>
    <?php } else { ?>
        <a href="login.php">Login</a>
    <?php } ?>
  </div>
</header>

<div class="detail-container">
    <a href="<?= $link_kembali ?>" class="btn-back">← Kembali ke Etalase</a>

    <div class="detail-wrapper">
        <div class="detail-info">
            <span class="badge-kategori"><?= $p['nama_kategori'] ?></span>
            <h1 class="detail-title"><?= $p['nama_produk'] ?></h1>
            <p class="detail-price">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
            
            <p class="detail-stok">Stok Tersedia: <strong><?= $p['stok'] ?></strong></p>

            <div class="detail-desc">
                <h3>Deskripsi Produk</h3>
                <p><?= nl2br(htmlspecialchars($p['deskripsi'])) ?></p>
            </div>

            <?php if ($p['stok'] > 0): ?>
            <div style="margin-bottom: 20px;">
                <label style="font-weight:bold; color:#0b1d3a;">Jumlah:</label>
                <input type="number" id="qtyInput" value="1" min="1" max="<?= $p['stok'] ?>" 
                       style="width: 70px; padding: 8px; border-radius: 5px; border: 1px solid #ccc; font-weight: bold; text-align: center;">
            </div>
            <?php endif; ?>

            <div class="action-buttons">
                <?php if ($p['stok'] > 0): ?>
                    <button onclick="cekLogin('keranjang')" class="btn-action btn-cart">+ Keranjang</button>
                    <button onclick="cekLogin('beli')" class="btn-action btn-buy">Beli Sekarang</button>
                <?php else: ?>
                    <button class="btn-action btn-disabled" disabled>Stok Habis</button>
                <?php endif; ?>
            </div>
        </div>

        <div class="detail-image">
            <img src="uploads/<?= $p['gambar'] ?>" alt="<?= $p['nama_produk'] ?>">
        </div>
    </div>
</div>

<script>
    function cekLogin(action) {
        var isLoggedIn = <?= $is_logged_in ?>;
        var produkId   = <?= $p['produk_id'] ?>;
        var stokDb     = <?= $p['stok'] ?>;
        
        // Ambil nilai dari input jumlah
        var qtyInput   = document.getElementById('qtyInput').value;

        // Validasi Stok di Frontend
        if(parseInt(qtyInput) > parseInt(stokDb)){
            alert("Maaf, stok hanya tersisa " + stokDb + "!");
            return;
        }
        if(parseInt(qtyInput) < 1){
            alert("Minimal pembelian 1 barang!");
            return;
        }

        if (!isLoggedIn) {
            alert("Silahkan login terlebih dahulu!");
            window.location.href = "login.php";
        } else {
            if (action === 'beli') {
                // KIRIM ID DAN QTY LANGSUNG KE CHECKOUT (Tanpa masuk keranjang DB)
                window.location.href = "customer/checkout.php?direct_id=" + produkId + "&direct_qty=" + qtyInput;
            } else {
                // Masuk ke keranjang (tambah qty di URL)
                window.location.href = "customer/keranjang_tambah.php?id=" + produkId + "&qty=" + qtyInput;
            }
        }
    }
</script>

</body>
</html>