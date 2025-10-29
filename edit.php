<?php
require_once __DIR__ . '/connection.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: index.php'); exit; }

$stmt = $mysqli->prepare("SELECT id, judul, genre, sutradara, tahun FROM film WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$film = $res->fetch_assoc();
$stmt->close();

if (!$film) { header('Location: index.php'); exit; }

function is_selected($a, $b) { return $a === $b ? 'selected' : ''; }
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Film</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{background:#cfead5}
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="index.php">Manajemen Film</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="tambah.php">Tambah Film</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-sm-10 col-md-8 col-lg-6">
      <div class="card border-0 shadow rounded-4">
        <div class="card-body p-4 p-lg-5">
          <h1 class="h3 text-center mb-4">EDIT FILM</h1>
          <form method="POST" action="update.php" class="vstack gap-3">
            <input type="hidden" name="id" value="<?php echo (int)$film['id']; ?>">
            <div>
              <label class="form-label mb-1">Judul Film</label>
              <input type="text" name="judul" class="form-control" maxlength="30" placeholder="Judul Film" required value="<?php echo htmlspecialchars($film['judul'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div>
              <label class="form-label mb-1">Genre</label>
              <select name="genre" class="form-select" required>
                <option value="romance" <?php echo is_selected('romance', $film['genre']); ?>>Romance</option>
                <option value="action"  <?php echo is_selected('action',  $film['genre']); ?>>Action</option>
                <option value="horror"  <?php echo is_selected('horror',  $film['genre']); ?>>Horror</option>
                <option value="comedy"  <?php echo is_selected('comedy',  $film['genre']); ?>>Comedy</option>
              </select>
            </div>
            <div>
              <label class="form-label mb-1">Sutradara</label>
              <input type="text" name="sutradara" class="form-control" maxlength="20" placeholder="Sutradara" required value="<?php echo htmlspecialchars($film['sutradara'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div>
              <label class="form-label mb-1">Tahun</label>
              <input type="number" name="tahun" class="form-control" min="1888" max="2025" placeholder="Tahun" required value="<?php echo htmlspecialchars($film['tahun'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <button class="btn btn-success w-100" type="submit">Update</button>
            <a class="btn btn-secondary w-100" href="index.php">Batal</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
