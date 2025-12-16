<?php
// catatan.php - lihat & tambah catatan aktivitas (Masuk/Keluar)
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if (!isset($_SESSION['username'])) { header('Location: login.php'); exit(); }
include 'connect.php';

// Tambah catatan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_catatan'])) {
  $idpeng = (int)$_POST['idpenghuni'];
  $idkam = (int)$_POST['idkamar'];
  $aktivitas = ($_POST['aktivitas'] === 'Keluar') ? 'Keluar' : 'Masuk';
  $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);

  mysqli_query($conn, "INSERT INTO note (idpenghuni,idkamar,aktivitas,tanggal) VALUES ($idpeng,$idkam,'$aktivitas','$tanggal')");

  if ($aktivitas === 'Keluar') {
    mysqli_query($conn, "UPDATE kamars SET status='Kosong', idpenghuni=NULL WHERE idkamar=$idkam");
    mysqli_query($conn, "UPDATE penghunii SET tglkeluar='$tanggal' WHERE idpenghuni=$idpeng");
  } else {
    // Masuk
    mysqli_query($conn, "UPDATE kamars SET status='Terisi', idpenghuni=$idpeng WHERE idkamar=$idkam");
    mysqli_query($conn, "UPDATE penghunii SET tglmasuk='$tanggal' WHERE idpenghuni=$idpeng");
  }

  header('Location: catatan.php'); exit();
}

// Ambil list catatan
$all = mysqli_query($conn, "SELECT n.*, p.nama AS nama_penghuni, k.namakamar FROM note n LEFT JOIN penghunii p ON n.idpenghuni=p.idpenghuni LEFT JOIN kamars k ON n.idkamar=k.idkamar ORDER BY n.tanggal DESC, n.idnote DESC");

// list penghuni & kamar utk form
$penghuni_list = mysqli_query($conn, "SELECT * FROM penghunii ORDER BY nama ASC");
$kamar_list = mysqli_query($conn, "SELECT * FROM kamars ORDER BY namakamar ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Catatan Aktivitas - PalmKost</title>
  <link rel="stylesheet" href="../assets/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body class="dark">
  <header class="site-header"><div class="wrap"><div class="brand">PalmKost</div>
    <nav class="navbar">
      <a href="dashboard.php" alt="Dashboard"><i class="fa fa-chart-line"></i></a>
  <a href="kamar.php" alt="Data Kamar"><i class="fa fa-door-open"></i></a>
  <a href="penghuni.php" alt="Data Penghuni"><i class="fa fa-users"></i></a>
  <a href="logout.php" alt="Logout"><i class="fa fa-sign-out-alt"></i></a>
    </nav></div>
  </header>

  <main class="wrap" style="margin-top:30px;">
    <section class="section">
      <h2 class="section-title">Catatan Aktivitas</h2>
      <p><button class="btn" id="add-note">+ Tambah Catatan</button></p>

      <div class="card">
        <table class="table">
          <thead><tr><th>ID</th><th>Penghuni</th><th>Kamar</th><th>Aktivitas</th><th>Tanggal</th></tr></thead>
          <tbody>
            <?php while ($r = mysqli_fetch_assoc($all)): ?>
              <tr>
                <td><?php echo $r['idnote']; ?></td>
                <td><?php echo htmlspecialchars($r['nama_penghuni'] ?? '-'); ?></td>
                <td><?php echo htmlspecialchars($r['namakamar'] ?? '-'); ?></td>
                <td><?php echo $r['aktivitas']; ?></td>
                <td><?php echo $r['tanggal']; ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>


  <footer class="site-footer"><div class="wrap"><p>&copy; <?php echo date('Y'); ?> PalmKost</p></div></footer>

  <script src="assets/script.js" defer></script>
</body>
</html>
