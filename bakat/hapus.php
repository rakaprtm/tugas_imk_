<?php include '../auth.php'; include '../koneksi.php';
$id = $_GET['id'];
$conn->query("DELETE FROM bakat WHERE id=$id");
header("Location: index.php");
