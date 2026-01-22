<?php
session_start();
include '../config/koneksi.php';

// Cek Login Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // 1. CEK DULU: Apakah ada produk yang menggunakan kategori ini?
    $cek_produk = mysqli_query($koneksi, "SELECT * FROM produk WHERE kategori_id='$id'");
    $jumlah_produk = mysqli_num_rows($cek_produk);

    if ($jumlah_produk > 0) {
        // JIKA ADA PRODUK -> BATALKAN HAPUS
        echo "<script>
            alert('GAGAL HAPUS! Masih ada $jumlah_produk produk dalam kategori ini. Silahkan hapus atau pindahkan produknya terlebih dahulu.');
            window.location='kategori.php';
        </script>";
    } else {
        // JIKA KOSONG -> LANJUT HAPUS
        $hapus = mysqli_query($koneksi, "DELETE FROM kategori WHERE kategori_id='$id'");
        
        if($hapus){
            echo "<script>alert('Kategori berhasil dihapus!');window.location='kategori.php';</script>";
        } else {
            echo "<script>alert('Terjadi kesalahan sistem!');window.location='kategori.php';</script>";
        }
    }
} else {
    header("Location: kategori.php");
}
?>