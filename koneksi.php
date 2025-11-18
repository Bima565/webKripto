<?php
// konfigurasi koneksi database
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = ''; // isi sesuai password MySQL-mu
$DB_NAME = 'game_kripto';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($mysqli->connect_errno) {
    // Jangan tampilkan detail di production
    die("Koneksi database gagal: " . $mysqli->connect_error);
}

// set charset
$mysqli->set_charset('utf8mb4');
