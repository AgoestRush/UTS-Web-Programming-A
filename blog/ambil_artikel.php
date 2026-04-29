<?php
include 'koneksi.php'; // Menggunakan port 3307
$sql = "SELECT artikel.*, penulis.nama_depan, kategori_artikel.nama_kategori 
        FROM artikel 
        JOIN penulis ON artikel.id_penulis = penulis.id 
        JOIN kategori_artikel ON artikel.id_kategori = kategori_artikel.id 
        ORDER BY artikel.id DESC";
$query = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_all($query, MYSQLI_ASSOC);
echo json_encode($data);
?>