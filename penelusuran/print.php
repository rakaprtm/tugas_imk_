<?php
include '../koneksi.php';

if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan.";
    exit;
}

$id = intval($_GET['id']);
$query = $conn->prepare("
    SELECT u.username, m.nama_minat, b.nama_bakat
    FROM pilihan_mahasiswa pm
    JOIN users u ON pm.id_user = u.id
    JOIN minat m ON pm.id_minat = m.id
    JOIN bakat b ON pm.id_bakat = b.id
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
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Data Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
        }

        .card {
            border: 1px solid #000;
            padding: 20px;
            width: 100%;
        }

        h3 {
            text-align: center;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: auto;
            font-size: 16px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #000;
            text-align: left;
        }

        @media print {
            @page {
                margin: 1cm;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="card">
        <h3>Data Minat & Bakat Mahasiswa</h3>
        <table>
            <tr>
                <th>Nama</th>
                <td><?= htmlspecialchars($data['username']) ?></td>
            </tr>
            <tr>
                <th>Minat</th>
                <td><?= htmlspecialchars($data['nama_minat']) ?></td>
            </tr>
            <tr>
                <th>Bakat</th>
                <td><?= htmlspecialchars($data['nama_bakat']) ?></td>
            </tr>
        </table>
    </div>
</body>
</html>
