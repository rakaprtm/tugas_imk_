<?php include 'auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - <?= $_SESSION['role'] ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f6f9;
      background: url('asset/people.png') no-repeat center center fixed;
      background-size: 50%;
    }
    .navbar-custom {
      background-color: crimson;
    }
    .card-custom {
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
       background: url('asset/best.jpg') no-repeat center center fixed;
      background-size: 87%;
      opacity: 97%;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom px-4">
  <div class="container-fluid">
    <span class="navbar-brand fw-bold"> <img src="asset/LogoUBK.png" alt="#" style="width: 50px;"> MINAT & BAKAT UNIVERSITAS BUNG KARNO</span>
    <div class="d-flex text-white">
      👤 <?= $_SESSION['username'] ?> (<?= ucfirst($_SESSION['role']) ?>)
      <a href="logout.php" class="btn btn-outline-light btn-sm ms-3">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <div class="card card-custom p-4">
    <h3 class="mb-3">Selamat Datang, <?= $_SESSION['username'] ?>!</h3>
    <p class="mb-4">Anda login sebagai <strong><?= ucfirst($_SESSION['role']) ?></strong>.</p>

    <?php if ($_SESSION['role'] == 'admin'): ?>
  <div class="d-grid gap-3">
    <a href="mahasiswa/index.php" class="btn btn-primary">📋 Kelola Data Mahasiswa</a>
    <a href="minat/index.php" class="btn btn-success">🎯 Kelola Data Minat</a>
    <a href="bakat/index.php" class="btn btn-warning text-dark">💡 Kelola Data Bakat</a>
    <a href="penelusuran/index.php" class="btn btn-info">🔎 Penelusuran Minat & Bakat</a>
    <a href="tambah_user.php" class="btn btn-danger">➕ Tambah Akun Mahasiswa</a>
  </div>
<?php else: ?>
  <a href="penelusuran/index.php" class="btn btn-outline-primary">🔍 Lihat Hasil Penelusuran Saya</a>
<?php endif; ?>

  </div>
</div>
<marquee behavior="scroll" direction="light" scrollamount="5" class="bg-danger text-white py-2 mt-9"   style="display: block; width: 95%; margin: 2rem auto 0; font-weight: bold; font-size: 1.2rem;">
<img src="asset/LogoUBK.png" alt="#" style="width: 40px;"> SELAMAT DATANG DI SISTEM INFORMASI MINAT & BAKAT UNIVERSITAS BUNG KARNO 🎓 TUGAS INTERAKSI MANUSIA & KOMOUTER 🎓 RAKA ANUGERAH PRATAMA 🎓 7201230100 
<img src="asset/LogoUBK.png" alt="#" style="width: 40px;"></marquee>


</body>
</html>
