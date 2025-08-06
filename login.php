<?php
session_start();
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $pass = md5($_POST['password']);
    $role = $_POST['role'];

    $q = $conn->query("SELECT * FROM users WHERE username='$user' AND password='$pass' AND role='$role'");
    if ($q->num_rows > 0) {
        $data = $q->fetch_assoc();
        $_SESSION['login'] = true;
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        if ($data['role'] == 'admin') {
            header("Location: dashboard.php");
        } elseif ($data['role'] == 'mahasiswa') {
            // Cek apakah sudah memilih
            if ($data['sudah_memilih'] == 1) {
                header("Location: hasil_pilihan.php");
            } else {
                header("Location: dashboard_mahasiswa.php");
            }
        } else {
            $error = "Role tidak dikenali.";
        }
        exit;
    } else {
        $error = "Login gagal. Username, password, atau role salah.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('asset/kimia.jpg') no-repeat center center fixed;
      background-size: cover;
      margin-top: 100px;
    }
    .login-card {
      background: rgba(255, 255, 255, 0.5);
      backdrop-filter: blur(10px);
      border-radius: 15px;
      padding: 30px;
      width: 100%;
      max-width: 400px;
      margin: auto;
      margin-top: 80px;
      box-shadow: 0 8px 32px 0 rgba(0,0,0,0.2);
    }
  </style>
</head>
<body>

<div class="login-card text-dark">
  <h4 class="text-center mb-3">Login To Your Account</h4>
  <p class="text-center text-muted">Enter your username, password & role</p>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="mb-3">
      <label>Username</label>
      <input name="username" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Role</label>
      <select name="role" class="form-select" required>
        <option value="">Select Role</option>
        <option value="admin">Admin</option>
        <option value="mahasiswa">Mahasiswa</option>
      </select>
    </div>
    <div class="mb-3 form-check">
      <input type="checkbox" class="form-check-input" id="remember">
      <label class="form-check-label" for="remember">Remember me</label>
    </div>
    <button type="submit" class="btn btn-danger w-100">Login</button>
  </form>
</div>

</body>
</html>
