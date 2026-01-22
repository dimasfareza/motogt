<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// LOGIKA UPDATE STATUS
if (isset($_POST['update_status'])) {
    $id_pesanan = $_POST['pesanan_id'];
    $status_baru = $_POST['status'];
    
    mysqli_query($koneksi, "UPDATE pesanan SET status_pesanan='$status_baru' WHERE pesanan_id='$id_pesanan'");
    echo "<script>alert('Status pesanan diperbarui!');window.location='pesanan.php';</script>";
}

// AMBIL DATA PESANAN (Join dengan tabel Users untuk tau siapa yang pesan)
// Diurutkan dari yang terbaru (DESC)
$query = mysqli_query($koneksi, "
    SELECT pesanan.*, users.nama 
    FROM pesanan 
    JOIN users ON pesanan.user_id = users.user_id 
    ORDER BY pesanan.tanggal_pesan DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Pesanan - Admin</title>
    <link rel="stylesheet" href="../style.css">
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
            <li><a href="pesanan.php" style="background-color: rgba(255,255,255,0.1);">Pesanan</a></li>
            <li><a href="laporan_penjualan.php">Laporan Penjualan</a></li>
            <li class="logout"><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="admin-container">
            <h2 style="color: #0b1d3a; margin-bottom: 20px;">Daftar Pesanan Masuk</h2>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status Saat Ini</th>
                        <th>Aksi / Update Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td>
                            <strong>#<?= $row['invoice'] ?></strong><br>
                            <small style="color:#666;"><?= $row['metode_pembayaran'] ?></small>
                        </td>
                        <td>
                            <?= $row['nama_penerima'] ?> <br>
                            <small>(User: <?= $row['nama'] ?>)</small>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($row['tanggal_pesan'])) ?></td>
                        <td style="font-weight:bold; color:#1e40af;">
                            Rp <?= number_format($row['total_harga'], 0, ',', '.') ?>
                        </td>
                        <td>
                            <?php 
                                // Warna-warni badge status
                                $s = $row['status_pesanan'];
                                $color = 'gray';
                                if($s=='menunggu_pembayaran') $color='orange';
                                elseif($s=='diproses') $color='blue';
                                elseif($s=='dikirim') $color='purple';
                                elseif($s=='selesai') $color='green';
                                elseif($s=='batal') $color='red';
                            ?>
                            <span class="badge" style="background-color: <?= $color ?>; padding: 5px 10px; border-radius: 5px; color: white; font-size: 11px;">
                                <?= strtoupper(str_replace('_', ' ', $s)) ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" style="display: flex; gap: 5px;">
                                <input type="hidden" name="pesanan_id" value="<?= $row['pesanan_id'] ?>">
                                <select name="status" style="padding: 5px; border-radius: 5px; border: 1px solid #ccc; font-size: 12px;">
                                    <option value="menunggu_pembayaran" <?= $s=='menunggu_pembayaran'?'selected':'' ?>>Menunggu</option>
                                    <option value="diproses" <?= $s=='diproses'?'selected':'' ?>>Proses</option>
                                    <option value="dikirim" <?= $s=='dikirim'?'selected':'' ?>>Kirim</option>
                                    <option value="selesai" <?= $s=='selesai'?'selected':'' ?>>Selesai</option>
                                    <option value="batal" <?= $s=='batal'?'selected':'' ?>>Batal</option>
                                </select>
                                <button type="submit" name="update_status" class="btn-primary" style="padding: 5px 10px; font-size: 12px;">OK</button>
                            </form>
                            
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