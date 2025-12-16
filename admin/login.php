<?php
session_start();
include 'connect.php'; // koneksi PDO

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        // Gunakan prepared statement PDO
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // cek password
            if (password_verify($password, $user['password'])) {
                session_regenerate_id(true); // cegah session fixation
                $_SESSION['username'] = $user['username'];
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Username tidak ditemukan!";
        }
    } else {
        $error = "Silakan isi semua field!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | PalmKost</title>
  <link rel="stylesheet" href="../assets/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="body-login">
  <div class="page-wrapper">
    <header class="site-header">
    <div class="header-wrap">
      <div class="brand">PalmKost</div>
      <nav class="navbar-login">
        <ul class="nav-links">
          <li><a class="active" href="../index.php"><i class="fa-solid fa-house"></i> Home</a></li>
        </ul>
      </nav>
    </div>
</header>

    <main class="main-content">
      <div class="login-container">
    <i class="fa-solid fa-user brand-icon"></i>
    <h2>Login Admin</h2>
    <p>Silakan masuk untuk mengakses dashboard PalmKost</p>

    <?php if (isset($error)): ?>
      <div class="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" name="login" class="btn-login">Masuk</button>
    </form>
  </div>
    </main>

    <?php require "../comp/footer.php" ?>
  </div>
</body>
</html>
