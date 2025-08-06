<?php
include '../auth.php';
include '../koneksi.php';

$result = $conn->query("SELECT * FROM siswa");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Data Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .card-custom {
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .btn-action {
      margin-right: 5px;
    }
  </style>
</head>
<body>
<div class="container mt-5">
  <div class="card card-custom p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="mb-0">👨‍🎓 Data Mahasiswa</h4>
      <a href="tambah.php" class="btn btn-primary">+ Tambah Mahasiswa</a>
    </div>

    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>NIM</th>
          <th>Nama</th>
          <th>Kelas</th>
          <th width="20%">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($row['nim']) ?></td>
          <td><?= htmlspecialchars($row['nama']) ?></td>
          <td><?= htmlspecialchars($row['kelas']) ?></td>
          <td>
            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning btn-action">✏️ Edit</a>
            <a href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus?')" class="btn btn-sm btn-danger btn-action">🗑️ Hapus</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <a href="../dashboard.php" class="btn btn-secondary mt-3">⬅️ Kembali ke Dashboard</a>
  </div>
</div>
</body>
</html>
