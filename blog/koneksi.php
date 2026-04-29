<?php
// Host, User, Pass, DB, Port
$koneksi = mysqli_connect("localhost", "root", "", "db_blog", "3307");

if (!$koneksi) {
    die("Gagal Konek: " . mysqli_connect_error());
}
?>