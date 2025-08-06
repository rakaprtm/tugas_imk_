<?php
include '../auth.php';
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama  = $_POST['nama'];
    $nim   = $_POST['nim'];
    $kelas = $_POST['kelas'];

    $simpan = $conn->query("INSERT INTO siswa (nama, nim, kelas) VALUES ('$nama', '$nim', '$kelas')");

    if ($simpan) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menyimpan data: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tambah Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .container {
      margin-top: 50px;
    }
    .card {
      padding: 30px;
      border-radius: 12px;
    }
  </style>
</head>
<body>
<div class="container">
  <div class="card shadow">
    <h3 class="mb-4">➕ Tambah Siswa</h3>
    <form method="post">
      <div class="mb-3">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="nis" class="form-label">NIM</label>
        <input type="text" name="nim" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="kelas" class="form-label">Kelas</label>
        <input type="text" name="kelas" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary">💾 Simpan</button>
      <a href="index.php" class="btn btn-secondary">↩️ Kembali</a>
    </form>
  </div>
</div>
</body>
</html>
