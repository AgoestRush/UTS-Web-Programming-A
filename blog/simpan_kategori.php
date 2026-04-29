<?php
require_once 'koneksi.php';

$nama = $_POST['nama_kategori'];
$ket  = $_POST['keterangan'];

if (!empty($nama)) {
    $stmt = mysqli_prepare($koneksi, "INSERT INTO kategori_artikel (nama_kategori, keterangan) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ss", $nama, $ket);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['status' => 'sukses']);
    } else {
        // Nama kategori bersifat UNIQUE [cite: 285]
        echo json_encode(['status' => 'gagal', 'pesan' => 'Nama kategori sudah ada!']);
    }
} else {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Nama kategori wajib diisi.']);
}
?>