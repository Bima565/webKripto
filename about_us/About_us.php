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
  <title>Tentang Kami - Game Kriptografi</title>
  <link rel="stylesheet" href="style_about_us.css">
</head>
<body>
  <!-- ===== NAVBAR ===== -->
  <nav class="navbar">
    <div class="logo">🔐 BypassTheChiper</div>
    <ul class="nav-links">
      <li><a href="../index.php">Beranda</a></li>
      <li><a href="about_us.php" class="active">Tentang Kami</a></li>
    </ul>

    <div class="user-section">
      <?php if ($isLoggedIn): ?>
        <span class="welcome">👤 <?= $username ?></span>
        <a href="../logout.php" class="logout-btn">Logout</a>
      <?php else: ?>
        <a href="../login/login.php" class="login-btn">Login</a>
        <a href="../login/daftar.php" class="signup-btn">Daftar</a>
      <?php endif; ?>
    </div>
  </nav>

  <!-- ===== MAIN CONTENT ===== -->
  <section class="about-container">
    <div class="about-card">
      <h1>Tentang Kami</h1>
      <p class="desc">
        Game ini dikembangkan sebagai proyek akademik untuk mata kuliah <b>Kriptografi & Keamanan Data</b>.  
        Kami berfokus pada penerapan algoritma <b>Caesar Cipher</b> ke dalam bentuk game interaktif berbasis web,  
        yang juga memanfaatkan teknologi AI (Gemini 2.5 Flash) dalam pembangkitan soal dinamis.
      </p>

      <div class="team-section">
        <h2>Kelompok 3</h2>
        <div class="team-list">
          <div class="member">
            <h3>Bima Prawira Dharma</h3>
            <p>NIM: 243307039</p>
          </div>
          <div class="member">
            <h3>Fajar Eka Bagus Satria</h3>
            <p>NIM: 243307045</p>
          </div>
          <div class="member">
            <h3>Ines Farah Sebian</h3>
            <p>NIM: 243307052</p>
          </div>
          <div class="member">
            <h3>Midiana Nurussahar</h3>
            <p>NIM: 243307057</p>
          </div>
        </div>
      </div>

      <div class="mission">
        <h2>Tujuan Proyek</h2>
        <p>
          Meningkatkan pemahaman konsep kriptografi klasik melalui media permainan edukatif,  
          sekaligus mengintegrasikan pembelajaran dengan teknologi AI modern untuk menghasilkan soal yang variatif dan menantang.
        </p>
      </div>
    </div>
  </section>

  <footer>
    <p>© 2025 Game Kriptografi | Kelompok 3</p>
  </footer>
</body>
</html>
