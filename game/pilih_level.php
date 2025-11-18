<?php
session_start();
include '../koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data progress dari database
$stmt = $mysqli->prepare("SELECT level FROM progress_game WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$current_level = 1;
if ($row = $result->fetch_assoc()) {
    $current_level = $row['level'];
}

// Jika pemain memilih level baru
if (isset($_POST['level'])) {
    $selected_level_path = $_POST['level'];

    // Tentukan angka level berdasarkan tombol yang ditekan
    $selected_level = 1;
    if (strpos($selected_level_path, 'medium') !== false) $selected_level = 2;
    if (strpos($selected_level_path, 'hard') !== false) $selected_level = 3;

    // Update progress_game
    $update = $mysqli->prepare("UPDATE progress_game SET level = ?, updated_at = NOW() WHERE user_id = ?");
    $update->bind_param("ii", $selected_level, $user_id);
    $update->execute();

    // Redirect ke halaman level yang sesuai
    header("Location: " . $selected_level_path);
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pilih Level</title>
    <link rel="stylesheet" href="style_pilih_level.css">
</head>
<body>
<div class="container">
    <h1>Pilih Level Permainan</h1>
<form method="POST" class="level-form">
    <button type="submit" name="level" value="easy/easy.php" class="<?= ($current_level >= 1) ? 'done' : '' ?>">Easy</button>
    <button type="submit" name="level" value="medium/medium.php" class="<?= ($current_level >= 2) ? 'done' : '' ?>">Medium</button>
    <button type="submit" name="level" value="hard/hard.php" class="<?= ($current_level >= 3) ? 'done' : '' ?>">Hard</button>
</form>


    <div class="status">
        <?php
        echo "<p>Level terakhir yang diselesaikan: <strong>Level $current_level</strong></p>";
        ?>
    </div>

    <a href="../logout.php" class="logout-btn">Logout</a>
</div>
</body>
</html>
