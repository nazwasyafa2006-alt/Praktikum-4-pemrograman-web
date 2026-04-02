<?php

$host = "localhost";
$usename = "root";
$password = "";
$database = "modul_webpro";

$conn = new mysqli ($host, $usename, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal : " . $conn->connect_error);
} else {
    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        $nim = $_POST["nim"];
        $nama = $_POST["nama"];
        $jurusan = $_POST["jurusan"];

    $sql = "INSERT INTO Data_Mahasiswa (NIM, Nama, Jurusan) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nim, $nama, $jurusan);
    
    if ($stmt->execute()){
        header("Location: form.html");
        exit();
    } else {
        echo "<p>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
    }
}

$conn->close();
?>