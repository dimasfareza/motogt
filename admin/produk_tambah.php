<?php
session_start();
include '../config/koneksi.php';

// Cek login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

if (isset($_POST['simpan'])) {
    $nama           = $_POST['nama'];
    $kategori_id    = $_POST['kategori_id']; 
    $kategori_baru  = $_POST['kategori_baru'];
    
    // LOGIKA HARGA: Buang titik sebelum simpan ke database (Contoh: 100.000 -> 100000)
    $harga_raw      = $_POST['harga'];
    $harga          = str_replace('.', '', $harga_raw); 
    
    $stok           = $_POST['stok'];
    $deskripsi      = $_POST['deskripsi'];
    $status         = $_POST['status'];

    // LOGIKA KATEGORI: Prioritaskan kategori baru jika diisi
    if (!empty($kategori_baru)) {
        // 1. Simpan kategori baru dulu
        $insert_kat = mysqli_query($koneksi, "INSERT INTO kategori (nama_kategori) VALUES ('$kategori_baru')");
        if ($insert_kat) {
            // 2. Ambil ID dari kategori yang barusan dibuat
            $kategori_id = mysqli_insert_id($koneksi);
        } else {
            echo "<script>alert('Gagal membuat kategori baru!');</script>";
            exit;
        }
    } 
    // Jika kategori baru kosong, pastikan dropdown dipilih
    elseif (empty($kategori_id)) {
        echo "<script>alert('Pilih kategori atau buat baru!'); window.history.back();</script>";
        exit;
    }

    // UPLOAD GAMBAR
    $gambar = $_FILES['gambar']['name'];
    
    if($gambar != "") {
        $ekstensi_diperbolehkan = array('png','jpg','jpeg');
        $x = explode('.', $gambar);
        $ekstensi = strtolower(end($x));
        $file_tmp = $_FILES['gambar']['tmp_name'];
        $nama_gambar_baru = time() . '-' . $gambar; // Nama unik
        
        if(in_array($ekstensi, $ekstensi_diperbolehkan) === true){
            move_uploaded_file($file_tmp, "../uploads/" . $nama_gambar_baru);
            
            // Simpan Produk
            $query = "INSERT INTO produk (kategori_id, nama_produk, harga, stok, deskripsi, gambar, status) 
                      VALUES ('$kategori_id', '$nama', '$harga', '$stok', '$deskripsi', '$nama_gambar_baru', '$status')";
            
            $result = mysqli_query($koneksi, $query);

            if($result){
                echo "<script>alert('Produk berhasil ditambahkan!');window.location='produk.php';</script>";
            } else {
                die("Query Error: ".mysqli_error($koneksi));
            }
        } else {
            echo "<script>alert('Format gambar harus JPG/PNG!');</script>";
        }
    } else {
        echo "<script>alert('Wajib upload gambar!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="dashboard">
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="produk.php">Data Produk</a></li>
            <li><a href="kategori.php">Kategori</a></li>
            <li><a href="pesanan.php">Pesanan</a></li>
            <li><a href="laporan_penjualan.php">Laporan Penjualan</a></li>
            <li class="logout"><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="admin-container">
            <div class="content-header">
                <h2>Tambah Produk</h2>
                <a href="produk.php" class="btn-danger" style="text-decoration:none;">Kembali</a>
            </div>

            <div class="form-wrapper">
                <form method="POST" enctype="multipart/form-data" class="admin-form">
                    
                    <div class="form-group">
                        <label>Nama Produk</label>
                        <input type="text" name="nama" required>
                    </div>

                    <div class="form-row" style="align-items: flex-end;">
                        <div class="form-group half">
                            <label>Pilih Kategori Lama</label>
                            <select name="kategori_id" id="selectKategori">
                                <option value="">-- Pilih --</option>
                                <?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
                                    <option value="<?= $k['kategori_id'] ?>"><?= $k['nama_kategori'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        
                        <div class="form-group" style="padding-bottom: 12px; font-weight:bold; color:#888;">
                            ATAU
                        </div>

                        <div class="form-group half">
                            <label>Buat Kategori Baru</label>
                            <input type="text" name="kategori_baru" id="inputKategoriBaru" 
                                   placeholder="Ketik kategori baru disini..." 
                                   style="border-color: #1e40af; background-color: #f0f9ff;">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group half">
                            <label>Harga (Rp)</label>
                            <input type="text" name="harga" id="inputHarga" placeholder="Contoh: 150.000" required>
                        </div>
                        <div class="form-group half">
                            <label>Stok</label>
                            <input type="number" name="stok" placeholder="0" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Gambar</label>
                        <input type="file" name="gambar" required>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>

                    <button type="submit" name="simpan" class="btn-primary full-width">Simpan Produk</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. Script Format Rupiah (Titik Otomatis)
    var inputHarga = document.getElementById('inputHarga');
    
    inputHarga.addEventListener('keyup', function(e){
        // Tambahkan 'Rp ' di depannya jika mau, tapi disini kita cuma angka & titik
        inputHarga.value = formatRupiah(this.value);
    });

    function formatRupiah(angka, prefix){
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
        split   = number_string.split(','),
        sisa    = split[0].length % 3,
        rupiah  = split[0].substr(0, sisa),
        ribuan  = split[0].substr(sisa).match(/\d{3}/gi);

        if(ribuan){
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return rupiah;
    }

    // 2. Script UX Kategori (Opsional)
    // Jika user ketik kategori baru, dropdown kategori lama di-reset biar gak bingung
    var inputBaru = document.getElementById('inputKategoriBaru');
    var selectLama = document.getElementById('selectKategori');

    inputBaru.addEventListener('input', function() {
        if(this.value.length > 0) {
            selectLama.value = ""; // Reset dropdown
            selectLama.disabled = true; // Disable dropdown sementara
        } else {
            selectLama.disabled = false; // Enable lagi kalau dihapus
        }
    });
</script>

</body>
</html>