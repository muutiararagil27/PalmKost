<?php
session_start();
if (!isset($_SESSION['username'])) {
  header('Location: login.php');
  exit();
}
include 'connect.php';

// Proses tambah kamar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_kamar'])) {
  $nama = $_POST['namakamar'] ?? '';
  $harga = $_POST['harga'] ?? 0;
  $fasilitas = $_POST['fasilitas'] ?? '';
  $status = $_POST['status'] ?? 'Kosong';

  if ($nama && $harga > 0 && $fasilitas && in_array($status, ['Kosong','Terisi'])) {
    $stmt = $conn->prepare("INSERT INTO kamar (namakamar, harga, fasilitas, status, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$nama, $harga, $fasilitas, $status]);
  }
}

// Proses update status kamar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
  $idkamar = (int)$_POST['idkamar'];
  $status = $_POST['status'];
  if ($idkamar && in_array($status, ['Kosong','Terisi'])) {
    $stmt = $conn->prepare("UPDATE kamar SET status=? WHERE idkamar=?");
    $stmt->execute([$status, $idkamar]);
  }
}

// Ambil data kamar
$sql = "SELECT * FROM kamar ORDER BY idkamar DESC";
$kamar = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Kamar - PalmKost</title>
  <link rel="stylesheet" href="../assets/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="dark">
  <?php require "../comp/header.php" ?>
  <div class="page-wrapper">
    <main class="main-content">
      <section class="rooms">
        <h2 class="section-title">Daftar Kamar</h2>
        <!-- Tombol trigger popup -->
        <p><a href="#" class="btn-primary" onclick="openModal()"><i class="fa fa-plus"></i> Tambah Kamar</a></p>

        <!-- Daftar kamar dalam tabel -->
        <?php if (!empty($kamar)): ?>
        <table class="table-kamar">
          <thead>
            <tr>
              <th>Nama Kamar</th>
              <th>Harga</th>
              <th>Fasilitas</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($kamar as $r): ?>
            <tr>
              <td>
                <?= htmlspecialchars($r['namakamar']) ?>
              </td>
              <td>Rp
                <?= number_format($r['harga'],0,',','.') ?> / bulan
              </td>
              <td>
                <?= htmlspecialchars($r['fasilitas']) ?>
              </td>
              <td>
                <form method="post" action="kamar.php">
                  <select name="status" onchange="this.form.submit()" class="status-dropdown">
                    <option value="Kosong" <?=$r['status']=='Kosong' ? 'selected' : '' ?>>Kosong</option>
                    <option value="Terisi" <?=$r['status']=='Terisi' ? 'selected' : '' ?>>Terisi</option>
                  </select>
                  <input type="hidden" name="idkamar" value="<?= $r['idkamar'] ?>">
                  <input type="hidden" name="update_status" value="1">
                </form>
              </td>
              <td>
                <a href="hapus_kamar.php?id=<?= $r['idkamar'] ?>" class="btn-hapus">Hapus</a>
              </td>
            </tr>
            <?php endforeach ?>
          </tbody>
        </table>

        <?php else: ?>
        <p>Tidak ada data kamar.</p>
        <?php endif ?>
      </section>
    </main>

    <!-- Popup Form -->
    <div id="modalKamar" class="modal">
      <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2 class="modal-title">Tambah Kamar</h2>
        <form method="post" class="form-kamar">
          <div class="form-group">
            <label for="namakamar">Nama Kamar</label>
            <input type="text" id="namakamar" name="namakamar" required>
          </div>

          <div class="form-group">
            <label for="harga">Harga</label>
            <input type="number" id="harga" name="harga" required>
          </div>

          <div class="form-group">
            <label for="fasilitas">Fasilitas</label>
            <textarea id="fasilitas" name="fasilitas" rows="3" required></textarea>
          </div>

          <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" required>
              <option value="Kosong">Kosong</option>
              <option value="Terisi">Terisi</option>
            </select>
          </div>

          <button type="submit" name="tambah_kamar" class="btn-primary">Simpan</button>
        </form>
      </div>
    </div>

    <?php require "../comp/footer.php" ?>
  </div>

  <script>
    function openModal() { document.getElementById("modalKamar").style.display = "block"; }
    function closeModal() { document.getElementById("modalKamar").style.display = "none"; }
    window.onclick = function (event) {
      const modal = document.getElementById("modalKamar");
      if (event.target == modal) modal.style.display = "none";
    }
  </script>
</body>

</html>