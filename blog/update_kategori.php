<?php
require_once 'koneksi.php';

$id   = (int) $_POST['id'];
$nama = $_POST['nama_kategori'];
$ket  = $_POST['keterangan'];

if ($id > 0 && !empty($nama)) {
    $stmt = mysqli_prepare($koneksi, "UPDATE kategori_artikel SET nama_kategori = ?, keterangan = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssi", $nama, $ket, $id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['status' => 'sukses']);
    } else {
        echo json_encode(['status' => 'gagal', 'pesan' => 'Gagal memperbarui data.']);
    }
} else {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Data tidak lengkap.']);
}
?>