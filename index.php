<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1.0" />
  <title>PalmKost - Pengelolaan Kost</title>

  <!-- ==== CSS utama ==== -->
  <link rel="stylesheet" href="assets/style.css">

  <!-- ==== Font Awesome untuk ikon ==== -->
  <script src="https://kit.fontawesome.com/22a39e6a2b.js" crossorigin="anonymous"></script>

  <!-- ==== Script utama ==== -->
  <script defer src="assets/script.js"></script>
</head>

<body class="dark">
  <header class="site-header">
    <div class="header-wrap">
      <div class="brand">PalmKost</div>
      <nav class="navbar" id="navbar">
        <ul class="nav-links">
          <li><a class="active" href="index.php"><i class="fa-solid fa-house"></i> Home</a></li>
          <li><a href="#rooms"><i class="fa-solid fa-newspaper"></i> Kamar</a></li>
          <li><a href="#lokasi"><i class="fa-solid fa-location-dot"></i> Lokasi</a></li>
          <li><a href="#kontak"><i class="fa-solid fa-envelope"></i> Kontak</a></li>
          <li><a href="admin/login.php"><i class="fa-solid fa-user"></i> Login</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
    <section id="hero">
      <div class="hero-video-wrapper">
        <video autoplay muted loop playsinline>
          <source src="img/hero.mp4" type="video/mp4">
        </video>
      </div>

      <div class="hero-overlay">
        <h1>PalmKost — Hunian Nyaman & Strategis</h1>
        <p>Kamar bersih • Lokasi dekat kampus • Fasilitas lengkap</p>

        <div class="hero-buttons">
          <a href="#rooms">Lihat Kamar</a>
          <a href="#lokasi" class="outline">Lihat Lokasi</a>
        </div>
      </div>
    </section>


    <section id="rooms" class="rooms section">
      <h2 class="section-title">Tipe Kamar</h2>
      <div class="room-list">
        <div class="room-card">
          <img src="img/kamar1.jpg" alt="Single Non-AC">
          <h3>Single Non-AC</h3>
          <p>Kasur, lemari, meja</p>
          <p class="price">Rp 750.000 / bulan</p>
        </div>
        <div class="room-card">
          <img src="img/kamar2.jpg" alt="Single AC">
          <h3>Single AC</h3>
          <p>AC, kasur, lemari</p>
          <p class="price">Rp 1.000.000 / bulan</p>
        </div>
        <div class="room-card">
          <img src="img/kamar3.jpg" alt="Double Non-AC">
          <h3>Double Non-AC</h3>
          <p>2 kasur, lemari</p>
          <p class="price">Rp 1.200.000 / bulan</p>
        </div>
        <div class="room-card">
          <img src="img/kamar4.jpg" alt="Double AC">
          <h3>Double AC</h3>
          <p>AC, 2 kasur, lemari</p>
          <p class="price">Rp 1.500.000 / bulan</p>
        </div>
      </div>
    </section>

    <!-- ==== LOKASI ==== -->
    <section id="lokasi" class="section">
      <div class="wrap">
        <h2 class="section-title">Lokasi</h2>
        <div class="map-container">
          <!-- Google Maps Embed -->
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d127107.24850496936!2d105.12571639726562!3d-5.4015028!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e40dd76efda80f1%3A0x7dbab14b3668f3da!2sPalmKost!5e0!3m2!1sid!2sid!4v1762195387308!5m2!1sid!2sid"
            width="600" height="400" style="border:0; border-radius:12px;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
      </div>
    </section>

    <!-- ==== KONTAK ==== -->
    <section id="kontak" class="section">
      <div class="wrap">
        <h2 class="section-title">Kontak Kami</h2>
        <div class="kontak-container">

          <!-- Info kontak -->
          <div class="kontak-info">
            <p><i class="fa-solid fa-location-dot"></i> Alamat: Perum GunungMadu Blok.E No.11A-B, Lampung 35122</p>
            <p><i class="fa-solid fa-phone"></i> Telepon: 0812-8888-8888</p>
            <p><i class="fa-solid fa-envelope"></i> Email: <a href="mailto:palmkos@gmail.com">palmkos@gmail.com</a></p>
            <p><i class="fa-brands fa-instagram"></i> Instagram: <a href="https://instagram.com/palmkos">@palmkos</a>
            </p>
          </div>

          <!-- Form kontak -->
          <form class="kontak-form" onsubmit="sendToWhatsApp(event)">
            <label>Nama</label>
            <input type="text" id="nama" placeholder="Nama kamu" required>

            <label>Email</label>
            <input type="email" id="email" placeholder="Email aktif" required>

            <label>Pesan</label>
            <textarea id="pesan" rows="4" placeholder="Tulis pesanmu di sini..." required></textarea>

            <button type="submit" class="btn">Kirim via WhatsApp</button>
          </form>

        </div>
      </div>
    </section>

    <?php include "comp/footer.php" ?>
  </main>
</body>

</html>