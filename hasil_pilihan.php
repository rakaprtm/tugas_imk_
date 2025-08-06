<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'mahasiswa') {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$user = $conn->query("SELECT * FROM users WHERE username='$username'")->fetch_assoc();
$user_id = $user['id'];

$hasil = $conn->query("SELECT m.nama_minat, b.nama_bakat 
                       FROM pilihan_mahasiswa pm 
                       JOIN minat m ON pm.id_minat = m.id 
                       JOIN bakat b ON pm.id_bakat = b.id 
                       WHERE pm.id_user = '$user_id'")->fetch_assoc();

if (!$hasil) {
    header("Location: dashboard_mahasiswa.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Pilihan Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    body {
        background: url('asset/front.png') no-repeat center center fixed;
      background-size: 130%;
      margin-top: 200px;
    }
</style>
<body class="bg-light">
<div class="container mt-5">
    <div class="card p-4 shadow-sm">
        <h3>Halo, <?= htmlspecialchars($username) ?>!</h3>
        <hr>
        <p><strong>Minat:</strong> <?= $hasil['nama_minat'] ?></p>
        <p><strong>Bakat:</strong> <?= $hasil['nama_bakat'] ?></p>
        <div class="alert alert-info">Kamu sudah memilih. Data tidak bisa diubah. Hubungi admin jika ingin mengedit.</div>

        <a href="logout.php" class="btn btn-secondary mt-3">Logout</a>
    </div>
</div>
</body>
</html>
