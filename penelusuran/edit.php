<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "ID tidak ditemukan.";
    exit;
}

$query = $conn->query("SELECT * FROM pilihan_mahasiswa WHERE id = '$id'");
$data = $query->fetch_assoc();

if (!$data) {
    echo "Data tidak ditemukan.";
    exit;
}

$minat = $conn->query("SELECT * FROM minat");
$bakat = $conn->query("SELECT * FROM bakat");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_minat = $_POST['id_minat'];
    $id_bakat = $_POST['id_bakat'];

    $update = $conn->query("UPDATE pilihan_mahasiswa SET id_minat='$id_minat', id_bakat='$id_bakat' WHERE id='$id'");

    if ($update) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal mengupdate data.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Pilihan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card p-4 shadow-sm">
        <h3 class="mb-4">Edit Pilihan Minat & Bakat</h3>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Minat</label>
                <select name="id_minat" class="form-control" required>
                    <?php while ($m = $minat->fetch_assoc()): ?>
                        <option value="<?= $m['id'] ?>" <?= $m['id'] == $data['id_minat'] ? 'selected' : '' ?>>
                            <?= $m['nama_minat'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Bakat</label>
                <select name="id_bakat" class="form-control" required>
                    <?php while ($b = $bakat->fetch_assoc()): ?>
                        <option value="<?= $b['id'] ?>" <?= $b['id'] == $data['id_bakat'] ? 'selected' : '' ?>>
                            <?= $b['nama_bakat'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
</body>
</html>
