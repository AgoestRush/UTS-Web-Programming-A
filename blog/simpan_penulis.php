<?php
error_reporting(0); // Matikan error berantakan
header('Content-Type: application/json');
include 'koneksi.php';

$nama_depan    = $_POST['nama_depan'];
$nama_belakang = $_POST['nama_belakang'];
$user_name     = $_POST['user_name'];
$password      = password_hash($_POST['password'], PASSWORD_DEFAULT);

$nama_file = $_FILES['foto']['name'];
$tmp_file  = $_FILES['foto']['tmp_name'];
$folder    = "uploads_penulis/";

// JURUS PAMUNGKAS: Buat folder otomatis jika belum ada!
if (!file_exists($folder)) {
    mkdir($folder, 0777, true);
}

if (move_uploaded_file($tmp_file, $folder . $nama_file)) {
    $sql = "INSERT INTO penulis (nama_depan, nama_belakang, user_name, password, foto) 
            VALUES ('$nama_depan', '$nama_belakang', '$user_name', '$password', '$nama_file')";
    if (mysqli_query($koneksi, $sql)) {
        echo json_encode(['status' => 'sukses']);
    } else {
        echo json_encode(['status' => 'gagal', 'pesan' => mysqli_error($koneksi)]);
    }
} else {
    echo json_encode(['status' => 'gagal', 'pesan' => 'XAMPP menolak memindahkan file gambar.']);
}
?>