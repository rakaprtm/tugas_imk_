<?php
include '../auth.php';
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_minat'];
    $conn->query("INSERT INTO minat (nama_minat) VALUES ('$nama')");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tambah Minat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #b57f1f;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
    }
    .card {
      padding: 30px;
      border-radius: 12px;
      background: white;
      width: 100%;
      max-width: 500px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }
  </style>
</head>
<body>

<div class="card">
  <h4 class="mb-4 text-center">➕ Tambah Minat</h4>
  <form method="post">
    <div class="mb-3">
      <label for="nama_minat" class="form-label">Nama Minat</label>
      <input type="text" name="nama_minat" id="nama_minat" class="form-control" required>
    </div>
    <div class="d-flex justify-content-between">
      <a href="index.php" class="btn btn-secondary">↩️ Kembali</a>
      <button type="submit" class="btn btn-primary">💾 Simpan</button>
    </div>
  </form>
</div>

</body>
</html>
