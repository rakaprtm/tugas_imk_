<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $stmt = $conn->prepare("SELECT id_user FROM pilihan_mahasiswa WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $id_user = $data['id_user'];

        $delete = $conn->prepare("DELETE FROM pilihan_mahasiswa WHERE id = ?");
        $delete->bind_param("i", $id);
        $delete->execute();

        $update = $conn->prepare("UPDATE users SET sudah_memilih = 0 WHERE id = ?");
        $update->bind_param("i", $id_user);
        $update->execute();

        header("Location: index.php");
        exit;
    } else {
        echo "Data tidak ditemukan.";
    }
} else {
    echo "ID tidak valid.";
}
?>
