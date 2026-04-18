<?php
// File: koneksi.php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "toko"; // Ganti dengan nama database Anda, misalnya 'toko'

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Mengecek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
