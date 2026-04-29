<?php
require_once 'koneksi.php';

// 1. Menangkap data teks dari form modal edit
$id            = (int) $_POST['id'];
$nama_depan    = $_POST['nama_depan'];
$nama_belakang = $_POST['nama_belakang'];
$user_name     = $_POST['user_name'];

// Validasi ID dasar [cite: 72]
if ($id <= 0) {
    echo json_encode(['status' => 'gagal', 'pesan' => 'ID tidak valid']);
    exit;
}

// 2. Logika Pemrosesan Foto Baru (Jika diunggah) [cite: 167-168]
$foto_baru = null;
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
    // Validasi tipe file dengan finfo [cite: 530-533]
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = finfo_file($finfo, $_FILES['foto']['tmp_name']);
    finfo_close($finfo);

    $diizinkan = ['image/jpeg', 'image/png', 'image/gif'];
    if (in_array($mime, $diizinkan) && $_FILES['foto']['size'] <= 2 * 1024 * 1024) {
        $ekstensi  = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_baru = uniqid() . '.' . $ekstensi;
        move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads_penulis/' . $foto_baru);
        
        // Ambil nama foto lama untuk dihapus nanti jika update sukses
        $res = mysqli_query($koneksi, "SELECT foto FROM penulis WHERE id = $id");
        $row_lama = mysqli_fetch_assoc($res);
        $foto_lama = $row_lama['foto'];
    }
}

// 3. Logika Pemrosesan Password Baru (Jika diisi) [cite: 382]
$password_hash = null;
if (!empty($_POST['password'])) {
    $password_hash = password_hash($_POST['password'], PASSWORD_BCRYPT);
}

// 4. Menyusun Query Update secara Dinamis Berdasarkan Input [cite: 162]
if ($password_hash && $foto_baru) {
    // Update semua termasuk password dan foto
    $stmt = mysqli_prepare($koneksi, "UPDATE penulis SET nama_depan=?, nama_belakang=?, user_name=?, password=?, foto=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssssi", $nama_depan, $nama_belakang, $user_name, $password_hash, $foto_baru, $id);
} elseif ($password_hash) {
    // Update teks dan password saja
    $stmt = mysqli_prepare($koneksi, "UPDATE penulis SET nama_depan=?, nama_belakang=?, user_name=?, password=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssssi", $nama_depan, $nama_belakang, $user_name, $password_hash, $id);
} elseif ($foto_baru) {
    // Update teks dan foto saja
    $stmt = mysqli_prepare($koneksi, "UPDATE penulis SET nama_depan=?, nama_belakang=?, user_name=?, foto=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssssi", $nama_depan, $nama_belakang, $user_name, $foto_baru, $id);
} else {
    // Hanya update teks biasa
    $stmt = mysqli_prepare($koneksi, "UPDATE penulis SET nama_depan=?, nama_belakang=?, user_name=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssi", $nama_depan, $nama_belakang, $user_name, $id);
}

// 5. Eksekusi dan Response JSON [cite: 164]
if (mysqli_stmt_execute($stmt)) {
    // Jika ada foto baru dan update sukses, hapus foto lama dari server (kecuali default.png)
    if ($foto_baru && $foto_lama !== 'default.png' && file_exists('uploads_penulis/' . $foto_lama)) {
        unlink('uploads_penulis/' . $foto_lama);
    }
    echo json_encode(['status' => 'sukses', 'pesan' => 'Data penulis berhasil diperbarui']);
} else {
    // Hapus foto baru jika database gagal diupdate agar tidak jadi sampah di server
    if ($foto_baru) unlink('uploads_penulis/' . $foto_baru);
    echo json_encode(['status' => 'gagal', 'pesan' => 'Gagal memperbarui database']);
}
?>