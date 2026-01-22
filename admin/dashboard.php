<?php
session_start();
include '../config/koneksi.php';

// Cek Login Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// 1. Hitung Total Customer
$user = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM users WHERE role='customer'");
$u = mysqli_fetch_assoc($user);

// 2. Hitung Total Produk
$produk = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM produk");
$p = mysqli_fetch_assoc($produk);

// 3. Hitung Pesanan Baru (Status: Menunggu Pembayaran / Diproses)
$order = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM pesanan WHERE status_pesanan='menunggu_pembayaran' OR status_pesanan='menunggu'");
$o = mysqli_fetch_assoc($order);

// 4. Hitung Total Pendapatan (Hanya yang status 'selesai')
$duit = mysqli_query($koneksi, "SELECT SUM(total_harga) AS total FROM pesanan WHERE status_pesanan='selesai'");
$d = mysqli_fetch_assoc($duit);
$pendapatan = $d['total'] ?: 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin | motoGT</title>
  <link rel="stylesheet" href="../style.css">
  <style>
    /* Styling Tambahan untuk Card Dashboard agar lebih menarik */
    .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-top: 20px; }
    .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); display: flex; flex-direction: column; justify-content: space-between; border-left: 5px solid #0b1d3a; }
    .card h3 { font-size: 16px; color: #64748b; margin-bottom: 10px; font-weight: 600; }
    .card .angka { font-size: 32px; font-weight: bold; color: #0b1d3a; }
    .card .icon { font-size: 24px; opacity: 0.5; align-self: flex-end; }
  </style>
</head>
<body>

<div class="dashboard">
  <div class="sidebar">
    <h2>motoGT</h2>
    <ul>
      <li><a href="dashboard.php" style="background-color: rgba(255,255,255,0.1);">Dashboard</a></li>
      <li><a href="users.php">Users</a></li>
      <li><a href="produk.php">Produk</a></li>
      <li><a href="kategori.php">Kategori</a></li>
      <li><a href="pesanan.php">Pesanan</a></li>
      <li><a href="laporan_penjualan.php">Laporan Penjualan</a></li>
      <li class="logout"><a href="../logout.php">Logout</a></li>
    </ul>
  </div>

  <div class="content">
    <div class="admin-container">
        <h2 style="color: #0b1d3a; margin-bottom: 10px;">Dashboard Overview</h2>
        <p>Selamat datang kembali, <strong>Admin</strong>!</p>

        <div class="cards">
            <div class="card" style="border-left-color: #3b82f6;">
                <h3>Total Customer</h3>
                <span class="angka"><?= $u['jml'] ?></span>
                <a href="users.php" style="margin-top: 15px; font-size: 13px; color: #3b82f6; text-decoration: none;">Lihat User &rarr;</a>
            </div>

            <div class="card" style="border-left-color: #10b981;">
                <h3>Total Produk</h3>
                <span class="angka"><?= $p['jml'] ?></span>
                <a href="produk.php" style="margin-top: 15px; font-size: 13px; color: #10b981; text-decoration: none;">Kelola Produk &rarr;</a>
            </div>

            <div class="card" style="border-left-color: #f59e0b;">
                <h3>Pesanan Baru</h3>
                <span class="angka"><?= $o['jml'] ?></span>
                <a href="pesanan.php" style="margin-top: 15px; font-size: 13px; color: #f59e0b; text-decoration: none;">Proses Pesanan &rarr;</a>
            </div>

            <div class="card" style="border-left-color: #6366f1;">
                <h3>Total Pendapatan</h3>
                <span class="angka" style="font-size: 28px;">Rp <?= number_format($pendapatan, 0, ',', '.') ?></span>
                <a href="laporan_penjualan.php" style="margin-top: 15px; font-size: 13px; color: #6366f1; text-decoration: none;">Lihat Laporan &rarr;</a>
            </div>
        </div>
    </div>
  </div>
</div>

</body>
</html>