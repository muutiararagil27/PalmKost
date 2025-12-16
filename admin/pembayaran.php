<?php
session_start();
if (!isset($_SESSION['username'])) { header('Location: login.php'); exit(); }
include 'connect.php';

// Tambah pembayaran
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['tambah_bayar'])) {
  $idpenghuni = (int)$_POST['idpenghuni'];
  $idkamar = (int)$_POST['idkamar'];
  $bulan = $_POST['bulan'];
  $tahun = $_POST['tahun'];
  $jumlah = (int)$_POST['jumlah'];
  $metode = $_POST['metode'];
  $status = $_POST['status'];

  $stmt = $conn->prepare("INSERT INTO pembayaran (idpenghuni,idkamar,bulan,tahun,jumlah,metode,status,created_at) 
                          VALUES (?,?,?,?,?,?,?,NOW())");
  $stmt->execute([$idpenghuni,$idkamar,$bulan,$tahun,$jumlah,$metode,$status]);
  header('Location: pembayaran.php'); exit();
}

// Hapus pembayaran
if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  $conn->prepare("DELETE FROM pembayaran WHERE idbayar=?")->execute([$id]);
  header('Location: pembayaran.php'); exit();
}

// Ambil data pembayaran
$stmt = $conn->query("SELECT p.*, h.nama, k.namakamar 
                      FROM pembayaran p 
                      LEFT JOIN penghuni h ON p.idpenghuni=h.idpenghuni 
                      LEFT JOIN kamar k ON p.idkamar=k.idkamar 
                      ORDER BY p.idbayar DESC");
$list = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil penghuni + kamar untuk pilihan
$penghuni = $conn->query("SELECT * FROM penghuni ORDER BY nama ASC")->fetchAll(PDO::FETCH_ASSOC);
$kamar = $conn->query("SELECT * FROM kamar ORDER BY namakamar ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Pembayaran - PalmKost</title>
  <link rel="stylesheet" href="../assets/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dark">
<?php require "../comp/header.php" ?>
<div class="page-wrapper">
  <main class="main-content">
    <section class="rooms">
      <h2 class="section-title">Data Pembayaran</h2>
      <p><a href="#" class="btn-primary" onclick="openModal('modalBayar')"><i class="fa fa-plus"></i> Tambah Pembayaran</a></p>

      <table class="table-kamar">
        <thead>
          <tr><th>ID</th><th>Penghuni</th><th>Kamar</th><th>Bulan</th><th>Tahun</th><th>Jumlah</th><th>Metode</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          <?php foreach($list as $r): ?>
          <tr>
            <td><?= $r['idbayar'] ?></td>
            <td><?= htmlspecialchars($r['nama']) ?></td>
            <td><?= htmlspecialchars($r['namakamar']) ?></td>
            <td><?= $r['bulan'] ?></td>
            <td><?= $r['tahun'] ?></td>
            <td>Rp <?= number_format($r['jumlah'],0,',','.') ?></td>
            <td><?= $r['metode'] ?></td>
            <td><?= $r['status'] ?></td>
            <td class="room-actions">
              <a href="?delete=<?= $r['idbayar'] ?>" class="btn-hapus" onclick="return confirm('Hapus pembayaran ini?')">Hapus</a>
            </td>
          </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </section>
  </main>

  <!-- Modal Tambah Pembayaran -->
  <div id="modalBayar" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal('modalBayar')">&times;</span>
      <h2 class="modal-title">Tambah Pembayaran</h2>
      <form method="post">
        <div class="form-group">
          <label>Penghuni</label>
          <select name="idpenghuni" required>
            <?php foreach($penghuni as $h): ?>
              <option value="<?= $h['idpenghuni'] ?>"><?= htmlspecialchars($h['nama']) ?></option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="form-group">
          <label>Kamar</label>
          <select name="idkamar" required>
            <?php foreach($kamar as $k): ?>
              <option value="<?= $k['idkamar'] ?>"><?= htmlspecialchars($k['namakamar']) ?></option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="form-group"><label>Bulan</label><input type="text" name="bulan" required></div>
        <div class="form-group"><label>Tahun</label><input type="number" name="tahun" required></div>
        <div class="form-group"><label>Jumlah</label><input type="number" name="jumlah" required></div>
        <div class="form-group">
          <label>Metode</label>
          <select name="metode" required>
            <option value="Tunai">Tunai</option>
            <option value="Transfer">Transfer</option>
            <option value="QRIS">QRIS</option>
          </select>
        </div>
        <div class="form-group">
          <label>Status</label>
          <select name="status" required>
            <option value="Lunas">Lunas</option>
            <option value="Belum">Belum</option>
          </select>
        </div>
        <button type="submit" name="tambah_bayar" class="btn-primary">Simpan</button>
      </form>
    </div>
  </div>

<?php require "../comp/footer.php" ?>
</div>
<script>
function openModal(id){document.getElementById(id).style.display="block";}
function closeModal(id){document.getElementById(id).style.display="none";}
window.onclick=function(e){['modalBayar'].forEach(id=>{let m=document.getElementById(id);if(e.target==m)m.style.display="none";});}
</script>
</body>
</html>
