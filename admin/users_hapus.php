<?php
session_start();
include '../config/koneksi.php';

/* ===== PROTEKSI ADMIN ===== */
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ===== CEK PARAMETER ID ===== */
if (!isset($_GET['id'])) {
    echo "<script>
        alert('ID user tidak ditemukan');
        window.location='users.php';
    </script>";
    exit;
}

$user_id = intval($_GET['id']);

/* ===== CEGAH ADMIN HAPUS DIRI SENDIRI ===== */
if ($user_id == $_SESSION['user_id']) {
    echo "<script>
        alert('Anda tidak bisa menghapus akun sendiri');
        window.location='users.php';
    </script>";
    exit;
}

/* ===== HAPUS DATA TERKAIT (JIKA ADA RELASI) ===== */
/* Supaya tidak error foreign key */
mysqli_query($koneksi, "DELETE FROM keranjang WHERE user_id = $user_id");
mysqli_query($koneksi, "DELETE FROM pesanan WHERE user_id = $user_id");

/* ===== HAPUS USER ===== */
$hapus = mysqli_query($koneksi, "DELETE FROM users WHERE user_id = $user_id");

/* ===== CEK HASIL ===== */
if ($hapus) {
    echo "<script>
        alert('User berhasil dihapus');
        window.location='users.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal menghapus user');
        window.location='users.php';
    </script>";
}
