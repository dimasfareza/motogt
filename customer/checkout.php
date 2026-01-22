<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$list_belanja = []; // Array penampung barang yang akan dibeli
$total_belanja = 0;
$mode_beli = ''; // 'keranjang' atau 'direct'

// --- LOGIKA 1: BELI LANGSUNG (Direct Buy) ---
if (isset($_GET['direct_id']) && isset($_GET['direct_qty'])) {
    $mode_beli = 'direct';
    $pid = $_GET['direct_id'];
    $qty = $_GET['direct_qty'];
    
    // Ambil data produk single
    $q = mysqli_query($koneksi, "SELECT * FROM produk WHERE produk_id='$pid'");
    $p = mysqli_fetch_assoc($q);
    
    // Validasi Stok
    if ($qty > $p['stok']) {
        echo "<script>alert('Stok tidak mencukupi! Sisa stok: " . $p['stok'] . "'); window.history.back();</script>";
        exit;
    }
    
    // Masukkan ke list belanja sementara
    $list_belanja[] = [
        'produk_id' => $p['produk_id'],
        'nama_produk' => $p['nama_produk'],
        'harga' => $p['harga'],
        'qty' => $qty,
        'subtotal' => $p['harga'] * $qty
    ];
    $total_belanja = $p['harga'] * $qty;

} 
// --- LOGIKA 2: BELI DARI KERANJANG ---
else {
    $mode_beli = 'keranjang';
    $cek_keranjang = mysqli_query($koneksi, "SELECT k.*, p.nama_produk, p.harga, p.stok FROM keranjang k JOIN produk p ON k.produk_id = p.produk_id WHERE k.user_id = '$user_id'");

    if (mysqli_num_rows($cek_keranjang) == 0) {
        echo "<script>alert('Keranjang kosong!');window.location='produk.php';</script>";
        exit;
    }

    while ($row = mysqli_fetch_assoc($cek_keranjang)) {
        // Validasi Stok per Item
        if ($row['qty'] > $row['stok']) {
            echo "<script>alert('Stok produk " . $row['nama_produk'] . " tidak cukup! Sisa: " . $row['stok'] . ". Silahkan edit keranjang.');window.location='keranjang.php';</script>";
            exit;
        }
        
        $list_belanja[] = [
            'produk_id' => $row['produk_id'],
            'nama_produk' => $row['nama_produk'],
            'harga' => $row['harga'],
            'qty' => $row['qty'],
            'subtotal' => $row['harga'] * $row['qty']
        ];
        $total_belanja += ($row['harga'] * $row['qty']);
    }
}


// --- PROSES SIMPAN PESANAN (SAAT TOMBOL DIKLIK) ---
if (isset($_POST['buat_pesanan'])) {
    $nama_penerima = mysqli_real_escape_string($koneksi, $_POST['nama_penerima']);
    $no_hp         = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat        = mysqli_real_escape_string($koneksi, $_POST['alamat_pengiriman']);
    $kode_pos      = mysqli_real_escape_string($koneksi, $_POST['kode_pos']);
    $metode        = mysqli_real_escape_string($koneksi, $_POST['metode_pembayaran']);
    
    $invoice = "INV-" . date('Ymd') . rand(100,999);
    $tanggal = date('Y-m-d H:i:s');
    $status  = 'menunggu_pembayaran';

    // 1. Simpan Header Pesanan
    $query_sql = "INSERT INTO pesanan 
        (user_id, nama_penerima, no_hp, tanggal_pesan, total_harga, metode_pembayaran, status_pesanan, alamat_pengiriman, kode_pos, invoice) 
        VALUES 
        ('$user_id', '$nama_penerima', '$no_hp', '$tanggal', '$total_belanja', '$metode', '$status', '$alamat', '$kode_pos', '$invoice')";

    if (mysqli_query($koneksi, $query_sql)) {
        $pesanan_id_baru = mysqli_insert_id($koneksi);

        // 2. Simpan Detail & Kurangi Stok
        foreach ($list_belanja as $item) {
            $pid = $item['produk_id'];
            $qty = $item['qty'];
            $harga = $item['harga'];

            // Insert Detail
            mysqli_query($koneksi, "INSERT INTO detail_pesanan (pesanan_id, produk_id, qty, harga_satuan) VALUES ('$pesanan_id_baru', '$pid', '$qty', '$harga')");
            
            // Update Stok di Tabel Produk
            mysqli_query($koneksi, "UPDATE produk SET stok = stok - $qty WHERE produk_id='$pid'");
        }

        // 3. Hapus Keranjang (HANYA JIKA MODE KERANJANG)
        // Kalau beli langsung, keranjang orang lain/item lain jangan dihapus
        if ($mode_beli == 'keranjang') {
            mysqli_query($koneksi, "DELETE FROM keranjang WHERE user_id='$user_id'");
        }

        echo "<script>alert('Pesanan Berhasil!');window.location='pesanan_detail.php?id=$pesanan_id_baru';</script>";
    } else {
        echo "<script>alert('Gagal: ".mysqli_error($koneksi)."');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout - motoGT</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .checkout-container { display:flex; gap:30px; flex-wrap:wrap; }
        .checkout-left { flex:2; min-width: 300px; }
        .checkout-right { flex:1; min-width: 250px; }
        .summary-box { background:white; padding:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.05); }
        .item-list { border-bottom: 1px dashed #ccc; margin-bottom: 15px; padding-bottom: 15px; }
        .item-row { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 5px; color: #555; }
        .form-row { display: flex; gap: 15px; }
        .form-row .form-group { flex: 1; }
    </style>
</head>
<body>

<div class="dashboard">
    <div class="sidebar">
        <h2>motoGT</h2>
        <ul>
            <li><a href="produk.php">Produk</a></li>
            <li><a href="kategori.php">Kategori</a></li>
            <li><a href="keranjang.php">Keranjang</a></li>
            <li><a href="pesanan.php">Pesanan Saya</a></li>
            <li class="logout"><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="admin-container">
            <h2 style="color:#0b1d3a; margin-bottom:20px;">Checkout Pengiriman</h2>

            <form method="POST" class="checkout-container" action="?<?= $_SERVER['QUERY_STRING'] ?>">
                
                <div class="checkout-left">
                    <div class="admin-form" style="max-width:100%;">
                        <h3 style="margin-bottom:15px; font-size:16px; border-bottom:1px solid #eee; padding-bottom:10px;">Data Penerima</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Nama Penerima</label>
                                <input type="text" name="nama_penerima" required placeholder="Nama lengkap..." value="<?= $_SESSION['nama'] ?? '' ?>">
                            </div>
                            <div class="form-group">
                                <label>No. Handphone / WA</label>
                                <input type="number" name="no_hp" required placeholder="08xxxxxxxx">
                            </div>
                        </div>

                        <h3 style="margin-bottom:15px; font-size:16px; border-bottom:1px solid #eee; padding-bottom:10px; margin-top:20px;">Alamat Tujuan</h3>
                        <div class="form-group">
                            <label>Alamat Lengkap</label>
                            <textarea name="alamat_pengiriman" rows="3" required placeholder="Jalan, RT/RW, No Rumah..."></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Kode Pos</label>
                                <input type="number" name="kode_pos" required placeholder="Contoh: 12345">
                            </div>
                            <div class="form-group">
                                <label>Metode Pembayaran</label>
                                <select name="metode_pembayaran" required>
                                    <option value="Transfer Bank">Transfer Bank</option>
                                    <option value="COD">COD (Bayar di Tempat)</option>
                                    <option value="E-Wallet">E-Wallet</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="checkout-right">
                    <div class="summary-box">
                        <h3>Ringkasan Pesanan</h3>
                        
                        <div class="item-list">
                            <?php foreach($list_belanja as $b): ?>
                            <div class="item-row">
                                <span><?= $b['nama_produk'] ?> (x<?= $b['qty'] ?>)</span>
                                <span>Rp <?= number_format($b['subtotal']) ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <div style="display:flex; justify-content:space-between; margin:15px 0;">
                            <span>Total Tagihan</span>
                            <span style="font-weight:bold; color:#1e40af;">Rp <?= number_format($total_belanja,0,',','.') ?></span>
                        </div>
                        <button type="submit" name="buat_pesanan" class="btn-primary full-width">Buat Pesanan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>