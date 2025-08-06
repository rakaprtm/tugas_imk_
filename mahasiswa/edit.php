<?php
include '../auth.php';
include '../koneksi.php';

$id = $_GET['id'];
$q = $conn->query("SELECT * FROM siswa WHERE id=$id");
$data = $q->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $kelas = $_POST['kelas'];
    $conn->query("UPDATE siswa SET nama='$nama', nim='$nim', kelas='$kelas' WHERE id=$id");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Siswa</title>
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
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 500px;
    }
  </style>
</head>
<body>

<div class="card">
  <h4 class="mb-4 text-center">✏️ Edit Data Mahaiswa</h4>
  <form method="post">
    <div class="mb-3">
      <label for="nama" class="form-label">Nama</label>
      <input type="text" name="nama" id="nama" class="form-control" value="<?= $data['nama'] ?>" required>
    </div>
    <div class="mb-3">
      <label for="nis" class="form-label">NIM</label>
      <input type="text" name="nim" id="nis" class="form-control" value="<?= $data['nim'] ?>" required>
    </div>
    <div class="mb-3">
      <label for="kelas" class="form-label">Kelas</label>
      <input type="text" name="kelas" id="kelas" class="form-control" value="<?= $data['kelas'] ?>" required>
    </div>
    <div class="d-flex justify-content-between">
      <a href="index.php" class="btn btn-secondary">↩️ Kembali</a>
      <button type="submit" class="btn btn-success">💾 Update</button>
    </div>
  </form>
</div>

</body>
</html>
