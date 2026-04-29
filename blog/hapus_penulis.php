<?php
include 'koneksi.php';

$id = $_POST['id'];
$sql = "DELETE FROM penulis WHERE id = '$id'";
$query = mysqli_query($koneksi, $sql);

if($query) {
    echo json_encode(['status' => 'sukses']);
} else {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Penulis tidak bisa dihapus karena masih memiliki artikel.']);
}
?>