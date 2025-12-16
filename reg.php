<?php
session_start();
include 'admin/connect.php'; // koneksi PDO

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Validasi sederhana
    if (strlen($username) < 3) {
        $error = "Username minimal 3 karakter!";
    } elseif (strlen($password) < 4) {
        $error = "Password minimal 4 karakter!";
    } else {
        try {
            // Cek apakah username sudah ada
            $check = $conn->prepare("SELECT COUNT(*) FROM users WHERE username = :username");
            $check->bindParam(':username', $username, PDO::PARAM_STR);
            $check->execute();
            $exists = $check->fetchColumn();

            if ($exists > 0) {
                $error = "Username sudah digunakan, silakan pilih yang lain!";
            } else {
                // Hash password sebelum simpan
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare("INSERT INTO users (username, password, created_at) 
                                        VALUES (:username, :password, NOW())");
                $stmt->bindParam(':username', $username, PDO::PARAM_STR);
                $stmt->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
                $stmt->execute();

                $success = "Registrasi berhasil! Silakan login.";
            }
        } catch (PDOException $e) {
            // Jangan tampilkan pesan error mentah ke user
            $error = "Terjadi kesalahan saat registrasi. Silakan coba lagi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | PalmKost</title>
  <link rel="stylesheet" href="assets/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="body-register">

  <!-- Navigasi -->
  <nav class="navbar-login">
    <div class="nav-brand">PalmKost</div>
    <ul class="nav-links-login">
      <li><a href="../index.php">Beranda</a></li>
      <li><a href="login.php">Login</a></li>
    </ul>
  </nav>

  <div class="register-container">
    <i class="fa-solid fa-user-plus brand-icon"></i>
    <h2>Register Admin</h2>
    <p>Buat akun baru untuk mengakses dashboard Kost Harmoni</p>

    <?php if (isset($error)): ?>
      <div class="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (isset($success)): ?>
      <div class="alert success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" name="register" class="btn-register">Daftar</button>
    </form>
  </div>

  <!-- Footer -->
  <footer class="footer-login">
    <p>&copy; <?= date("Y") ?> PalmKost. All rights reserved.</p>
  </footer>

</body>
</html>
