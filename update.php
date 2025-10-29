<?php
require_once __DIR__ . '/connection.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

$id        = (int)($_POST['id'] ?? 0);
$judul     = trim($_POST['judul'] ?? '');
$sutradara = trim($_POST['sutradara'] ?? '');
$genre     = trim($_POST['genre'] ?? '');
$tahun     = (int)($_POST['tahun'] ?? 0);

if ($id <= 0) { header('Location: index.php'); exit; }

$errors = [];
if ($judul === '' || strlen($judul) > 30) $errors[] = 'Judul wajib dan maks 30 karakter.';
if ($sutradara === '' || strlen($sutradara) > 20) $errors[] = 'Sutradara wajib dan maks 20 karakter.';
$allowedGenres = ['romance', 'action', 'horror', 'comedy'];
if (!in_array($genre, $allowedGenres, true)) $errors[] = 'Genre tidak valid.';
if ($tahun < 1888 || $tahun > 2025) $errors[] = 'Tahun harus antara 1888-2025.';

if ($errors) {
    echo '<!doctype html><html><head><meta charset="utf-8"><title>Error</title></head><body>';
    echo '<h3>Gagal memperbarui:</h3><ul>';
    foreach ($errors as $e) echo '<li>' . htmlspecialchars($e, ENT_QUOTES, 'UTF-8') . '</li>';
    echo '</ul><a href="edit.php?id=' . (int)$id . '">Kembali</a></body></html>';
    exit;
}

$stmt = $mysqli->prepare("UPDATE film SET judul = ?, genre = ?, sutradara = ?, tahun = ? WHERE id = ?");
if (!$stmt) {
    http_response_code(500);
    die('Gagal menyiapkan query.');
}
$stmt->bind_param('sssii', $judul, $genre, $sutradara, $tahun, $id);
$stmt->execute();
$stmt->close();

header('Location: index.php');
exit;
?>
