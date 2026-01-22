<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM kategori WHERE kategori_id='$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
    
    $update = mysqli_query($koneksi, "UPDATE kategori SET nama_kategori='$nama' WHERE kategori_id='$id'");
    
    if($update){
        echo "<script>alert('Kategori berhasil diupdate!');window.location='kategori.php';</script>";
    } else {
        echo "<script>alert('Gagal update!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>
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
            <h2 style="color: #0b1d3a; margin-bottom: 20px;">Edit Kategori</h2>
            
            <div class="form-wrapper" style="max-width: 500px;">
                <form method="POST" class="admin-form">
                    <div class="form-group">
                        <label>Nama Kategori</label>
                        <input type="text" name="nama_kategori" value="<?= $data['nama_kategori'] ?>" required>
                    </div>
                    
                    <div style="display: flex; gap: 10px; margin-top: 20px; align-items: center;">
                        <button type="submit" name="ubah" class="btn-primary" style="flex: 1; margin: 0;">Simpan Perubahan</button>
                        
                        <a href="produk.php" class="btn-danger" style="padding: 12px 20px; text-decoration: none; text-align: center; border-radius: 10px;">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>