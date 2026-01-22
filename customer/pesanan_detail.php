<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit;
}

$id_pesanan = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Ambil Header Pesanan
$query_pesanan = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE pesanan_id='$id_pesanan' AND user_id='$user_id'");
$p = mysqli_fetch_assoc($query_pesanan);

if (!$p) {
    echo "Pesanan tidak ditemukan."; exit;
}

// Ambil Detail Barang
$query_detail = mysqli_query($koneksi, "SELECT d.*, pr.nama_produk FROM detail_pesanan d JOIN produk pr ON d.produk_id = pr.produk_id WHERE d.pesanan_id='$id_pesanan'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?= $p['invoice'] ?></title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .invoice-box { background:white; padding:40px; border-radius:10px; max-width:800px; margin:0 auto; border:1px solid #eee; }
        .invoice-header { display:flex; justify-content:space-between; border-bottom:2px solid #eee; padding-bottom:20px; margin-bottom:20px; }
        .invoice-status { padding:5px 10px; border-radius:5px; font-weight:bold; font-size:12px; text-transform:uppercase;}
        .info-group { margin-bottom: 20px; line-height: 1.6; color: #334155; }
        .info-label { font-weight: bold; color: #0b1d3a; display: block; }
    </style>
</head>
<body>

<div class="dashboard">
    <div class="sidebar">
        <h2>motoGT</h2>
        <ul>
            <li><a href="produk.php">Produk</a></li>
            <li><a href="kategori.php">Kategori</a></li>
            <li><a href="keranjang.php">Keranjang</a></li>
            <li><a href="pesanan.php">Pesanan Saya</a></li>
            <li class="logout"><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="admin-container">
            <a href="pesanan.php" class="btn-danger" style="text-decoration:none; font-size:12px;">&larr; Kembali</a>
            <br><br>

            <div class="invoice-box">
                <div class="invoice-header">
                    <div>
                        <h2 style="color:#0b1d3a; margin-bottom: 5px;">INVOICE</h2>
                        <small style="color:#666;">#<?= $p['invoice'] ?></small>
                    </div>
                    <div style="text-align:right;">
                        <p style="font-size: 14px; color: #666; margin-bottom: 5px;">Tanggal Pesanan</p>
                        <p style="font-weight: bold; margin-bottom: 10px;"><?= date('d M Y, H:i', strtotime($p['tanggal_pesan'])) ?></p>
                        <span class="invoice-status" style="background:#fff7ed; color:#c2410c;"><?= $p['status_pesanan'] ?></span>
                    </div>
                </div>

                <div style="display: flex; gap: 40px; margin-bottom: 30px;">
                    <div style="flex: 1;">
                        <span class="info-label">Penerima:</span>
                        <?= $p['nama_penerima'] ?><br>
                        <?= $p['no_hp'] ?>
                    </div>
                    <div style="flex: 1;">
                        <span class="info-label">Alamat Pengiriman:</span>
                        <?= $p['alamat_pengiriman'] ?><br>
                        Kode Pos: <?= $p['kode_pos'] ?>
                    </div>
                    <div style="flex: 1;">
                         <span class="info-label">Pembayaran:</span>
                         <?= $p['metode_pembayaran'] ?>
                    </div>
                </div>

                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($d = mysqli_fetch_assoc($query_detail)) { 
                            $subtotal = $d['harga_satuan'] * $d['qty'];
                        ?>
                        <tr>
                            <td><?= $d['nama_produk'] ?></td>
                            <td>Rp <?= number_format($d['harga_satuan']) ?></td>
                            <td><?= $d['qty'] ?></td>
                            <td>Rp <?= number_format($subtotal) ?></td>
                        </tr>
                        <?php } ?>
                        <tr style="background:#f8fafc; font-weight:bold; font-size: 16px;">
                            <td colspan="3" style="text-align:right; padding-top: 20px;">TOTAL BAYAR</td>
                            <td style="color:#1e40af; padding-top: 20px;">Rp <?= number_format($p['total_harga']) ?></td>
                        </tr>
                    </tbody>
                </table>
                
                <div style="margin-top:40px; text-align:center;">
                    <button onclick="window.print()" class="btn-primary">Cetak / Simpan PDF</button>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>