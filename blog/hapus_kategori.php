<?php
include 'koneksi.php'; // Menggunakan port 3307

$id = $_POST['id'];
$sql = "DELETE FROM kategori_artikel WHERE id = '$id'";
$query = mysqli_query($koneksi, $sql);

if($query) {
    echo json_encode(['status' => 'sukses']);
} else {

    echo json_encode(['status' => 'gagal', 'pesan' => 'Kategori tidak bisa dihapus karena masih digunakan oleh artikel.']);
}
?>