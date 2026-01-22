<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$query = mysqli_query($koneksi, "SELECT * FROM users ORDER BY user_id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Manajemen Users | motoGT</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="dashboard">

  <div class="sidebar">
    <h2>motoGT</h2>
    <ul>
      <li><a href="dashboard.php">Dashboard</a></li>
      <li><a href="users.php" style="background-color: rgba(255,255,255,0.1);">Users</a></li>
      <li><a href="produk.php">Produk</a></li>
      <li><a href="kategori.php">Kategori</a></li>
      <li><a href="pesanan.php">Pesanan</a></li>
      <li><a href="laporan_penjualan.php">Laporan Penjualan</a></li>
      <li class="logout"><a href="../logout.php">Logout</a></li>
    </ul>
  </div>

  <div class="content">
    <div class="admin-container">
        <h2>Manajemen Users</h2>
        
        <div class="table-wrapper" style="margin-top: 20px;">
          <table class="admin-table">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (mysqli_num_rows($query) > 0) { ?>
                <?php $no = 1; while ($u = mysqli_fetch_assoc($query)) { ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($u['nama']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td>
                      <span class="badge <?= $u['role'] == 'admin' ? 'admin' : 'customer' ?>">
                        <?= ucfirst($u['role']) ?>
                      </span>
                    </td>
                    <td>
                      <?php if ($u['user_id'] != $_SESSION['user_id']) { ?>
                        <a href="users_hapus.php?id=<?= $u['user_id'] ?>"
                           class="btn-delete"
                           onclick="return confirm('Yakin ingin menghapus user ini?')">
                           Hapus
                        </a>
                      <?php } else { ?>
                        <em style="color: gray;">Akun Anda</em>
                      <?php } ?>
                    </td>
                  </tr>
                <?php } ?>
              <?php } else { ?>
                <tr><td colspan="5" style="text-align:center;">Data user belum tersedia</td></tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
    </div>
  </div>
</div>

</body>
</html>