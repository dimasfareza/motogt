<?php
session_start();
include '../config/koneksi.php';

// Cek session admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Ambil data produk
$produk = mysqli_query($koneksi,"
  SELECT produk.*, kategori.nama_kategori
  FROM produk
  JOIN kategori ON produk.kategori_id = kategori.kategori_id
  ORDER BY produk.produk_id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk - Admin</title>
    <link rel="stylesheet" href="../style.css"> 
</head>
<body>

<div class="dashboard">
    
    <div class="sidebar">
        <h2>motoGT</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="users.php">Users</a></li>
            <li><a href="produk.php" style="background-color: rgba(255,255,255,0.1);">Produk</a></li>
            <li><a href="kategori.php">Kategori</a></li>
            <li><a href="pesanan.php">Pesanan</a></li>
            <li><a href="laporan_penjualan.php">Laporan Penjualan</a></li>
            <li class="logout"><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="admin-container">
            
            <div class="content-header">
                <h2 style="color: #0b1d3a;">Data Produk</h2>
                <a href="produk_tambah.php" class="btn-primary">+ Tambah Produk</a>
            </div>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if(mysqli_num_rows($produk) > 0){
                        while ($p = mysqli_fetch_assoc($produk)) { 
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <img src="../uploads/<?= $p['gambar'] ?>" width="50" height="50" style="object-fit: cover; border-radius: 5px;">
                        </td>
                        <td><?= $p['nama_produk'] ?></td>
                        <td>
                            <span class="badge admin"><?= $p['nama_kategori'] ?></span>
                        </td>
                        <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                        
                        <td>
                            <form action="produk_update_stok.php" method="POST">
                                <input type="hidden" name="id" value="<?= $p['produk_id'] ?>">
                                <input type="hidden" name="aksi" value="manual">
                                
                                <input type="number" name="qty" value="<?= $p['stok'] ?>" 
                                       onchange="this.form.submit()" 
                                       style="width: 60px; text-align: center; border: 1px solid #cbd5e1; border-radius: 6px; padding: 6px; font-weight: bold; color: #334155;">
                            </form>
                        </td>

                        <td>
                            <?php if($p['status'] == 'aktif'): ?>
                                <span class="status-aktif">Aktif</span>
                            <?php else: ?>
                                <span class="status-nonaktif">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="produk_edit.php?id=<?= $p['produk_id'] ?>" class="btn-edit">Edit</a>
                            <a href="produk_hapus.php?id=<?= $p['produk_id'] ?>" 
                               class="btn-danger"
                               onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else { ?>
                        <tr><td colspan="8" style="text-align: center; padding: 20px;">Belum ada data produk.</td></tr>
                    <?php } ?>
                </tbody>
            </table>

        </div>
    </div>
</div>

</body>
</html>