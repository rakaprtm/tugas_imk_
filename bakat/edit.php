<?php
include '../auth.php';
include '../koneksi.php';

$id = $_GET['id'];
$q = $conn->query("SELECT * FROM bakat WHERE id=$id");
$data = $q->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_bakat'];
    $conn->query("UPDATE bakat SET nama_bakat='$nama' WHERE id=$id");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Bakat</title>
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
  <h4 class="mb-4 text-center">✏️ Edit Bakat</h4>
  <form method="post">
    <div class="mb-3">
      <label for="nama_bakat" class="form-label">Nama Bakat</label>
      <input type="text" name="nama_bakat" id="nama_bakat" class="form-control" value="<?= $data['nama_bakat'] ?>" required>
    </div>
    <div class="d-flex justify-content-between">
      <a href="index.php" class="btn btn-secondary">↩️ Kembali</a>
      <button type="submit" class="btn btn-success">💾 Update</button>
    </div>
  </form>
</div>

</body>
</html>
