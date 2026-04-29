<?php
include 'koneksi.php';
$query = mysqli_query($koneksi, "SELECT * FROM penulis ORDER BY id DESC");
$data = mysqli_fetch_all($query, MYSQLI_ASSOC);
echo json_encode($data);
?>