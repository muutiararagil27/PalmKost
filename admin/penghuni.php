<?php
session_start();
if (!isset($_SESSION['username'])) {
  header('Location: login.php');
  exit();
}
include 'connect.php';

// Tambah penghuni
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_penghuni'])) {
  $nama = $_POST['nama'];
  $nohp = $_POST['nohp'];
  $tglmasuk = $_POST['tglmasuk'];
  $idkamar = (int)$_POST['idkamar'];

  $stmt = $conn->prepare("INSERT INTO penghuni (nama,nohp,idkamar,tglmasuk,created_at) VALUES (?,?,?,?,NOW())");
  $stmt->execute([$nama,$nohp,$idkamar,$tglmasuk]);
  $newid = $conn->lastInsertId();

  $conn->prepare("UPDATE kamar SET status='Terisi' WHERE idkamar=?")->execute([$idkamar]);
  $conn->prepare("INSERT INTO aktivitas (idpenghuni,idkamar,aktivitas,tanggal,created_at) VALUES (?,?,?,?,NOW())")
       ->execute([$newid,$idkamar,'Masuk',$tglmasuk]);

  header('Location: penghuni.php');
  exit();
}

// Edit penghuni
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_penghuni'])) {
  $id = (int)$_POST['idpenghuni'];
  $nama = $_POST['nama'];
  $nohp = $_POST['nohp'];
  $tglkeluar = !empty($_POST['tglkeluar']) ? $_POST['tglkeluar'] : null;

  $stmt = $conn->prepare("UPDATE penghuni SET nama=?, nohp=?, tglkeluar=? WHERE idpenghuni=?");
  $stmt->execute([$nama,$nohp,$tglkeluar,$id]);

  if ($tglkeluar) {
    $stmt = $conn->prepare("SELECT idkamar FROM penghuni WHERE idpenghuni=?");
    $stmt->execute([$id]);
    $idkamar = $stmt->fetchColumn() ?: 0;

    if ($idkamar) {
      $conn->prepare("UPDATE kamar SET status='Kosong' WHERE idkamar=?")->execute([$idkamar]);
      $conn->prepare("INSERT INTO aktivitas (idpenghuni,idkamar,aktivitas,tanggal,created_at) VALUES (?,?,?,?,NOW())")
           ->execute([$id,$idkamar,'Keluar',$tglkeluar]);
    }
  }
  header('Location: penghuni.php');
  exit();
}

// Hapus penghuni
if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  $stmt = $conn->prepare("SELECT idkamar FROM penghuni WHERE idpenghuni=?");
  $stmt->execute([$id]);
  $idkamar = $stmt->fetchColumn() ?: 0;

  if ($idkamar) {
    $conn->prepare("UPDATE kamar SET status='Kosong' WHERE idkamar=?")->execute([$idkamar]);
  }
  $conn->prepare("DELETE FROM penghuni WHERE idpenghuni=?")->execute([$id]);
  header('Location: penghuni.php');
  exit();
}

// Ambil data penghuni + nama kamar
$stmt = $conn->query("
  SELECT p.*, k.namakamar 
  FROM penghuni p 
  LEFT JOIN kamar k ON p.idkamar = k.idkamar 
  ORDER BY p.idpenghuni ASC
");
$penghuni = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil kamar kosong untuk pilihan
$stmt = $conn->query("SELECT * FROM kamar WHERE status='Kosong' ORDER BY idkamar ASC");
$kamar_kosong = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Data Penghuni - PalmKost</title>
  <link rel="stylesheet" href="../assets/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dark">
  <?php require "../comp/header.php" ?>
  <div class="page-wrapper">
    <main class="main-content">
      <section class="rooms">
        <h2 class="section-title">Daftar Penghuni</h2>
        <p><a href="#" class="btn-primary" onclick="openModal('modalTambah')"><i class="fa fa-plus"></i> Tambah Penghuni</a></p>

        <!-- Tabel Penghuni -->
        <table class="table-kamar">
  <thead>
    <tr>
      <th>ID</th>
      <th>Nama</th>
      <th>No HP</th>
      <th>Tgl Masuk</th>
      <th>Tgl Keluar</th>
      <th>Kamar</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($penghuni as $p): ?>
    <tr>
      <td><?= $p['idpenghuni'] ?></td>
      <td><?= htmlspecialchars($p['nama']) ?></td>
      <td><?= htmlspecialchars($p['nohp']) ?></td>
      <td><?= $p['tglmasuk'] ?></td>
      <td><?= ($p['tglkeluar'] && $p['tglkeluar'] !== '0000-00-00') ? $p['tglkeluar'] : '-' ?></td>
      <td><?= htmlspecialchars($p['namakamar'] ?? '-') ?></td>
      <td class="room-actions">
  <a href="#" class="btn-edit" onclick="openEditPenghuni(<?= $p['idpenghuni'] ?>,'<?= addslashes($p['nama']) ?>','<?= addslashes($p['nohp']) ?>','<?= $p['tglkeluar'] ?>')">Edit</a>
  <a href="?delete=<?= $p['idpenghuni'] ?>" onclick="return confirm('Hapus penghuni ini?')" class="btn-hapus">Hapus</a>
</td>


    </tr>
    <?php endforeach ?>
  </tbody>
</table>
      </section>
    </main>

    <!-- Modal Tambah Penghuni -->
<div id="modalTambah" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('modalTambah')">&times;</span>
    <h2 class="modal-title">Tambah Penghuni</h2>
    <form method="post" class="form-penghuni">
      <div class="form-group">
        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama" required>
      </div>
      <div class="form-group">
        <label for="nohp">No HP</label>
        <input type="text" id="nohp" name="nohp" required>
      </div>
      <div class="form-group">
        <label for="tglmasuk">Tanggal Masuk</label>
        <input type="date" id="tglmasuk" name="tglmasuk" required>
      </div>
      <div class="form-group">
        <label for="idkamar">Pilih Kamar</label>
        <select id="idkamar" name="idkamar" required>
          <option value="">-- Pilih Kamar Kosong --</option>
          <?php foreach ($kamar_kosong as $k): ?>
            <option value="<?= $k['idkamar'] ?>"><?= htmlspecialchars($k['namakamar']) ?> - Rp <?= number_format($k['harga'],0,',','.') ?></option>
          <?php endforeach ?>
        </select>
      </div>
      <button type="submit" name="tambah_penghuni" class="btn-primary">Simpan</button>
    </form>
  </div>
</div>


    <!-- Modal Edit Penghuni -->
    <!-- Modal Edit Penghuni -->
<div id="modalEdit" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeModal('modalEdit')">&times;</span>
    <h2 class="modal-title">Edit Penghuni</h2>
    <form method="post" class="form-penghuni">
      <input type="hidden" id="edit_idpenghuni" name="idpenghuni">

      <div class="form-group">
        <label for="edit_nama">Nama</label>
        <input type="text" id="edit_nama" name="nama" required>
      </div>

      <div class="form-group">
        <label for="edit_nohp">No HP</label>
        <input type="text" id="edit_nohp" name="nohp" required>
      </div>

      <div class="form-group">
        <label for="edit_tglkeluar">Tanggal Keluar</label>
        <input type="date" id="edit_tglkeluar" name="tglkeluar">
      </div>

      <div class="form-group">
        <label for="edit_idkamar">Kamar</label>
        <select id="edit_idkamar" name="idkamar" required>
          <option value="">-- Pilih Kamar --</option>
          <?php
          $all_kamar = $conn->query("SELECT * FROM kamar ORDER BY namakamar ASC")->fetchAll(PDO::FETCH_ASSOC);
          foreach ($all_kamar as $k): ?>
            <option value="<?= $k['idkamar'] ?>"><?= htmlspecialchars($k['namakamar']) ?> - Rp <?= number_format($k['harga'],0,',','.') ?></option>
          <?php endforeach ?>
        </select>
      </div>

      <button type="submit" name="edit_penghuni" class="btn-primary">Update</button>
    </form>
  </div>
</div>


    <?php require "../comp/footer.php" ?>
  </div>

    <script>
    function openModal(id) { 
      document.getElementById(id).style.display = "block"; 
    }
    function closeModal(id) { 
      document.getElementById(id).style.display = "none"; 
    }
    window.onclick = function(event) {
      const modalTambah = document.getElementById("modalTambah");
      const modalEdit = document.getElementById("modalEdit");
      if (event.target == modalTambah) modalTambah.style.display = "none";
      if (event.target == modalEdit) modalEdit.style.display = "none";
    }

    // isi form edit dengan data penghuni
    function openEditPenghuni(id,nama,nohp,tglkeluar){
  document.getElementById("edit_idpenghuni").value = id;
  document.getElementById("edit_nama").value = nama;
  document.getElementById("edit_nohp").value = nohp;
  document.getElementById("edit_tglkeluar").value = tglkeluar || "";
  openModal("modalEdit");
}
  </script>
</body>
</html>
