<?php
error_reporting(0);
header('Content-Type: application/json');
include 'koneksi.php';

// --- BAGIAN TANGGAL SESUAI STANDAR UTS [cite: 260-283] ---
date_default_timezone_set('Asia/Jakarta'); // [cite: 260]

$nama_hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']; // [cite: 261]
$nama_bulan = [
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
]; // [cite: 262-270]

$sekarang = new DateTime(); // [cite: 277]
$hari    = $nama_hari[$sekarang->format('w')]; // [cite: 278]
$tanggal = $sekarang->format('j'); // [cite: 279]
$bulan   = $nama_bulan[(int)$sekarang->format('n')]; // [cite: 280]
$tahun   = $sekarang->format('Y'); // [cite: 281]
$jam     = $sekarang->format('H:i'); // [cite: 282]

// Format akhir: Senin, 13 April 2026 | 15:17 [cite: 283]
$hari_tanggal = "$hari, $tanggal $bulan $tahun | $jam"; 
// -------------------------------------------------------

$id_penulis  = $_POST['id_penulis'];
$id_kategori = $_POST['id_kategori'];
$judul       = $_POST['judul'];
$isi         = $_POST['isi'];

$nama_gambar = $_FILES['gambar']['name'];
$tmp_name    = $_FILES['gambar']['tmp_name'];
$folder      = "uploads_artikel/";

if (!file_exists($folder)) { mkdir($folder, 0777, true); }

if (move_uploaded_file($tmp_name, $folder . $nama_gambar)) {
    // Simpan $hari_tanggal ke kolom hari_tanggal di database [cite: 73]
    $sql = "INSERT INTO artikel (id_penulis, id_kategori, judul, isi, gambar, hari_tanggal) 
            VALUES ('$id_penulis', '$id_kategori', '$judul', '$isi', '$nama_gambar', '$hari_tanggal')";
    
    if (mysqli_query($koneksi, $sql)) {
        echo json_encode(['status' => 'sukses']);
    } else {
        echo json_encode(['status' => 'gagal', 'pesan' => mysqli_error($koneksi)]);
    }
} else {
    echo json_encode(['status' => 'gagal', 'pesan' => 'Gagal upload gambar.']);
}
?>