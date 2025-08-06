<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan.";
    exit;
}

$id = intval($_GET['id']);

$query = $conn->prepare("
    SELECT pm.id, u.username, pm.id_minat, pm.id_bakat
    FROM pilihan_mahasiswa pm
    JOIN users u ON pm.id_user = u.id
    WHERE pm.id = ?
");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "Data tidak ditemukan.";
    exit;
}

$minat = $conn->query("SELECT * FROM minat");
$bakat = $conn->query("SELECT * FROM bakat");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_minat_baru = intval($_POST['id_minat']);
    $id_bakat_baru = intval($_POST['id_bakat']);

    $update = $conn->prepare("UPDATE pilihan_mahasiswa SET id_minat = ?, id_bakat = ? WHERE id = ?");
    $update->bind_param("iii", $id_minat_baru, $id_bakat_baru, $id);

    if ($update->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menyimpan perubahan.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Minat & Bakat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 shadow-sm">
        <h3 class="mb-4">Edit Minat & Bakat Mahasiswa</h3>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($data['username']) ?>" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Minat</label>
                <select name="id_minat" class="form-select" required>
                    <?php while ($m = $minat->fetch_assoc()): ?>
                        <option value="<?= $m['id'] ?>" <?= $m['id'] == $data['id_minat'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m['nama_minat']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Bakat</label>
                <select name="id_bakat" class="form-select" required>
                    <?php while ($b = $bakat->fetch_assoc()): ?>
                        <option value="<?= $b['id'] ?>" <?= $b['id'] == $data['id_bakat'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($b['nama_bakat']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

</body>
</html>
