<?php
require_once 'koneksi.php';

// Prepared statements untuk keamanan [cite: 2117]
$stmt = mysqli_prepare($koneksi, "SELECT id, nama_kategori, keterangan FROM kategori_artikel ORDER BY id DESC");
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

$data = [];
while ($row = mysqli_fetch_assoc($hasil)) {
    $data[] = [
        'id'            => $row['id'],
        // Sanitasi output dengan htmlspecialchars [cite: 535]
        'nama_kategori' => htmlspecialchars($row['nama_kategori']),
        'keterangan'    => htmlspecialchars($row['keterangan'])
    ];
}
echo json_encode($data);
?>