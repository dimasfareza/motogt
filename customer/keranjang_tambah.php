<?php
session_start();
include '../config/koneksi.php';

// Cek Login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$produk_id = $_GET['id'];
$qty_input = isset($_GET['qty']) ? $_GET['qty'] : 1;
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'keranjang'; // Menentukan tujuan setelah add

// Cek apakah barang sudah ada di keranjang user ini?
$cek = mysqli_query($koneksi, "SELECT * FROM keranjang WHERE user_id='$user_id' AND produk_id='$produk_id'");

if (mysqli_num_rows($cek) > 0) {
    // JIKA SUDAH ADA, update jumlahnya (+1)
    mysqli_query($koneksi, "UPDATE keranjang SET qty = qty + 1 WHERE user_id='$user_id' AND produk_id='$produk_id'");
} else {
    // JIKA BELUM ADA, masukkan barang baru dengan qty 1
    mysqli_query($koneksi, "INSERT INTO keranjang (user_id, produk_id, qty) VALUES ('$user_id', '$produk_id', '1')");
}

// ARARHKAN USER
if ($redirect == 'checkout') {
    header("Location: checkout.php");
} else {
    header("Location: keranjang.php");
}
?>