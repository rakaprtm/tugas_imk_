<?php
include 'koneksi.php';
session_start();
if ($_SESSION['role'] != 'admin') {
    header("location:login.php");
    exit;
}

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $role = 'mahasiswa';

    $cek = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($cek->num_rows > 0) {
        echo "<script>alert('Username sudah terdaftar!');</script>";
    } else {
        $insert = $conn->query("INSERT INTO users (username, password, role, sudah_memilih) VALUES ('$username', '$password', '$role', 0)");
        if ($insert) {
            echo "<script>alert('Akun mahasiswa berhasil ditambahkan'); window.location='dashboard.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Tambah Akun Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card p-4 shadow-sm">
    <h3 class="mb-3">Tambah Akun Mahasiswa</h3>
    <form method="post">
      <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" name="submit" class="btn btn-primary">Tambah</button>
      <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>
</body>
</html>
