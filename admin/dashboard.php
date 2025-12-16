<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if (!isset($_SESSION['username'])) {
  header('Location: login.php');
  exit();
}
include 'connect.php'; // koneksi PDO

// Statistik
$total_kamar = $conn->query("SELECT COUNT(*) FROM kamar")->fetchColumn();
$terisi = $conn->query("SELECT COUNT(*) FROM kamar WHERE status='Terisi'")->fetchColumn();
$kosong = $conn->query("SELECT COUNT(*) FROM kamar WHERE status='Kosong'")->fetchColumn();
$total_penghuni = $conn->query("SELECT COUNT(*) FROM penghuni")->fetchColumn();

// Aktivitas terbaru
$sql = "SELECT a.*, p.nama AS nama, k.namakamar
        FROM aktivitas a
        LEFT JOIN penghuni p ON a.idpenghuni = p.idpenghuni
        LEFT JOIN kamar k ON a.idkamar = k.idkamar
        ORDER BY a.tanggal DESC, a.idaktivitas DESC
        LIMIT 8";
$latest = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);


// Total pembayaran lunas
$total_pembayaran = $conn->query("SELECT SUM(jumlah) FROM pembayaran WHERE status='Lunas'")->fetchColumn() ?? 0;

// Pembayaran bulan ini
$stmt = $conn->prepare("SELECT SUM(jumlah) FROM pembayaran WHERE status='Lunas' AND bulan=? AND tahun=?");
$stmt->execute([date('m'), date('Y')]);
$pembayaran_bulan_ini = $stmt->fetchColumn() ?? 0;

// Pembayaran belum lunas
$belum_lunas = $conn->query("SELECT COUNT(*) FROM pembayaran WHERE status='Belum'")->fetchColumn();

?>



<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard - PalmKost</title>
  <link rel="stylesheet" href="../assets/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="dark">
  <?php require "../comp/header.php" ?>
  <div class="page-wrapper">
    <!-- Konten utama -->
    <main class="main-content">
      <section class="section">
        <h2 class="section-title">Dashboard</h2>

        <!-- Statistik -->
        <div class="cards">
          <div class="card">
            <h3>Total Kamar</h3>
            <p>
              <?= $total_kamar ?>
            </p>
          </div>
          <div class="card">
            <h3>Kamar Terisi</h3>
            <p class="tag-terisi">
              <?= $terisi ?>
            </p>
          </div>
          <div class="card">
            <h3>Kamar Kosong</h3>
            <p class="tag-kosong">
              <?= $kosong ?>
            </p>
          </div>
          <div class="card">
            <h3>Penghuni</h3>
            <p>
              <?= $total_penghuni ?>
            </p>
          </div>
          <div class="card">
            <h3>Total Pemasukan</h3>
            <p>Rp
              <?= number_format($total_pembayaran,0,',','.') ?>
            </p>
          </div>
          <div class="card">
            <h3>Pemasukan Bulan Ini</h3>
            <p>Rp
              <?= number_format($pembayaran_bulan_ini,0,',','.') ?>
            </p>
          </div>
          <div class="card">
            <h3>Belum Lunas</h3>
            <p class="tag-kosong">
              <?= $belum_lunas ?> pembayaran
            </p>
          </div>
        </div>


        <!-- Aktivitas di bawah -->
        <h3 class="section-title">Aktivitas Terbaru</h3>
        <div class="card">
          <table class="table">
            <thead>
              <tr>
                <th>Penghuni</th>
                <th>Kamar</th>
                <th>Aktivitas</th>
                <th>Tanggal</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($latest)): ?>
              <?php foreach ($latest as $r): ?>
              <tr>
                <td>
                  <?= htmlspecialchars($r['nama'] ?? '-') ?>
                </td>
                <td>
                  <?= htmlspecialchars($r['namakamar'] ?? '-') ?>
                </td>
                <td>
                  <?= htmlspecialchars($r['aktivitas']) ?>
                </td>
                <td>
                  <?= htmlspecialchars($r['tanggal']) ?>
                </td>
              </tr>
              <?php endforeach ?>
              <?php else: ?>
              <tr>
                <td colspan="4">Belum ada catatan aktivitas.</td>
              </tr>
              <?php endif ?>
            </tbody>
          </table>
          <p class="table-footer"><a class="link" href="catatan.php">Lihat Semua Catatan →</a></p>
        </div>
      </section>
    </main>

   <?php require "../comp/footer.php" ?>
  </div>
</body>



</html>