<?php
include '../auth.php';
include '../koneksi.php';
$result = $conn->query("SELECT * FROM minat");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Data Minat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #b57f1f;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
    }
    .card-custom {
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 800px;
    }
  </style>
</head>
<body>

<div class="card-custom">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">📋 Data Minat</h4>
    <a href="tambah.php" class="btn btn-primary btn-sm">+ Tambah Minat</a>
  </div>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Nama Minat</th>
        <th width="150">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1; while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['nama_minat'] ?></td>
        <td>
          <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">✏️</a>
          <a href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus?')" class="btn btn-sm btn-danger">🗑️</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <div class="mt-3 text-end">
    <a href="../dashboard.php" class="btn btn-secondary">↩️ Kembali</a>
  </div>
</div>

</body>
</html>
