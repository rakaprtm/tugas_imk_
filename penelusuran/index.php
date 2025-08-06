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
    <style>
        body {
            background: url('../asset/LogoUBK.png') no-repeat center center fixed;
      background-size: 50%;
        }
        @media print {
            body * {
                visibility: hidden;
            }

            .print-area, .print-area * {
                visibility: visible;
            }

            .print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                padding: 0;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 14px;
            }

            th, td {
                padding: 8px;
                border: 1px solid #000;
                text-align: center;
            }

            h3 {
                text-align: center;
                margin-bottom: 20px;
            }

            .no-print {
                display: none !important;
            }

            @page {
                margin: 1cm;
            }
        }
        th, td {
            text-align: center;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5 print-area" style="opacity: 97%;">
    <div class="card p-4 shadow-sm">
        <h3 class="mb-4">Hasil Penelusuran Minat & Bakat Mahasiswa</h3>

        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Minat</th>
                    <th>Bakat</th>
                    <th class="no-print">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php while ($row = $query->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no ?></td>
                        <td><?= $row['username'] ?></td>
                        <td><?= $row['nama_minat'] ?></td>
                        <td><?= $row['nama_bakat'] ?></td>
                        <td class="no-print">
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">✏️ Edit</a>
    <a href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus?')" class="btn btn-sm btn-danger">🗑️ Hapus</a>
    <a href="print.php?id=<?= $row['id'] ?>" target="_blank" class="btn btn-sm btn-success">🖨️</a>
</td>
                    </tr>
                    <?php $no++; ?>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="mt-3 no-print">
            <a href="../dashboard.php" class="btn btn-secondary">Kembali ke Dashboard</a>
            <a href="#" onclick="window.print()" class="btn btn-success">🖨️ Cetak Laporan</a>
        </div>
    </div>
</div>

</body>
</html>
