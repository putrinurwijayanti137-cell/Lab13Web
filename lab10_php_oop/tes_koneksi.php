<?php
$conn = new mysqli("127.0.0.1", "root", "", "latihan_oop");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

echo "Koneksi database berhasil!";
?>