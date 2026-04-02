<?php
include 'config.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$kategori = $_POST['kategori'];
$deskripsi = $_POST['deskripsi'];

mysqli_query($conn,"UPDATE laporan SET 
nama='$nama',
kategori='$kategori',
deskripsi='$deskripsi'
WHERE id='$id'");

header("Location: dashboard.php");
exit;
?>