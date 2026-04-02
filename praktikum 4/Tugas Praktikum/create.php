<?php
include 'config.php';

$nama = $_POST['nama'];
$kategori = $_POST['kategori'];
$deskripsi = $_POST['deskripsi'];

mysqli_query($conn,"INSERT INTO laporan (nama,kategori,deskripsi)
VALUES('$nama','$kategori','$deskripsi')");

header("Location: dashboard.php");
exit;

if(!$conn){
    die("Koneksi gagal");
}

if(!mysqli_query($conn,"INSERT INTO laporan (nama,kategori,deskripsi)
VALUES('$nama','$kategori','$deskripsi')")){
    die("Error: " . mysqli_error($conn));
}
?>