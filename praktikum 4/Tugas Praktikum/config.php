<?php
$conn = mysqli_connect("localhost","root","","greendayeuh");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>