// === Smooth Scroll untuk Anchor Links ===
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', function (e) {
      e.preventDefault();
      const id = this.getAttribute('href').substring(1);
      const el = document.getElementById(id);
      if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });
});

// === HERO VIDEO: play/pause control + autoplay safety ===
document.addEventListener('DOMContentLoaded', () => {
  const video = document.getElementById('heroVideo');
  const btn = document.getElementById('heroPlayPause');

  // Jika browser blok autoplay tanpa user gesture, kita tetap tampilkan video poster
  // coba play sekali (some browsers allow muted autoplay; our video is muted so normally ok)
  if (video) {
    // ensure muted to allow autoplay
    video.muted = true;
    const tryPlay = async () => {
      try {
        await video.play();
      } catch (err) {
        // browser prevented autoplay, leave it paused (poster remains)
        console.info('Autoplay prevented:', err);
      }
    };
    tryPlay();
  }

  // play/pause toggle button (opsional)
  if (btn && video) {
    btn.addEventListener('click', () => {
      if (video.paused) {
        video.play();
        btn.innerHTML = '<i class="fa fa-pause"></i>';
      } else {
        video.pause();
        btn.innerHTML = '<i class="fa fa-play"></i>';
      }
    });
  }
});


function scrollToRooms() {
  document.getElementById("rooms").scrollIntoView({ behavior: "smooth" });
}

// Optional: simple form alert
document.querySelector("form").addEventListener("submit", function(e) {
  e.preventDefault();
  alert("Terima kasih! Data booking kamu sudah terkirim.");
});

function sendToWhatsApp(event) {
  event.preventDefault(); // cegah submit default

  // Ambil data dari form
  const nama = document.getElementById("nama").value;
  const email = document.getElementById("email").value;
  const pesan = document.getElementById("pesan").value;

  // Nomor WhatsApp tujuan (format internasional)
  const phoneNumber = "6282382213655"; 

  // Susun pesan
  const text = `Halo PalmKost,%0ANama: ${nama}%0AEmail: ${email}%0APesan: ${pesan}`;

  // Redirect ke WhatsApp
  window.open(`https://wa.me/${phoneNumber}?text=${text}`, "_blank");
}

