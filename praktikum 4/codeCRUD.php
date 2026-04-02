<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "modul_webpro";

$conn = new mysqli($host, $username, $password, $database); 
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$sql = "SELECT * FROM Data_Mahasiswa";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1'>";
    echo "<tr>";
    echo "<th>ID</th>";
    echo "<th>NIM</th>";
    echo "<th>Nama</th>";
    echo "<th>Jurusan</th>";
    echo "</tr>";

} else {
    echo "<table border='1'><tr><td colspan='4'>Tidak ada data</td></tr></table>";
}

$conn->close();
?>