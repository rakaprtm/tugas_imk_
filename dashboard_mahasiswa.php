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
$sudah_memilih = $user['sudah_memilih'];

if (isset($_POST['submit'])) {
    $id_minat = $_POST['minat'];
    $id_bakat = $_POST['bakat'];

    $conn->query("INSERT INTO pilihan_mahasiswa (id_user, id_minat, id_bakat) VALUES ('$user_id', '$id_minat', '$id_bakat')");
    $conn->query("UPDATE users SET sudah_memilih = 1 WHERE id = '$user_id'");

    header("Location: dashboard_mahasiswa.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    body {
        background: url('asset/LogoUBK.png') no-repeat center center fixed;
      background-size: 60%;
    }
    .card {
         background: url('asset/best.jpg') no-repeat center center fixed;
      background-size: 95%;
      opacity: 97%;
    }
</style>
<body class="bg-light">
<div class="container mt-5">
    <div class="card p-4 shadow-sm">
        <h3>Selamat Datang, <?= htmlspecialchars($username) ?>!</h3>
        <hr>

        <?php if ($sudah_memilih == 0): ?>
            <form method="post">
                <div class="mb-3">
                    <label for="minat" class="form-label">Pilih Minat</label>
                    <select class="form-select" name="minat" required>
                        <option value="">-- Pilih Minat --</option>
                        <?php
                        $minat = $conn->query("SELECT * FROM minat");
                        while ($row = $minat->fetch_assoc()) {
                            echo "<option value='{$row['id']}'>{$row['nama_minat']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="bakat" class="form-label">Pilih Bakat</label>
                    <select class="form-select" name="bakat" required>
                        <option value="">-- Pilih Bakat --</option>
                        <?php
                        $bakat = $conn->query("SELECT * FROM bakat");
                        while ($row = $bakat->fetch_assoc()) {
                            echo "<option value='{$row['id']}'>{$row['nama_bakat']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" name="submit" class="btn btn-success">Simpan Pilihan</button>
            </form>
        <?php else: ?>
            <?php
            $hasil = $conn->query("SELECT m.nama_minat, b.nama_bakat 
                                   FROM pilihan_mahasiswa pm 
                                   JOIN minat m ON pm.id_minat = m.id 
                                   JOIN bakat b ON pm.id_bakat = b.id 
                                   WHERE pm.id_user = '$user_id'")->fetch_assoc();
            ?>
            <p><strong>Minat:</strong> <?= $hasil['nama_minat'] ?></p>
            <p><strong>Bakat:</strong> <?= $hasil['nama_bakat'] ?></p>
            <div class="alert alert-info">Data pilihan sudah disimpan dan tidak dapat diubah. Hubungi admin jika ingin mengubah.</div>
        <?php endif; ?>

        <a href="logout.php" class="btn btn-secondary mt-3">Logout</a>
    </div>
</div>
</body>
</html>
