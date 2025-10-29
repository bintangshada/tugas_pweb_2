<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_film';

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    http_response_code(500);
    die('Koneksi ke database gagal: ' . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');
?>
