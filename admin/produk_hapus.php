<?php
include '../config/koneksi.php';

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM produk WHERE produk_id='$id'");
header("location: produk.php");