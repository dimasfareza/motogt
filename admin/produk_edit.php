<?php
session_start();
include '../config/koneksi.php';

// Cek Login Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Ambil ID dari URL
$id_produk = $_GET['id'];

// Ambil data produk berdasarkan ID
$ambil = mysqli_query($koneksi, "SELECT * FROM produk WHERE produk_id='$id_produk'");
$pecah = mysqli_fetch_assoc($ambil);

// Ambil data kategori untuk dropdown
$kategori = mysqli_query($koneksi, "SELECT * FROM kategori");

// PROSES UPDATE
if (isset($_POST['ubah'])) {
    $nama        = $_POST['nama'];
    $kategori_id = $_POST['kategori_id'];
    
    // Hapus titik pada harga agar masuk database sebagai angka murni
    $harga_raw   = $_POST['harga'];
    $harga       = str_replace('.', '', $harga_raw);
    
    $stok        = $_POST['stok'];
    $deskripsi   = $_POST['deskripsi'];
    $status      = $_POST['status'];

    $nama_foto   = $_FILES['foto']['name'];
    $lokasi_foto = $_FILES['foto']['tmp_name'];

    // JIKA FOTO DIRUBAH
    if (!empty($lokasi_foto)) {
        
        // Buat nama foto unik
        $nama_foto_baru = time() . '-' . $nama_foto;
        move_uploaded_file($lokasi_foto, "../uploads/" . $nama_foto_baru);

        // Update dengan mengganti foto
        $koneksi->query("UPDATE produk SET 
            nama_produk='$nama', 
            kategori_id='$kategori_id', 
            harga='$harga', 
            stok='$stok', 
            deskripsi='$deskripsi', 
            gambar='$nama_foto_baru', 
            status='$status' 
            WHERE produk_id='$id_produk'");
    } 
    // JIKA FOTO TIDAK DIRUBAH
    else {
        $koneksi->query("UPDATE produk SET 
            nama_produk='$nama', 
            kategori_id='$kategori_id', 
            harga='$harga', 
            stok='$stok', 
            deskripsi='$deskripsi', 
            status='$status' 
            WHERE produk_id='$id_produk'");
    }

    echo "<script>alert('Data produk berhasil diubah');</script>";
    echo "<script>location='produk.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk - Admin</title>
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
            <h2 style="color: #0b1d3a; margin-bottom: 20px;">Edit Produk</h2>
            
            <div class="form-wrapper">
                <form method="POST" enctype="multipart/form-data" class="admin-form">
                    
                    <div class="form-group">
                        <label>Nama Produk</label>
                        <input type="text" name="nama" class="form-control" value="<?= $pecah['nama_produk']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori_id" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
                                <option value="<?= $k['kategori_id'] ?>" 
                                    <?php if($k['kategori_id'] == $pecah['kategori_id']){ echo "selected"; } ?> >
                                    <?= $k['nama_kategori'] ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Harga (Rp)</label>
                            <input type="text" name="harga" id="inputHarga" class="form-control" value="<?= number_format($pecah['harga'], 0, ',', '.') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Stok</label>
                            <input type="number" name="stok" class="form-control" value="<?= $pecah['stok']; ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="5"><?= $pecah['deskripsi']; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Ganti Foto (Opsional)</label>
                        <br>
                        <img src="../uploads/<?= $pecah['gambar'] ?>" width="100" style="margin-bottom: 10px; border-radius: 5px; border: 1px solid #ddd;">
                        <input type="file" name="foto" class="form-control">
                        <small style="color: #666;">Biarkan kosong jika tidak ingin mengubah foto.</small>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="aktif" <?= $pecah['status']=='aktif'?'selected':'' ?>>Aktif</option>
                            <option value="nonaktif" <?= $pecah['status']=='nonaktif'?'selected':'' ?>>Nonaktif</option>
                        </select>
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

<script>
    var inputHarga = document.getElementById('inputHarga');
    inputHarga.addEventListener('keyup', function(e){
        inputHarga.value = formatRupiah(this.value);
    });

    function formatRupiah(angka){
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
        split   = number_string.split(','),
        sisa    = split[0].length % 3,
        rupiah  = split[0].substr(0, sisa),
        ribuan  = split[0].substr(sisa).match(/\d{3}/gi);

        if(ribuan){
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        return rupiah;
    }
</script>

</body>
</html>