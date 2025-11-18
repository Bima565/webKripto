<?php
session_start();
$isLoggedIn = isset($_SESSION['username']);
$username = $isLoggedIn ? htmlspecialchars($_SESSION['username']) : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Game Kriptografi - Caesar Cipher</title>
  <link rel="stylesheet" href="style_index.css">
</head>
<body>
  <!-- Background 3D -->
  <div id="bg3d"></div>

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar">
    <div class="logo">🔐 BypassTheChiper</div>
    <ul class="nav-links">
      <li><a href="index.php" class="active">Beranda</a></li>
      <li><a href="about_us/about_us.php">Tentang Kami</a></li>
    </ul>

    <div class="user-section">
      <?php if ($isLoggedIn): ?>
        <span class="welcome">👤 <?= $username ?></span>
        <a href="logout.php" class="logout-btn">Logout</a>
      <?php else: ?>
        <a href="login/login.php" class="login-btn">Login</a>
        <a href="login/daftar.php" class="signup-btn">Daftar</a>
      <?php endif; ?>
    </div>
  </nav>

  <!-- ===== MAIN CONTENT ===== -->
  <div class="container">
    <header>
      <h1>Game Caesar Cipher</h1>
    </header>

    <main>
      <div class="intro">
        <p>
          Selamat datang di <b>Game Kriptografi</b> berbasis web!  
          Setiap level berisi soal <i>Caesar Cipher</i> yang dibuat secara dinamis oleh AI Gemini 2.5 Flash.  
          Kamu memiliki waktu <b>3 menit</b> sebelum petunjuk (hint) muncul.
        </p>
      </div>

      <div class="button-group">
        <?php if ($isLoggedIn): ?>
          <button id="startBtn"><a href="game/pilih_level.php">Mulai Permainan</a></button>
        <?php else: ?>
          <button onclick="window.location.href='login/login.php'">Login untuk Bermain</button>
        <?php endif; ?>
        <button id="howBtn">Cara Bermain</button>
      </div>

      <div id="howToPlay" class="hidden">
        <h2>Cara Bermain</h2>
        <ul>
          <li>Setiap level memiliki satu pesan terenkripsi (ciphertext).</li>
          <li>Tugasmu adalah menemukan pesan aslinya (plaintext).</li>
          <li>Setelah 3 menit, hint akan tersedia jika kamu kesulitan.</li>
          <li>Semakin cepat dan akurat, semakin tinggi skor kamu.</li>
        </ul>
      </div>
    </main>

    <footer>
      <p>© 2025 Game Kriptografi | Kelompok 3</p>
    </footer>
  </div>

  <!-- THREE.JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r152/three.min.js"></script>
  <script src="script_index.js"></script>
  <script src="script_3D_index.js"></script>
  <script>
    const howBtn = document.getElementById('howBtn');
    const howToPlay = document.getElementById('howToPlay');
    const startBtn = document.getElementById('startBtn');

    if (howBtn) {
      howBtn.addEventListener('click', () => {
        howToPlay.classList.toggle('hidden');
      });
    }

    if (startBtn) {
      startBtn.addEventListener('click', () => {
        window.location.href = 'game.html'; // nanti halaman game utama
      });
    }
  </script>
</body>
</html>
