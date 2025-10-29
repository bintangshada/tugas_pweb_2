<?php
require_once __DIR__ . '/connection.php';

$stmt = $mysqli->prepare("SELECT id, judul, genre, sutradara, tahun FROM film ORDER BY id DESC");
$stmt->execute();
$result = $stmt->get_result();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manajemen Film</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="tambah.php">Tambah Film</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="row g-4 align-items-start">
    <div class="col-lg-7">
      <h1 class="h4 mb-1">Selamat Datang di Manajemen Film</h1>
      <div class="text-muted mb-3" style="font-size:.9rem;">Ini adalah daftar film Anda.</div>
      <div class="table-responsive">
        <table class="table table-bordered align-middle">
          <thead class="table-success">
            <tr>
              <th style="width:60px;">No</th>
              <th style="width:160px;">Judul Film</th>
              <th style="width:140px;">Genre</th>
              <th style="width:140px;">Tahun Rilis</th>
              <th style="width:200px;">Sutradara</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no = 1;
            while ($row = $result->fetch_assoc()):
            ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo htmlspecialchars($row['judul'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td class="text-capitalize"><?php echo htmlspecialchars($row['genre'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars($row['tahun'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars($row['sutradara'], ENT_QUOTES, 'UTF-8'); ?></td>
              <td>
                <a class="btn btn-sm btn-primary" href="edit.php?id=<?php echo (int)$row['id']; ?>">Edit</a>
                <a class="btn btn-sm btn-danger" href="delete.php?id=<?php echo (int)$row['id']; ?>" onclick="return confirm('Apakah kamu yakin?')">Delete</a>
              </td>
            </tr>
            <?php endwhile; ?>
            <?php if ($no === 1): ?>
            <tr><td colspan="6" class="text-center text-muted">Tidak ada data film.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
    <div class="col-lg-5 text-center">
      <img src="krists-luhaers-AtPWnYNDJnM-unsplash.jpg" class="img-fluid rounded shadow-sm" alt="Film roll">
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
