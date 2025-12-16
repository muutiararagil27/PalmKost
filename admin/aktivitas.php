<?php
session_start();
if (!isset($_SESSION['username'])) { header('Location: login.php'); exit(); }
include 'connect.php';

// Ambil data aktivitas
$stmt = $conn->query("SELECT a.*, h.nama, k.namakamar 
                      FROM aktivitas a 
                      LEFT JOIN penghuni h ON a.idpenghuni=h.idpenghuni 
                      LEFT JOIN kamar k ON a.idkamar=k.idkamar 
                      ORDER BY a.idaktivitas DESC");
$list = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Aktivitas - PalmKost</title>
  <link rel="stylesheet" href="../assets/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dark">
<?php require "../comp/header.php" ?>
<div class="page-wrapper">
  <main class="main-content">
    <section class="rooms">
      <h2 class="section-title">Log Aktivitas</h2>
      <table class="table-kamar">
        <thead>
  <tr>
    <th>ID</th>
    <th>Penghuni</th>
    <th>Kamar</th>
    <th>Aktivitas</th>
    <th>Tanggal</th>
  </tr>
</thead>

        <tbody>
  <?php foreach($list as $r): ?>
  <tr>
    <td><?= $r['idaktivitas'] ?></td>
    <td><?= htmlspecialchars($r['nama']) ?></td>
    <td><?= htmlspecialchars($r['namakamar']) ?></td>
    <td><?= $r['aktivitas'] ?></td>
    <td><?= $r['tanggal'] ?></td>
  </tr>
  <?php endforeach ?>
</tbody>

      </table>
    </section>
  </main>
<?php require "../comp/footer.php" ?>
</div>
</body>
</html>
