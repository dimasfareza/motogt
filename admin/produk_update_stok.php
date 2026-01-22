<?php
include '../config/koneksi.php';

// Cek apakah ada data yang dikirim
if (isset($_POST['id']) && isset($_POST['aksi'])) {
    $id = $_POST['id'];
    $aksi = $_POST['aksi'];
    
    // Ambil stok saat ini dulu untuk validasi (biar gak minus)
    $cek = mysqli_query($koneksi, "SELECT stok FROM produk WHERE produk_id='$id'");
    $data = mysqli_fetch_assoc($cek);
    $stok_sekarang = $data['stok'];

    if ($aksi == 'tambah') {
        // Tambah 1
        mysqli_query($koneksi, "UPDATE produk SET stok = stok + 1 WHERE produk_id='$id'");
    } elseif ($aksi == 'kurang') {
        // Kurang 1 (Cek biar gak minus)
        if ($stok_sekarang > 0) {
            mysqli_query($koneksi, "UPDATE produk SET stok = stok - 1 WHERE produk_id='$id'");
        }
    } elseif ($aksi == 'manual') {
        // Input angka manual
        $stok_baru = $_POST['qty'];
        if ($stok_baru >= 0) {
            mysqli_query($koneksi, "UPDATE produk SET stok = '$stok_baru' WHERE produk_id='$id'");
        }
    }
}

// Kembalikan ke halaman produk
header("Location: produk.php");
exit;
?>