<?php
session_start();
include '../config/koneksi.php';

// Cek Login Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Ambil data kategori
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kategori - Admin</title>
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
            <li><a href="kategori.php" style="background-color: rgba(255,255,255,0.1);">Kategori</a></li>
            <li><a href="pesanan.php">Pesanan</a></li>
            <li><a href="laporan_penjualan.php">Laporan Penjualan</a></li>
            <li class="logout"><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="admin-container">
            
            <div class="content-header">
                <h2 style="color: #0b1d3a; margin-bottom: 20px;">Data Kategori</h2>
            </div>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Kategori</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if(mysqli_num_rows($kategori) > 0){
                        while($k = mysqli_fetch_assoc($kategori)) { 
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $k['nama_kategori'] ?></td>
                        <td>
                            <a href="kategori_edit.php?id=<?= $k['kategori_id'] ?>" class="btn-edit">Edit</a>
                            <a href="kategori_hapus.php?id=<?= $k['kategori_id'] ?>" 
                               class="btn-danger" 
                               onclick="return confirm('Yakin hapus kategori ini? Produk dengan kategori ini mungkin akan hilang kategorinya.')">Hapus</a>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else { ?>
                        <tr><td colspan="3" style="text-align: center; color: #666;">Belum ada data kategori.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>