<?php
session_start();
include '../config/koneksi.php';

// Cek Login Customer
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// --- AMBIL DATA PESANAN ---
// Menggunakan tabel 'pesanan' sesuai gambar
$query = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE user_id='$user_id' ORDER BY tanggal_pesan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Saya - motoGT</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="dashboard">
    <div class="sidebar">
        <h2>motoGT</h2>
        <ul>
            <li><a href="produk.php">Produk</a></li>
            <li><a href="kategori.php">Kategori</a></li>
            <li><a href="keranjang.php">Keranjang</a></li>
            <li><a href="pesanan.php" style="background-color: rgba(255,255,255,0.1); color: white;">Pesanan Saya</a></li>
            <li class="logout"><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="admin-container">
            <h2 style="margin-bottom: 20px; color: #0b1d3a;">Riwayat Pesanan</h2>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No Invoice</th>
                        <th>Tanggal Pesan</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Edit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($query) > 0) { 
                        while ($p = mysqli_fetch_assoc($query)) { ?>
                        <tr>
                            <td style="font-weight: bold; color: #0b1d3a;">
                                #<?= $p['invoice'] ?>
                            </td>
                            <td>
                                <?= date('d F Y, H:i', strtotime($p['tanggal_pesan'])) ?> WIB
                            </td>
                            <td>
                                Rp <?= number_format($p['total_harga'], 0, ',', '.') ?>
                            </td>
                            <td>
                                <?php 
                                    // Logika Badge Status sesuai kolom ENUM status_pesanan
                                    $status = strtolower($p['status_pesanan']);
                                    if($status == 'menunggu_pembayaran' || $status == 'menunggu') {
                                        echo '<span class="status-nonaktif" style="background:#fff7ed; color:#c2410c;">Menunggu Bayar</span>';
                                    } elseif($status == 'diproses') {
                                        echo '<span class="status-aktif" style="background:#eff6ff; color:#1d4ed8;">Diproses</span>';
                                    } elseif($status == 'dikirim') {
                                        echo '<span class="status-aktif" style="background:#f0fdf4; color:#15803d;">Dikirim</span>';
                                    } elseif($status == 'selesai') {
                                        echo '<span class="status-aktif">Selesai</span>';
                                    } elseif($status == 'batal') {
                                        echo '<span class="status-nonaktif">Dibatalkan</span>';
                                    } else {
                                        echo '<span class="badge">'.$p['status_pesanan'].'</span>';
                                    }
                                ?>
                            </td>
                            <td>
                                <a href="pesanan_detail.php?id=<?= $p['pesanan_id'] ?>" class="btn-primary" style="font-size: 12px; padding: 6px 12px;">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    <?php } 
                    } else { ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding: 30px; color: #666;">
                                Belum ada riwayat pesanan.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

        </div>
    </div>
</div>
</body>
</html>