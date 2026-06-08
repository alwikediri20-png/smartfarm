<?php
$conn = new mysqli("localhost", "root", "", "smart_farming");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
// Koneksi berhasil — jangan echo agar tidak mengganggu header/location
?>