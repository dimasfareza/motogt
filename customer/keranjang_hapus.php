<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit;
}

if (isset($_GET['id'])) {
    $keranjang_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];
    
    // Hapus data
    $hapus = mysqli_query($koneksi, "DELETE FROM keranjang WHERE keranjang_id='$keranjang_id' AND user_id='$user_id'");
    
    if ($hapus) {
        echo "<script>alert('Barang berhasil dihapus!');window.location='keranjang.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus!');window.location='keranjang.php';</script>";
    }
} else {
    header("Location: keranjang.php");
}
?>