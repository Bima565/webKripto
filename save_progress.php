<?php
// save_progress.php
header('Content-Type: application/json');
include "koneksi.php"; // file koneksi database

$data = json_decode(file_get_contents("php://input"), true);
$username = $data['username'] ?? '';
$level = $data['level'] ?? '';

if ($username && $level) {
    // Cek apakah user sudah punya record
    $check = $conn->prepare("SELECT * FROM progress_game WHERE username=? AND level=?");
    $check->bind_param("ss", $username, $level);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // Jika sudah ada, update status = 1
        $update = $conn->prepare("UPDATE progress_game SET status=1 WHERE username=? AND level=?");
        $update->bind_param("ss", $username, $level);
        $update->execute();
    } else {
        // Jika belum ada, tambahkan
        $insert = $conn->prepare("INSERT INTO progress_game (username, level, status) VALUES (?, ?, 1)");
        $insert->bind_param("ss", $username, $level);
        $insert->execute();
    }

    echo json_encode(["success" => true, "message" => "Progress saved"]);
} else {
    echo json_encode(["success" => false, "message" => "Invalid data"]);
}
?>
