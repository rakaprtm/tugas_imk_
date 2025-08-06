<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$query = $conn->query("
    SELECT pm.id, u.username, m.nama_minat, b.nama_bakat
    FROM pilihan_mahasiswa pm
    JOIN users u ON pm.id_user = u.id
    JOIN minat m ON pm.id_minat = m.id
    JOIN bakat b ON pm.id_bakat = b.id
");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Penelusuran Minat & Bakat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card p-4 shadow-sm">
        <h3 class="mb-4">Hasil Penelusuran Minat & Bakat Mahasiswa</h3>

        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Minat</th>
                    <th>Bakat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($row = $query->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>$no</td>";
                    echo "<td>{$row['username']}</td>";
                    echo "<td>{$row['nama_minat']}</td>";
                    echo "<td>{$row['nama_bakat']}</td>";
                    echo "<td>
                            <a href='hapus.php?id_user={$row['id']}' onclick=\"return confirm('Yakin ingin menghapus?')\" class='btn btn-sm btn-danger'>🗑️ Hapus</a>
                          </td>";
                    echo "</tr>";
                    $no++;
                }
                ?>
            </tbody>
        </table>

        <a href="../dashboard.php" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
    </div>
</div>
</body>
</html>
