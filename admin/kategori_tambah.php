<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
    
    $simpan = mysqli_query($koneksi, "INSERT INTO kategori (nama_kategori) VALUES ('$nama')");
    
    if($simpan){
        echo "<script>alert('Kategori berhasil ditambahkan!');window.location='kategori.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori</title>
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
            <h2 style="color: #0b1d3a; margin-bottom: 20px;">Tambah Kategori</h2>
            
            <div class="form-wrapper" style="max-width: 500px;">
                <form method="POST" class="admin-form">
                    <div class="form-group">
                        <label>Nama Kategori</label>
                        <input type="text" name="nama_kategori" required placeholder="Contoh: Helm Full Face">
                    </div>
                    
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="simpan" class="btn-primary" style="flex: 1;">Simpan</button>
                        <a href="kategori.php" class="btn-danger" style="text-decoration: none; text-align: center; padding: 12px;">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>