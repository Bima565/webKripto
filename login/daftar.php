<?php
session_start();
require_once __DIR__ . '/../koneksi.php'; // pastikan path benar

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if ($password !== $confirm) {
        $error = "Konfirmasi password tidak cocok!";
    } elseif (strlen($username) < 4 || strlen($password) < 4) {
        $error = "Username dan password minimal 4 karakter.";
    } else {
        // Cek apakah username sudah ada
        $check = $mysqli->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $check->bind_param('s', $username);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            $error = "Username sudah digunakan. Silakan pilih yang lain.";
            $check->close();
        } else {
            $check->close();

            // Hash password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Simpan user
            $ins = $mysqli->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $ins->bind_param('ss', $username, $hash);

            if ($ins->execute()) {
                $newId = $ins->insert_id;
                $ins->close();

                // Inisialisasi progress_game untuk user baru (opsional)
                $init = $mysqli->prepare("INSERT INTO progress_game (user_id, level, score, hint_used) VALUES (?, 1, 0, 0)");
                $init->bind_param('i', $newId);
                $init->execute();
                $init->close();

                // Login otomatis setelah daftar
                session_regenerate_id(true);
                $_SESSION['user_id'] = $newId;
                $_SESSION['username'] = $username;

                header("Location: ../index.php");
                exit();
            } else {
                $error = "Terjadi kesalahan saat menyimpan. Coba lagi.";
                $ins->close();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun | Game Kriptografi</title>
  <link rel="stylesheet" href="style_login.css">
</head>
<body>
  <div class="login-container">
    <h1>Daftar Akun</h1>
    <p class="subtitle">Buat akun untuk mulai bermain</p>

    <?php if (!empty($error)): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="input-group">
        <label for="username">Username</label>
        <input type="text" name="username" id="username" placeholder="Masukkan username..." required>
      </div>

      <div class="input-group">
        <label for="password">Password</label>
        <input type="password" name="password" id="password" placeholder="Masukkan password..." required>
      </div>

      <div class="input-group">
        <label for="confirm">Konfirmasi Password</label>
        <input type="password" name="confirm" id="confirm" placeholder="Ulangi password..." required>
      </div>

      <button type="submit" class="btn-login">Daftar</button>
    </form>

    <p class="subtitle" style="margin-top:15px;">Sudah punya akun? 
      <a href="login.php" class="back-home">Login di sini</a>
    </p>
  </div>
</body>
</html>
