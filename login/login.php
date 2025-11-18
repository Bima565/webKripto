<?php
session_start();
require_once __DIR__ . '/../koneksi.php'; // pastikan path benar

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Masukkan username dan password.";
    } else {
        // Ambil user berdasarkan username
        $stmt = $mysqli->prepare("SELECT id, username, password FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $stored_hash = $row['password'];

            if (password_verify($password, $stored_hash)) {
                // login sukses
                session_regenerate_id(true);
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];

                // Optional: rehash if needed (update DB)
                if (password_needs_rehash($stored_hash, PASSWORD_DEFAULT)) {
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $up = $mysqli->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $up->bind_param('si', $newHash, $row['id']);
                    $up->execute();
                    $up->close();
                }

                $stmt->close();
                header("Location: ../index.php");
                exit();
            } else {
                $error = "Username atau Password salah!";
            }
        } else {
            $error = "Username atau Password salah!";
        }

        if (isset($stmt) && $stmt) $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Game Kriptografi</title>
  <link rel="stylesheet" href="style_login.css">
</head>
<body>
  <div class="login-container">
    <h1>Login Game</h1>
    <p class="subtitle">Masuk untuk melanjutkan ke permainan</p>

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

      <button type="submit" class="btn-login">Masuk</button>
    </form>

    <a href="daftar.php" class="back-home">Belum punya akun? Daftar</a><br>
    <a href="../index.php" class="back-home">← Kembali ke Beranda</a>
  </div>
</body>
</html>
