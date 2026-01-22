<?php
session_start();
include 'config/koneksi.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi,
      "SELECT * FROM users WHERE email='$email'"
    );

    $data = mysqli_fetch_assoc($query);

    if ($data && $password == $data['password']) {
        $_SESSION['user_id'] = $data['user_id'];
        $_SESSION['role'] = $data['role'];

        if ($data['role'] == 'admin') {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: customer/produk.php");
        }
        exit;
    } else {
        $error = "Email atau password salah";
    }
}

if (isset($_POST['register'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    mysqli_query($koneksi, "
        INSERT INTO users (nama, email, password, role)
        VALUES ('$nama', '$email', '$password', 'customer')
    ");

    $success = "Akun berhasil dibuat, silakan login";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login | motoGT</title>
  <link rel="stylesheet" href="style.css?v=2">
</head>
<body>

<div class="login-container">
  <div class="login-box">

    <h2><?= isset($_GET['register']) ? 'Buat Akun motoGT' : 'Login motoGT' ?></h2>

    <?php if (isset($error)) { ?>
      <p class="error"><?= $error ?></p>
    <?php } ?>

    <?php if (isset($success)) { ?>
      <p class="success"><?= $success ?></p>
    <?php } ?>

    <?php if (!isset($_GET['register'])) { ?>
      <!-- FORM LOGIN -->
      <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
      </form>

      <p class="switch">
        Belum punya akun?
        <a href="login.php?register=true">Buat Akun</a>
      </p>

    <?php } else { ?>
      <!-- FORM REGISTER -->
      <form method="POST">
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Daftar</button>
      </form>

      <p class="switch">
        Sudah punya akun?
        <a href="login.php">Login</a>
      </p>
    <?php } ?>

    <!-- 🔙 KEMBALI KE ETALASE -->
    <a href="index.php" class="btn-back">← Kembali ke Etalase</a>

  </div>
</div>

</body>
</html>