<?php

$host = "localhost";
$usename = "root";
$password = "";
$database = "modul_webpro";

$conn = new mysqli ($host, $usename, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal : " . $conn->connect_error);
} else {
    echo "Koneksi ke database berhasil";
}

$conn->close();
?>



