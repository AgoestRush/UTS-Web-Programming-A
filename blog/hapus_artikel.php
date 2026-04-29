<?php
include 'koneksi.php'; // Pastikan koneksi menggunakan port 3307

$id = $_POST['id'];
$sql = "DELETE FROM artikel WHERE id = '$id'";
$query = mysqli_query($koneksi, $sql);

if($query) {
    echo json_encode(['status' => 'sukses']);
} else {
    echo json_encode(['status' => 'gagal', 'pesan' => mysqli_error($koneksi)]);
}
?>