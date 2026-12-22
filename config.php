<?php
$conn = new mysqli("localhost", "root", "", "db_knn_toko_ban");
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);
$conn->set_charset("utf8mb4");
?>