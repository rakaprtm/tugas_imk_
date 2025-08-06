<?php include '../auth.php'; include '../koneksi.php';
$id = $_GET['id'];
$conn->query("DELETE FROM minat WHERE id=$id");
header("Location: index.php");
