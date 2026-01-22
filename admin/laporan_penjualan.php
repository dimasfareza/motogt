<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// LOGIKA FILTER TANGGAL
$mulai = isset($_GET['mulai']) ? $_GET['mulai'] : date('Y-m-01');
$selesai = isset($_GET['selesai']) ? $_GET['selesai'] : date('Y-m-d');

// Query Laporan (Hanya status 'selesai')
$query = mysqli_query($koneksi, "
    SELECT * FROM pesanan 
    WHERE status_pesanan='selesai' 
    AND (DATE(tanggal_pesan) BETWEEN '$mulai' AND '$selesai')
    ORDER BY tanggal_pesan ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        @media print {
            .sidebar, .filter-box, .btn-print, .topbar { display: none !important; }
            .content { margin: 0; padding: 0; }
            .admin-container { box-shadow: none; border: none; }
            table { border: 1px solid #000; }
        }
    </style>
</head>
<body>

<div class="dashboard">
    <div class="sidebar">
        <h2>motoGT</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="users.php">Users</a></li>
            <li><a href="produk.php">Produk</a></li>
            <li><a href="kategori.php">Kategori</a></li>
            <li><a href="pesanan.php">Pesanan</a></li>
            <li><a href="laporan_penjualan.php" style="background-color: rgba(255,255,255,0.1);">Laporan Penjualan</a></li>
            <li class="logout"><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="admin-container">
            <h2 style="color: #0b1d3a; margin-bottom: 20px;">Laporan Penjualan</h2>

            <div class="filter-box" style="background: #f1f5f9; padding: 20px; border-radius: 12px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 15px;">
                
                <form method="GET" style="display: flex; gap: 15px; align-items: flex-end;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #64748b; margin-bottom: 5px;">Dari Tanggal</label>
                        <input type="date" name="mulai" value="<?= $mulai ?>" style="padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; color: #334155; height: 45px;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #64748b; margin-bottom: 5px;">Sampai Tanggal</label>
                        <input type="date" name="selesai" value="<?= $selesai ?>" style="padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; color: #334155; height: 45px;">
                    </div>
                    
                    <button type="submit" class="btn-primary" style="height: 45px; padding: 0 25px; border-radius: 8px; font-size: 14px; display: flex; align-items: center; justify-content: center;">
                        Filter
                    </button>
                </form>

                <button onclick="window.print()" class="btn-primary btn-print" style="height: 45px; padding: 0 25px; border-radius: 8px; font-size: 14px; background-color: #059669; display: flex; align-items: center; justify-content: center;">
                    Cetak Laporan
                </button>
            </div>

            <table class="admin-table" border="1" style="border-collapse: collapse; width: 100%;">
                <thead>
                    <tr style="background-color: #eee;">
                        <th>No</th>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Total Belanja</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    $grand_total = 0;
                    if(mysqli_num_rows($query) > 0) {
                        while($row = mysqli_fetch_assoc($query)) { 
                            $grand_total += $row['total_harga'];
                    ?>
                    <tr>
                        <td style="text-align: center;"><?= $no++ ?></td>
                        <td><?= $row['invoice'] ?></td>
                        <td><?= date('d-m-Y', strtotime($row['tanggal_pesan'])) ?></td>
                        <td><?= $row['nama_penerima'] ?></td>
                        <td style="text-align: right;">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                    </tr>
                    <?php } 
                    } else { ?>
                        <tr><td colspan="5" style="text-align: center; padding: 20px;">Tidak ada data penjualan pada periode ini.</td></tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr style="background-color: #0b1d3a; color: white; font-weight: bold;">
                        <td colspan="4" style="text-align: center; padding: 15px;">TOTAL PENDAPATAN</td>
                        <td style="text-align: right; padding: 15px;">Rp <?= number_format($grand_total, 0, ',', '.') ?></td>
                    </tr>
                </tfoot>
            </table>

        </div>
    </div>
</div>

</body>
</html>