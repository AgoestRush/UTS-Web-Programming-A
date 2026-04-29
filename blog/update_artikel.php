<?php
include 'koneksi.php';
$id = $_POST['id'];
$id_penulis = $_POST['id_penulis'];
$id_kategori = $_POST['id_kategori'];
$judul = $_POST['judul'];
$isi = $_POST['isi'];

if (!empty($_FILES['gambar']['name'])) {
    $nama_gambar = $_FILES['gambar']['name'];
    move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads_artikel/" . $nama_gambar);
    $stmt = $koneksi->prepare("UPDATE artikel SET id_penulis=?, id_kategori=?, judul=?, isi=?, gambar=? WHERE id=?");
    $stmt->bind_param("iisssi", $id_penulis, $id_kategori, $judul, $isi, $nama_gambar, $id);
} else {
    $stmt = $koneksi->prepare("UPDATE artikel SET id_penulis=?, id_kategori=?, judul=?, isi=? WHERE id=?");
    $stmt->bind_param("iissi", $id_penulis, $id_kategori, $judul, $isi, $id);
}

if ($stmt->execute()) echo json_encode(['status' => 'sukses']);
else echo json_encode(['status' => 'gagal', 'pesan' => $stmt->error]);
?>